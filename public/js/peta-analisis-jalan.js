(function(global){

    'use strict';

    // IAS GSD.04B ROAD ACCESS ANALYSIS

    const EARTH = 6371.0088;

    const RAD = Math.PI / 180;

    const METHOD = 'LOD3_POINT_TO_SEGMENT';

    const SOURCE = 'Kementerian PU - Jalan Nasional';

    function numeric(value){

        if(
            value==null ||
            String(value).trim()===''
        ){
            return null;
        }

        const n=Number(value);

        return Number.isFinite(n)?n:null;

    }

    function validPoint(point){

        if(!point) return false;

        const lat=numeric(point.lat);

        const lon=numeric(point.lon);

        return lat!==null &&
            lon!==null &&
            Math.abs(lat)<=90 &&
            Math.abs(lon)<=180;

    }

    function normalizedPoint(point){

        if(!validPoint(point)){
            throw new Error('Koordinat wilayah tidak valid.');
        }

        return {

            lat:Number(point.lat),

            lon:Number(point.lon)

        };

    }

    function haversine(a,b){

        const dLat=(b.lat-a.lat)*RAD;

        const dLon=(b.lon-a.lon)*RAD;

        const h=

            Math.sin(dLat/2)**2 +

            Math.cos(a.lat*RAD)*

            Math.cos(b.lat*RAD)*

            Math.sin(dLon/2)**2;

        return EARTH*2*Math.asin(

            Math.sqrt(

                Math.max(0,Math.min(1,h))

            )

        );

    }

    // Titik terdekat pada segmen dengan
    // pendekatan proyeksi lokal.

    function nearestSegment(point,a,b){

        const factor=Math.cos(point.lat*RAD);

        const ax=(a[0]-point.lon)*RAD*EARTH*factor;

        const ay=(a[1]-point.lat)*RAD*EARTH;

        const bx=(b[0]-point.lon)*RAD*EARTH*factor;

        const by=(b[1]-point.lat)*RAD*EARTH;

        const dx=bx-ax;

        const dy=by-ay;

        const denominator=dx*dx+dy*dy;

        const t=denominator===0

            ? 0

            : Math.max(

                0,

                Math.min(

                    1,

                    -(ax*dx+ay*dy)/denominator

                )

            );

        const nearest={

            lon:a[0]+t*(b[0]-a[0]),

            lat:a[1]+t*(b[1]-a[1])

        };

        return {

            point:nearest,

            distance:haversine(point,nearest)

        };

    }

    function nearestLine(point,coordinates){

        let best=null;

        for(let i=1;i<coordinates.length;i++){

            const candidate=nearestSegment(

                point,

                coordinates[i-1],

                coordinates[i]

            );

            if(

                !best ||

                candidate.distance<best.distance

            ){

                best=candidate;

            }

        }

        return best;

    }

    function validCoordinate(c){

        return Array.isArray(c) &&

            c.length>=2 &&

            Number.isFinite(c[0]) &&

            Number.isFinite(c[1]) &&

            Math.abs(c[0])<=180 &&

            Math.abs(c[1])<=90;

    }

    function validBounds(b){

        return Array.isArray(b) &&

            b.length===4 &&

            b.every(Number.isFinite) &&

            b[0]>=-180 && b[2]<=180 &&

            b[1]>=-90 && b[3]<=90 &&

            b[0]<=b[2] && b[1]<=b[3];

    }

    // Batas bawah jarak ke bounding box.
    // Dipakai untuk mengurutkan dan membatasi
    // pencarian, bukan sebagai hasil akses.
    //
    // Formula menghitung minimum jarak
    // spherical ke cakupan lon/lat.

    function lowerBoundKm(point,bbox){

        const phi=point.lat*RAD;

        const lo=bbox[1]*RAD;

        const hi=bbox[3]*RAD;

        let delta;

        if(

            point.lon>=bbox[0] &&

            point.lon<=bbox[2]

        ){

            delta=0;

        }else{

            const angle=x=>Math.abs(

                ((x-point.lon+540)%360)-180

            );

            delta=Math.min(

                angle(bbox[0]),

                angle(bbox[2])

            )*RAD;

        }

        const a=Math.sin(phi);

        const b=Math.cos(phi)*Math.cos(delta);

        const optimum=Math.atan2(a,b);

        const candidates=[lo,hi];

        if(optimum>=lo && optimum<=hi){

            candidates.push(optimum);

        }

        const maxCos=Math.max(

            ...candidates.map(lat=>

                a*Math.sin(lat)+b*Math.cos(lat)

            )

        );

        return Math.max(

            0,

            EARTH*Math.acos(

                Math.max(-1,Math.min(1,maxCos))

            )-0.001

        );

    }

    function featureBounds(coordinates){

        const bbox=[

            Infinity,Infinity,

            -Infinity,-Infinity

        ];

        for(const c of coordinates){

            bbox[0]=Math.min(bbox[0],c[0]);

            bbox[1]=Math.min(bbox[1],c[1]);

            bbox[2]=Math.max(bbox[2],c[0]);

            bbox[3]=Math.max(bbox[3],c[1]);

        }

        return bbox;

    }

    function validateCollection(data,entry){

        if(

            data?.type!=='FeatureCollection' ||

            !Array.isArray(data.features) ||

            data.features.length!==entry.features

        ){

            throw new Error(

                'Jumlah ruas geometri tidak sesuai.'

            );

        }

        const seen=new Set();

        return data.features.map(f=>{

            const p=f.properties || {};

            const id=String(p.linkid ?? '').trim();

            const coordinates=f.geometry?.coordinates;

            if(

                !id ||

                seen.has(id) ||

                f.geometry?.type!=='LineString' ||

                !Array.isArray(coordinates) ||

                coordinates.length<2 ||

                !coordinates.every(validCoordinate)

            ){

                throw new Error(

                    'Geometri analisis tidak valid.'

                );

            }

            seen.add(id);

            const bbox=featureBounds(coordinates);

            if(

                bbox[0]<entry.bbox[0] ||

                bbox[1]<entry.bbox[1] ||

                bbox[2]>entry.bbox[2] ||

                bbox[3]>entry.bbox[3]

            ){

                throw new Error(

                    'Geometri di luar bbox manifest.'

                );

            }

            return {

                id,

                properties:p,

                coordinates,

                bbox

            };

        });

    }

    function insertCandidate(top,candidate,limit){

        if(top.some(item=>item.id===candidate.id)){

            return;

        }

        top.push(candidate);

        top.sort((a,b)=>

            a.distance-b.distance ||

            a.id.localeCompare(b.id)

        );

        if(top.length>limit){

            top.length=limit;

        }

    }

    function accessStatus(distance,radius,complete){

        if(!complete || distance==null){

            return 'DATA_BELUM_MEMADAI';

        }

        return distance<=radius

            ? 'DALAM_RADIUS'

            : 'DI_LUAR_RADIUS';

    }

    function normalizeRadius(value){

        const n=Number(value);

        return [25,50,100,150,200].includes(n)

            ? n

            : 50;

    }

    function evaluate(result,radius){

        const km=normalizeRadius(radius);

        const nearest=result.candidates[0] || null;

        return {

            ...result,

            radius:km,

            nearest,

            status:accessStatus(

                nearest?.distance ?? null,

                km,

                result.complete

            ),

            candidatesWithinRadius:

                result.candidates.filter(

                    c=>c.distance<=km

                )

        };

    }

    function create(options){

        const {

            manifestUrl,

            geometryBase,

            fetchJson

        }=options;

        let manifestPromise=null;

        const fileCache=new Map();

        const resultCache=new Map();

        const maxResults=1024;

        const topLimit=3;

        async function readJson(url){

            if(fetchJson){

                return fetchJson(url);

            }

            const controller=new AbortController();

            const timeout=setTimeout(

                ()=>controller.abort(),

                30000

            );

            try{

                const response=await fetch(url,{

                    credentials:'same-origin',

                    redirect:'error',

                    cache:'no-store',

                    headers:{

                        Accept:'application/json'

                    },

                    signal:controller.signal

                });

                if(!response.ok){

                    throw new Error(

                        'HTTP '+response.status

                    );

                }

                return await response.json();

            }finally{

                clearTimeout(timeout);

            }

        }

        function loadManifest(){

            if(manifestPromise){

                return manifestPromise;

            }

            manifestPromise=readJson(manifestUrl)

                .then(data=>{

                    if(

                        !Array.isArray(data.files) ||

                        data.sourceFeatures!==3306 ||

                        data.routingReady!==false

                    ){

                        throw new Error(

                            'Manifest jalan tidak sesuai.'

                        );

                    }

                    const entries=data.files.filter(

                        item=>item.level==='lod3'

                    );

                    if(

                        entries.length!==33 ||

                        entries.reduce(

                            (n,e)=>n+e.features,0

                        )!==3306

                    ){

                        throw new Error(

                            'Cakupan LOD3 tidak sesuai.'

                        );

                    }

                    const seen=new Set();

                    for(const item of entries){

                        if(

                            !/^\d{2}$/.test(

                                item.provinceCode

                            ) ||

                            item.file!==

                                `lod3/pu-${item.provinceCode}.geojson` ||

                            seen.has(item.file) ||

                            !validBounds(item.bbox) ||

                            !Number.isInteger(item.features) ||

                            item.features<1

                        ){

                            throw new Error(

                                'Entri manifest tidak valid.'

                            );

                        }

                        seen.add(item.file);

                    }

                    return entries;

                })

                .catch(error=>{

                    manifestPromise=null;

                    throw error;

                });

            return manifestPromise;

        }

        function loadFile(entry){

            if(fileCache.has(entry.file)){

                return fileCache.get(entry.file);

            }

            const url=geometryBase+

                '/lod3/'+entry.provinceCode;

            const promise=readJson(url)

                .then(data=>

                    validateCollection(data,entry)

                )

                .catch(error=>{

                    fileCache.delete(entry.file);

                    throw error;

                });

            fileCache.set(entry.file,promise);

            return promise;

        }

        async function search(point){

            const entries=await loadManifest();

            const ordered=entries.map(entry=>({

                entry,

                bound:lowerBoundKm(

                    point,

                    entry.bbox

                )

            })).sort((a,b)=>a.bound-b.bound);

            const top=[];

            const failures=[];

            let filesRead=0;

            let testedRoads=0;

            for(const item of ordered){

                const worst=top.length===topLimit

                    ? top[top.length-1].distance

                    : Infinity;

                // Toleransi tambahan 15 meter:
                // konservatif terhadap simplifikasi.

                if(item.bound>worst+0.015){

                    break;

                }

                let rows;

                try{

                    rows=await loadFile(item.entry);

                    filesRead++;

                }catch(error){

                    failures.push({

                        file:item.entry.file,

                        bound:item.bound,

                        message:error.message

                    });

                    continue;

                }

                for(const row of rows){

                    const limit=top.length===topLimit

                        ? top[top.length-1].distance

                        : Infinity;

                    if(

                        lowerBoundKm(point,row.bbox)

                            >limit+0.015

                    ){

                        continue;

                    }

                    const nearest=nearestLine(

                        point,

                        row.coordinates

                    );

                    testedRoads++;

                    if(!nearest) continue;

                    insertCandidate(top,{

                        id:row.id,

                        properties:row.properties,

                        point:nearest.point,

                        coordinates:row.coordinates,

                        distance:nearest.distance

                    },topLimit);

                }

            }

            const finalLimit=top.length===topLimit

                ? top[top.length-1].distance

                : Infinity;

            const relevantFailures=failures.filter(

                item=>item.bound<=finalLimit+0.015

            );

            return {

                method:METHOD,

                source:SOURCE,

                year:2025,

                semester:2,

                toleranceMeter:15,

                complete:relevantFailures.length===0 &&

                    top.length>0,

                point,

                candidates:top,

                filesRead,

                testedRoads,

                failures:relevantFailures

            };

        }

        function nearest(point){

            const p=normalizedPoint(point);

            // Koordinat penuh, tidak dibulatkan.

            const key=JSON.stringify([p.lon,p.lat]);

            if(resultCache.has(key)){

                const existing=resultCache.get(key);

                resultCache.delete(key);

                resultCache.set(key,existing);

                return existing;

            }

            const promise=search(p)

                .then(result=>{

                    if(!result.complete){

                        resultCache.delete(key);

                    }

                    return result;

                })

                .catch(error=>{

                    resultCache.delete(key);

                    throw error;

                });

            resultCache.set(key,promise);

            while(resultCache.size>maxResults){

                resultCache.delete(

                    resultCache.keys().next().value

                );

            }

            return promise;

        }

        async function analyzeRoute(route,radius){

            if(Number(route?.moda)!==1){

                throw new Error(

                    'Analisis jalan hanya untuk moda Darat.'

                );

            }

            const km=normalizeRadius(radius);

            async function endpoint(point){

                try{

                    return evaluate(

                        await nearest(point),

                        km

                    );

                }catch(error){

                    return evaluate({

                        complete:false,

                        candidates:[],

                        failures:[{

                            message:error.message

                        }]

                    },km);

                }

            }

            const [asal,tujuan]=

                await Promise.all([

                    endpoint(route.asal),

                    endpoint(route.tujuan)

                ]);

            return {

                relationId:String(route.id_hubungan),

                method:METHOD,

                source:SOURCE,

                radius:km,

                asal,

                tujuan,

                routingReady:false,

                statusPasangan:

                    !asal.complete ||

                    !tujuan.complete

                        ? 'DATA_BELUM_MEMADAI'

                        : asal.status==='DALAM_RADIUS' &&

                            tujuan.status==='DALAM_RADIUS'

                            ? 'KEDUA_AKSES_DALAM_RADIUS'

                            : 'AKSES_DI_LUAR_RADIUS'

            };

        }

        // IAS GSD.06.G - ROUTING CORRIDOR ANALYSIS
        async function analyzeCorridor(result,radius,options={}){
            const km=normalizeRadius(radius);

            if(
                result?.status!=='success' ||
                result.id_moda!==1 ||
                result.provider!=='openrouteservice' ||
                result.profile!=='driving-car' ||
                result.geographic!=='SAME_LAND_PART' ||
                result.geometry?.type!=='LineString'
            ){
                throw new Error('Hasil routing tidak valid.');
            }

            const coordinates=result.geometry.coordinates;

            if(
                !Array.isArray(coordinates) ||
                coordinates.length<2 ||
                coordinates.length>250000 ||
                !coordinates.every(validCoordinate)
            ){
                throw new Error('Geometri lintasan tidak valid.');
            }

            const points=coordinates.map(c=>({
                lon:c[0],
                lat:c[1]
            }));

            const cumulative=[0];

            for(let i=1;i<points.length;i++){
                cumulative.push(
                    cumulative[i-1]+
                    haversine(points[i-1],points[i])
                );
            }

            const length=cumulative[cumulative.length-1];

            if(!Number.isFinite(length) || length<=0){
                throw new Error('Panjang lintasan tidak valid.');
            }

            const count=Math.min(
                20,Math.max(2,Math.ceil(length/5)+1)
            );

            const samples=[];
            let segment=1;

            for(let i=0;i<count;i++){
                const target=length*i/(count-1);

                while(
                    segment<points.length-1 &&
                    cumulative[segment]<target
                ){
                    segment++;
                }

                const a=points[segment-1];
                const b=points[segment];
                const span=cumulative[segment]-
                    cumulative[segment-1];

                const t=span>0
                    ? (target-cumulative[segment-1])/span
                    : 0;

                samples.push({
                    lon:a.lon+(b.lon-a.lon)*t,
                    lat:a.lat+(b.lat-a.lat)*t
                });
            }

            const summary={
                relationId:String(result.id_hubungan),
                source:SOURCE,
                method:'SAMPLED_ROUTE_PROXIMITY',
                radius:km,
                sampleCount:count,
                within:0,
                outside:0,
                unknown:0,
                samples:[],
                official:false,
                routingReady:false
            };

            for(const point of samples){
                if(options.signal?.aborted){
                    throw new Error('Analisis dibatalkan.');
                }

                let access;

                try{
                    access=evaluate(await nearest(point),km);
                }catch(error){
                    access=null;
                }

                if(options.signal?.aborted){
                    throw new Error('Analisis dibatalkan.');
                }

                const distance=access?.nearest?.distance;

                let status='DATA_BELUM_MEMADAI';

                if(access?.complete && Number.isFinite(distance)){
                    status=distance<=km
                        ? 'DALAM_RADIUS'
                        : 'DI_LUAR_RADIUS';
                }

                if(status==='DALAM_RADIUS'){
                    summary.within++;
                }else if(status==='DI_LUAR_RADIUS'){
                    summary.outside++;
                }else{
                    summary.unknown++;
                }

                summary.samples.push({
                    point,
                    status,
                    distance:access?.complete &&
                        Number.isFinite(distance)
                        ? distance
                        : null
                });
            }

            summary.complete=summary.unknown===0;

            return summary;
        }

        // END IAS GSD.06.G

        function state(){

            return {

                cachedFiles:fileCache.size,

                cachedLocations:resultCache.size

            };

        }

        return {

            nearest,

            analyzeRoute,
            analyzeCorridor,

            state

        };

    }

    global.IASRoadAnalysis=Object.freeze({

        create,

        numeric,

        validPoint,

        haversine,

        nearestSegment,

        nearestLine,

        lowerBoundKm,

        featureBounds,

        validateCollection,

        accessStatus,

        normalizeRadius,

        evaluate

    });

})(typeof window!=='undefined'?window:globalThis);