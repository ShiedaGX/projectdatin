(function(global){
    'use strict';

    const VERSION='20261128-gsd06e7a';

    const MAX_POINTS=250000;

    function validCoordinate(point){

        return Array.isArray(point)
            && point.length===2
            && Number.isFinite(point[0])
            && Number.isFinite(point[1])
            && Math.abs(point[0])<=180
            && Math.abs(point[1])<=90;
    }

    function validId(value){

        return Number.isSafeInteger(value)
            && value>0;
    }

    function validateGeometry(geometry){

        if(
            !geometry ||
            geometry.type!=='LineString' ||
            !Array.isArray(geometry.coordinates) ||
            geometry.coordinates.length<2 ||
            geometry.coordinates.length>MAX_POINTS
        ){
            return false;
        }

        return geometry.coordinates.every(
            validCoordinate
        );
    }

    function validateResult(result){

        return !!result
            && result.status==='success'
            && validId(result.id_hubungan)
            && result.id_moda===1
            && result.provider==='openrouteservice'
            && result.profile==='driving-car'
            && result.route_type==='road_network'
            && result.is_official_pu_route===false
            && result.geographic==='SAME_LAND_PART'
            && typeof result.attribution==='string'
            && result.attribution.trim().length>0
            && result.attribution.length<=2000
            && validateGeometry(result.geometry)
            && result.coordinate_count===
                result.geometry.coordinates.length;
    }

    /*
     * Project geographic coordinates using the same
     * projection instance as the main DATIN map.
     *
     * Invalid projected points fail closed.
     * No straight-line fallback is performed.
     */

    function projectGeometry(geometry,projection){

        if(
            !validateGeometry(geometry) ||
            typeof projection!=='function'
        ){
            return null;
        }

        const projected=[];

        for(const coordinate of geometry.coordinates){

            let point;

            try{

                point=projection([
                    coordinate[0],
                    coordinate[1]
                ]);

            }catch(error){

                return null;
            }

            if(
                !Array.isArray(point) ||
                point.length<2 ||
                !Number.isFinite(point[0]) ||
                !Number.isFinite(point[1])
            ){
                return null;
            }

            projected.push([
                point[0],
                point[1]
            ]);
        }

        return projected;
    }

    function create(options){

        const opts=options || {};

        if(
            !opts.root ||
            typeof opts.root.append!=='function' ||
            typeof opts.projection!=='function' ||
            !global.d3 ||
            typeof global.d3.line!=='function'
        ){
            throw new Error(
                'Routing layer dependencies unavailable'
            );
        }

        const root=opts.root;

        const projection=opts.projection;

        let activeResult=null;

        let destroyed=false;

        const layer=root.append('g')

            .attr(
                'class',
                'gsd-routing-geometry-layer'
            )

            .attr(
                'data-gsd-routing-layer',
                '1'
            )

            .attr(
                'pointer-events',
                'none'
            )

            .attr(
                'aria-hidden',
                'true'
            )

            .attr(
                'display',
                'none'
            );

        /*
         * Optional insertion before an existing layer
         * keeps markers and interaction targets above
         * the routing geometry.
         */

        const layerNode=layer.node();

        const beforeNode=
            opts.beforeLayer &&
            typeof opts.beforeLayer.node==='function'

                ? opts.beforeLayer.node()

                : null;

        if(
            beforeNode &&
            beforeNode.parentNode===
                layerNode.parentNode
        ){

            layerNode.parentNode.insertBefore(
                layerNode,
                beforeNode
            );
        }

        const casing=layer.append('path')

            .attr(
                'class',
                'gsd-routing-geometry-casing'
            )

            .attr('fill','none')

            .attr('stroke','#ffffff')

            .attr('stroke-width',6.5)

            .attr(
                'stroke-linejoin',
                'round'
            )

            .attr(
                'stroke-linecap',
                'round'
            )

            .attr(
                'vector-effect',
                'non-scaling-stroke'
            );

        const line=layer.append('path')

            .attr(
                'class',
                'gsd-routing-geometry-line'
            )

            .attr('fill','none')

            .attr('stroke','#2563eb')

            .attr('stroke-width',3.5)

            .attr('stroke-opacity',0.95)

            .attr(
                'stroke-linejoin',
                'round'
            )

            .attr(
                'stroke-linecap',
                'round'
            )

            .attr(
                'vector-effect',
                'non-scaling-stroke'
            );

        const lineGenerator=global.d3.line()

            .x(point=>point[0])

            .y(point=>point[1])

            .curve(global.d3.curveLinear);

        function hide(){

            casing.attr('d',null);

            line.attr('d',null);

            layer.attr(
                'display',
                'none'
            );

            layer.attr(
                'data-relation-id',
                null
            );
        }

        function clear(){

            activeResult=null;

            if(!destroyed){

                hide();
            }
        }

        function redraw(){

            if(
                destroyed ||
                !activeResult
            ){
                return false;
            }

            const projected=projectGeometry(
                activeResult.geometry,
                projection
            );

            if(!projected){

                hide();

                return false;
            }

            let pathData;

            try{

                pathData=lineGenerator(
                    projected
                );

            }catch(error){

                hide();

                return false;
            }

            if(
                typeof pathData!=='string' ||
                pathData.length===0 ||
                /NaN|Infinity/.test(pathData)
            ){

                hide();

                return false;
            }

            casing.attr(
                'd',
                pathData
            );

            line.attr(
                'd',
                pathData
            );

            layer.attr(
                'data-relation-id',
                String(activeResult.id_hubungan)
            );

            layer.attr(
                'display',
                null
            );

            return true;
        }

        function setResult(result){

            if(destroyed){
                return false;
            }

            if(!validateResult(result)){

                clear();

                return false;
            }

            /*
             * Keep an immutable geometry snapshot.
             * Never reference mutable response objects.
             */

            activeResult=Object.freeze({

                id_hubungan:
                    result.id_hubungan,

                attribution:
                    result.attribution,

                geometry:Object.freeze({

                    type:'LineString',

                    coordinates:Object.freeze(

                        result.geometry.coordinates.map(
                            point=>Object.freeze([
                                point[0],
                                point[1]
                            ])
                        )

                    )
                })
            });

            return redraw();
        }

        function matches(relationId){

            return !!activeResult
                && validId(relationId)
                && activeResult.id_hubungan===relationId;
        }

        function state(){

            return Object.freeze({

                active:activeResult!==null,

                id_hubungan:
                    activeResult
                        ? activeResult.id_hubungan
                        : null,

                coordinate_count:
                    activeResult
                        ? activeResult.geometry.coordinates.length
                        : 0,

                attribution:
                    activeResult
                        ? activeResult.attribution
                        : null,

                visible:
                    !destroyed &&
                    layer.attr('display')!=='none'
            });
        }

        function destroy(){

            if(destroyed){
                return;
            }

            clear();

            layer.remove();

            destroyed=true;
        }

        return Object.freeze({

            setResult,

            redraw,

            clear,

            matches,

            state,

            destroy

        });
    }

    global.IASRoadRoutingLayer=Object.freeze({

        version:VERSION,

        create,

        validCoordinate,

        validateGeometry,

        validateResult,

        projectGeometry

    });

})(
    typeof window!=='undefined'
        ? window
        : globalThis
);