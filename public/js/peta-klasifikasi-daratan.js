(function(global){

    'use strict';

    // IAS GSD.05C LAND CLASSIFICATION

    const SOURCE='Natural Earth 1:10m Land';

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

    function normalizePoint(point){

        const lon=numeric(point?.lon);

        const lat=numeric(point?.lat);

        if(
            lon===null ||
            lat===null ||
            Math.abs(lon)>180 ||
            Math.abs(lat)>90
        ){
            return null;
        }

        return [lon,lat];

    }

    function normalizeName(value){

        return String(value ?? '')

            .normalize('NFKC')

            .trim()

            .replace(/\s+/g,' ')

            .toLocaleLowerCase('id');

    }

    function positiveId(value){

        const n=numeric(value);

        return Number.isInteger(n) && n>0

            ? String(n)

            : null;

    }

    function administrative(route){

        const a=positiveId(
            route?.id_asal ?? route?.asal?.id
        );

        const b=positiveId(
            route?.id_tujuan ?? route?.tujuan?.id
        );

        const pa=normalizeName(
            route?.asal?.provinsi
        );

        const pb=normalizeName(
            route?.tujuan?.provinsi
        );

        if(a && b && a===b){

            if(pa && pb && pa!==pb){

                return 'UNKNOWN';

            }

            return 'SAME_REGION';

        }

        if(!pa || !pb){

            return 'UNKNOWN';

        }

        if(pa!==pb){

            return 'CROSS_PROVINCE';

        }

        if(a && b && a!==b){

            return 'SAME_PROVINCE';

        }

        return 'UNKNOWN';

    }

    function validCoordinate(p){

        return Array.isArray(p) &&

            p.length>=2 &&

            Number.isFinite(p[0]) &&

            Number.isFinite(p[1]) &&

            Math.abs(p[0])<=180 &&

            Math.abs(p[1])<=90;

    }

    function onSegment(p,a,b){

        const dx=b[0]-a[0];

        const dy=b[1]-a[1];

        const px=p[0]-a[0];

        const py=p[1]-a[1];

        const length=dx*dx+dy*dy;

        if(length===0){

            return Math.hypot(px,py)<1e-10;

        }

        const t=(px*dx+py*dy)/length;

        if(t<0 || t>1){

            return false;

        }

        return Math.hypot(

            px-t*dx,

            py-t*dy

        )<1e-10;

    }

    function inRing(point,ring){

        let inside=false;

        const [x,y]=point;

        for(
            let i=0,j=ring.length-1;
            i<ring.length;
            j=i++
        ){

            const a=ring[i];

            const b=ring[j];

            if(onSegment(point,a,b)){

                return 2;

            }

            if(
                ((a[1]>y)!==(b[1]>y)) &&

                x<(b[0]-a[0])*

                    (y-a[1])/

                    (b[1]-a[1])+a[0]
            ){

                inside=!inside;

            }

        }

        return inside?1:0;

    }

    function inPolygon(point,polygon){

        const outer=inRing(point,polygon[0]);

        if(outer===0) return 0;

        if(outer===2) return 2;

        for(let i=1;i<polygon.length;i++){

            const hole=inRing(point,polygon[i]);

            if(hole===2) return 2;

            if(hole===1) return 0;

        }

        return 1;

    }

    function bboxOf(ring){

        const b=[
            Infinity,Infinity,
            -Infinity,-Infinity
        ];

        for(const p of ring){

            b[0]=Math.min(b[0],p[0]);

            b[1]=Math.min(b[1],p[1]);

            b[2]=Math.max(b[2],p[0]);

            b[3]=Math.max(b[3],p[1]);

        }

        return b;

    }

    function validate(data){

        if(
            data?.type!=='FeatureCollection' ||

            !Array.isArray(data.features) ||

            data.features.length!==633
        ){

            throw new Error(
                'Referensi daratan tidak sesuai.'
            );

        }

        const ids=new Set();

        let pointCount=0;

        const rows=data.features.map(f=>{

            const id=String(
                f.properties?.land_part_id ?? ''
            );

            const polygon=f.geometry?.coordinates;

            if(
                !/^NE-\d+-\d+$/.test(id) ||

                ids.has(id) ||

                f.geometry?.type!=='Polygon' ||

                !Array.isArray(polygon) ||

                !polygon.length
            ){

                throw new Error(
                    'Poligon daratan invalid.'
                );

            }

            ids.add(id);

            for(const ring of polygon){

                if(
                    !Array.isArray(ring) ||

                    ring.length<4 ||

                    !ring.every(validCoordinate)
                ){

                    throw new Error(
                        'Ring daratan invalid.'
                    );

                }

                const a=ring[0];

                const b=ring[ring.length-1];

                if(
                    a[0]!==b[0] ||
                    a[1]!==b[1]
                ){

                    throw new Error(
                        'Ring daratan tidak tertutup.'
                    );

                }

                pointCount+=ring.length;

            }

            return {

                id,

                bbox:bboxOf(polygon[0]),

                polygon

            };

        });

        if(pointCount!==122252){

            throw new Error(
                'Jumlah titik referensi berbeda.'
            );

        }

        return rows;

    }

    function identify(point,rows){

        const p=normalizePoint(point);

        if(!p){

            return {

                status:'INVALID_COORDINATE',

                id:null

            };

        }

        const [x,y]=p;

        const matches=[];

        let boundary=false;

        for(const row of rows){

            const b=row.bbox;

            if(
                x<b[0] || x>b[2] ||
                y<b[1] || y>b[3]
            ){

                continue;

            }

            const result=inPolygon(
                p,row.polygon
            );

            if(result===2){

                boundary=true;

            }else if(result===1){

                matches.push(row.id);

            }

        }

        if(boundary || matches.length>1){

            return {

                status:'AMBIGUOUS',

                id:null

            };

        }

        if(matches.length===1){

            return {

                status:'IDENTIFIED',

                id:matches[0]

            };

        }

        return {

            status:'NOT_IDENTIFIED',

            id:null

        };

    }

    function compareLand(a,b){

        if(
            a?.status!=='IDENTIFIED' ||

            b?.status!=='IDENTIFIED' ||

            !a.id || !b.id
        ){

            return 'UNKNOWN';

        }

        return a.id===b.id

            ? 'SAME_LAND_PART'

            : 'DIFFERENT_LAND_PART';

    }

    function classify(route,rows){

        const asal=identify(
            route?.asal,rows
        );

        const tujuan=identify(
            route?.tujuan,rows
        );

        return {

            administrative:
                administrative(route),

            geographic:
                compareLand(asal,tujuan),

            asal,

            tujuan,

            source:SOURCE,

            routingReady:false,

            crossingRequired:null

        };

    }

    const adminLabels={

        SAME_REGION:'Dalam kabupaten/kota',

        SAME_PROVINCE:'Antarkabupaten/kota satu provinsi',

        CROSS_PROVINCE:'Lintas provinsi',

        UNKNOWN:'Belum teridentifikasi'

    };

    const geoLabels={

        SAME_LAND_PART:'Poligon daratan sama',

        DIFFERENT_LAND_PART:'Indikasi beda daratan',

        UNKNOWN:'Daratan belum teridentifikasi'

    };

    function description(category){

        if(category==='SAME_LAND_PART'){

            return 'Kedua titik berada pada poligon daratan yang sama. Keterhubungan jaringan jalan belum diperiksa.';

        }

        if(category==='DIFFERENT_LAND_PART'){

            return 'Titik berada pada poligon daratan berbeda. Periksa kesinambungan daratan, jembatan dan kemungkinan kebutuhan penyeberangan.';

        }

        return 'Identitas daratan belum dapat dipastikan. Jangan menyimpulkan kebutuhan penyeberangan dari hasil ini.';

    }

    function create(options){

        const cache=new Map();

        let pending=null;

        function load(){

            if(pending){

                return pending;

            }

            pending=Promise.resolve()

                .then(async()=>{

                    if(options.fetchJson){

                        return options.fetchJson(
                            options.url
                        );

                    }

                    const controller=
                        new AbortController();

                    const timer=setTimeout(

                        ()=>controller.abort(),

                        30000

                    );

                    try{

                        const response=await fetch(

                            options.url,

                            {

                                credentials:'same-origin',

                                signal:controller.signal

                            }

                        );

                        if(!response.ok){

                            throw new Error(
                                'HTTP '+response.status
                            );

                        }

                        return await response.json();

                    }finally{

                        clearTimeout(timer);

                    }

                })

                .then(validate)

                .catch(error=>{

                    pending=null;

                    throw error;

                });

            return pending;

        }

        async function locate(point){

            const p=normalizePoint(point);

            if(!p){

                return identify(point,[]);

            }

            const key=JSON.stringify(p);

            if(cache.has(key)){

                return cache.get(key);

            }

            const rows=await load();

            const result=identify(point,rows);

            cache.set(key,result);

            while(cache.size>2048){

                cache.delete(
                    cache.keys().next().value
                );

            }

            return result;

        }

        async function analyze(route){

            const [asal,tujuan]=await Promise.all([

                locate(route.asal),

                locate(route.tujuan)

            ]);

            return {

                administrative:
                    administrative(route),

                geographic:
                    compareLand(asal,tujuan),

                asal,

                tujuan,

                source:SOURCE,

                routingReady:false,

                crossingRequired:null

            };

        }

        return {

            analyze,

            locate,

            load

        };

    }

    global.IASLandClassification=Object.freeze({

        create,

        validate,

        identify,

        administrative,

        compareLand,

        classify,

        inPolygon,

        description,

        adminLabels:Object.freeze(adminLabels),

        geoLabels:Object.freeze(geoLabels)

    });

})(typeof window!=='undefined'?window:globalThis);