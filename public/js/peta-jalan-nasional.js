(function(global){

    'use strict';

    // IAS GSD.03B2 ROAD RENDERER

    const CLASS_COLORS = Object.freeze({

        I: '#087f83',

        II: '#347ca5',

        III: '#94a3b8'

    });

    const CONDITION_COLORS = Object.freeze({

        HIGH: '#159b68',

        MEDIUM: '#d6a128',

        LOW: '#c2410c',

        UNKNOWN: '#64748b'

    });

    const formatter = new Intl.NumberFormat(

        'id-ID',

        {maximumFractionDigits:2}

    );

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

    function percent(value){

        const n=numeric(value);

        return n!==null && n>=0 && n<=100

            ? n

            : null;

    }

    function levelForZoom(zoom){

        const k=Number(zoom)||1;

        if(k<4) return 'lod1';

        if(k<8) return 'lod2';

        return 'lod3';

    }

    function boundsIntersect(a,b){

        return a[0]<=b[2] &&

            a[2]>=b[0] &&

            a[1]<=b[3] &&

            a[3]>=b[1];

    }

    function validBounds(b){

        return Array.isArray(b) &&

            b.length===4 &&

            b.every(Number.isFinite) &&

            b[0]<=b[2] &&

            b[1]<=b[3];

    }

    function conditionCategory(value){

        const n=percent(value);

        if(n===null) return 'UNKNOWN';

        // Kategori visual IAS.
        // Bukan klasifikasi resmi PU.

        if(n>=90) return 'HIGH';

        if(n>=70) return 'MEDIUM';

        return 'LOW';

    }

    function roadColor(properties,mode){

        if(mode==='kondisi'){

            return CONDITION_COLORS[

                conditionCategory(

                    properties.mantap_psn

                )

            ];

        }

        const roadClass=String(

            properties.road_class ?? ''

        ).trim().toUpperCase();

        return CLASS_COLORS[roadClass] ||

            '#64748b';

    }

    function legendItems(mode){

        return mode==='kondisi'

            ? [

                ['Kemantapan 90-100%',CONDITION_COLORS.HIGH],

                ['Kemantapan 70-<90%',CONDITION_COLORS.MEDIUM],

                ['Kemantapan <70%',CONDITION_COLORS.LOW],

                ['Data belum diketahui',CONDITION_COLORS.UNKNOWN]

            ]

            : [

                ['Jalan kelas I',CLASS_COLORS.I],

                ['Jalan kelas II',CLASS_COLORS.II],

                ['Jalan kelas III',CLASS_COLORS.III],

                ['Kelas belum diketahui','#64748b']

            ];

    }

    function featureBounds(feature){

        let a=Infinity;
        let b=Infinity;
        let c=-Infinity;
        let d=-Infinity;

        for(const point of feature.geometry.coordinates){

            a=Math.min(a,point[0]);

            b=Math.min(b,point[1]);

            c=Math.max(c,point[0]);

            d=Math.max(d,point[1]);

        }

        return [a,b,c,d];

    }

    function validateCollection(data,entry){

        if(

            data?.type!=='FeatureCollection' ||

            !Array.isArray(data.features) ||

            data.features.length!==entry.features

        ){

            throw new Error('Struktur geometri tidak sesuai.');

        }

        const seen=new Set();

        return data.features.map(feature=>{

            const g=feature.geometry;

            const id=String(

                feature.properties?.linkid ?? ''

            );

            if(

                !id ||

                seen.has(id) ||

                g?.type!=='LineString' ||

                !Array.isArray(g.coordinates) ||

                g.coordinates.length<2 ||

                !g.coordinates.every(c=>

                    Array.isArray(c) &&

                    c.length>=2 &&

                    Number.isFinite(c[0]) &&

                    Number.isFinite(c[1]) &&

                    Math.abs(c[0])<=180 &&

                    Math.abs(c[1])<=90

                )

            ){

                throw new Error('Feature jalan tidak valid.');

            }

            seen.add(id);

            return {

                feature,

                id,

                bbox:featureBounds(feature)

            };

        });

    }

    function create(options){

        const {

            root,

            beforeLayer,

            svg,

            projection,

            path,

            getTransform,

            getZoom,

            getEnabled,

            getMode,

            onStatus,

            onSelect,

            manifestUrl,

            geometryBase

        }=options;

        const layer=root.insert(

            'g',

            ()=>beforeLayer.node()

        )

            .attr('class','gsd-road-layer')

            .attr('aria-label','Jaringan jalan nasional');

        let manifest=null;

        let manifestPending=null;

        let revision=0;

        let timer=null;

        let active=false;

        let selectedId=null;

        let rendered=[];

        let failureUntil=0;

        let selectedLevel=null;

        const cache=new Map();

        const pending=new Map();

        const failures=new Map();

        const maxCacheBytes=24*1024*1024;

        let cacheBytes=0;

        // Batasi request paralel.

        let running=0;

        const queue=[];

        function pump(){

            while(running<4 && queue.length){

                const job=queue.shift();

                running++;

                Promise.resolve()

                    .then(job.task)

                    .then(job.resolve,job.reject)

                    .finally(()=>{

                        running--;

                        pump();

                    });

            }

        }

        function request(task){

            return new Promise((resolve,reject)=>{

                queue.push({task,resolve,reject});

                pump();

            });

        }

        function status(message){

            if(typeof onStatus==='function'){

                onStatus(message);

            }

        }

        async function readJson(url){

            const controller=new AbortController();

            const timeout=setTimeout(

                ()=>controller.abort(),

                30000

            );

            try{

                const response=await fetch(url,{

                    credentials:'same-origin',

                    cache:'no-store',

                    redirect:'error',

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

            if(manifest){

                return Promise.resolve(manifest);

            }

            if(manifestPending){

                return manifestPending;

            }

            manifestPending=readJson(manifestUrl)

                .then(data=>{

                    if(

                        !Array.isArray(data.files) ||

                        data.sourceFeatures!==3306 ||

                        data.files.length!==99 ||

                        data.routingReady!==false

                    ){

                        throw new Error(

                            'Manifest jalan tidak sesuai.'

                        );

                    }

                    const seen=new Set();

                    for(const entry of data.files){

                        if(

                            !/^lod[123]$/.test(entry.level) ||

                            !/^\d{2}$/.test(entry.provinceCode) ||

                            entry.file!==`${entry.level}/pu-${entry.provinceCode}.geojson` ||

                            !validBounds(entry.bbox) ||

                            !Number.isInteger(entry.features) ||

                            entry.features<1 ||

                            !Number.isFinite(entry.bytes) ||

                            entry.bytes<=0 ||

                            seen.has(entry.file)

                        ){

                            throw new Error(

                                'Entri manifest tidak valid.'

                            );

                        }

                        seen.add(entry.file);

                    }

                    manifest=data;

                    return manifest;

                })

                .finally(()=>{

                    manifestPending=null;

                });

            return manifestPending;

        }

        function evictCache(){

            while(

                cacheBytes>maxCacheBytes &&

                cache.size>1

            ){

                const key=cache.keys().next().value;

                const item=cache.get(key);

                cache.delete(key);

                cacheBytes-=item.bytes;

            }

        }

        function getFile(entry){

            const key=entry.file;

            if(cache.has(key)){

                const item=cache.get(key);

                cache.delete(key);

                cache.set(key,item);

                return Promise.resolve(item.rows);

            }

            if(pending.has(key)){

                return pending.get(key);

            }

            if((failures.get(key)||0)>Date.now()){

                return Promise.reject(

                    new Error('Menunggu retry geometri.')

                );

            }

            const url=geometryBase

                +'/'+entry.level

                +'/'+entry.provinceCode;

            const promise=request(async()=>{

                const data=await readJson(url);

                const rows=validateCollection(

                    data,

                    entry

                );

                cache.set(key,{

                    rows,

                    bytes:entry.bytes

                });

                cacheBytes+=entry.bytes;

                evictCache();

                failures.delete(key);

                return rows;

            })

                .catch(error=>{

                    failures.set(

                        key,

                        Date.now()+30000

                    );

                    throw error;

                })

                .finally(()=>{

                    pending.delete(key);

                });

            pending.set(key,promise);

            return promise;

        }

        function viewportBounds(){

            const node=svg.node();

            const w=node.clientWidth;

            const h=node.clientHeight;

            if(w<50 || h<50){

                return null;

            }

            const transform=getTransform();

            const margin=60;

            const corners=[

                [-margin,-margin],

                [w+margin,-margin],

                [-margin,h+margin],

                [w+margin,h+margin]

            ].map(point=>

                projection.invert(

                    transform.invert(point)

                )

            );

            if(!corners.every(point=>

                Array.isArray(point) &&

                point.every(Number.isFinite)

            )){

                return null;

            }

            const x=corners.map(p=>p[0]);

            const y=corners.map(p=>p[1]);

            // Jika viewport melintasi wrapping dunia,
            // gunakan seluruh cakupan dataset.

            if(

                Math.max(...x)-Math.min(...x)>180 ||

                w/transform.k>=2*Math.PI*projection.scale()

            ){

                return [-180,-90,180,90];

            }

            return [

                Math.min(...x),

                Math.min(...y),

                Math.max(...x),

                Math.max(...y)

            ];

        }

        function repaint(){

            const mode=getMode();

            layer.selectAll('path.gsd-road-visible')

                .attr('stroke',d=>

                    d.id===selectedId

                        ? '#183653'

                        : roadColor(d.feature.properties,mode)

                )

                .attr('stroke-width',d=>

                    d.id===selectedId

                        ? 2.8

                        : getZoom()<4

                            ? 0.85

                            : 1.4

                )

                .attr('stroke-opacity',d=>

                    d.id===selectedId?1:.78

                );

        }

        function renderRows(rows){

            rendered=rows;

            const nodes=layer.selectAll('g.gsd-road')

                .data(rows,d=>d.id)

                .join(enter=>{

                    const group=enter.append('g')

                        .attr('class','gsd-road');

                    group.append('path')

                        .attr('class','gsd-road-visible')

                        .attr('fill','none')

                        .attr('vector-effect','non-scaling-stroke')

                        .attr('stroke-linejoin','round')

                        .attr('stroke-linecap','round')

                        .attr('pointer-events','none');

                    group.append('path')

                        .attr('class','gsd-road-hit')

                        .attr('fill','none')

                        .attr('stroke','transparent')

                        .attr('stroke-width',9)

                        .attr('vector-effect','non-scaling-stroke')

                        .attr('pointer-events','stroke');

                    group.append('title');

                    return group;

                });

            nodes.select('.gsd-road-visible')

                .attr('d',d=>path(d.feature));

            nodes.select('.gsd-road-hit')

                .attr('d',d=>path(d.feature))

                .attr('pointer-events',

                    getZoom()>=4?'stroke':'none'

                )

                .on('click',(event,d)=>{

                    event.stopPropagation();

                    selectedId=d.id;

                    repaint();

                    if(typeof onSelect==='function'){

                        onSelect(d.feature.properties);

                    }

                });

            nodes.select('title')

                .text(d=>{

                    const p=d.feature.properties;

                    return [

                        p.link_name,

                        'Kelas '+(p.road_class||'-')

                    ].join(' | ');

                });

            repaint();

        }

        function clear(){

            revision++;

            if(timer!==null){

                clearTimeout(timer);

                timer=null;

            }

            layer.selectAll('*').remove();

            rendered=[];

            selectedLevel=null;

            selectedId=null;

            active=false;

        }

        async function refresh(){

            if(!getEnabled()){

                clear();

                return;

            }

            active=true;

            const generation=++revision;

            const bounds=viewportBounds();

            if(!bounds) return;

            if(failureUntil>Date.now()){

                status('Data belum tersedia. Coba aktifkan ulang.');

                return;

            }

            const level=levelForZoom(getZoom());

            status('Memuat jaringan jalan...');

            try{

                const index=await loadManifest();

                if(generation!==revision || !getEnabled()){

                    return;

                }

                const entries=index.files.filter(entry=>

                    entry.level===level &&

                    boundsIntersect(entry.bbox,bounds)

                );

                const settled=await Promise.allSettled(

                    entries.map(getFile)

                );

                if(generation!==revision || !getEnabled()){

                    return;

                }

                const unique=new Map();

                let missing=0;

                settled.forEach(result=>{

                    if(result.status!=='fulfilled'){

                        missing++;

                        return;

                    }

                    for(const row of result.value){

                        if(

                            boundsIntersect(row.bbox,bounds)

                        ){

                            unique.set(row.id,row);

                        }

                    }

                });

                selectedLevel=level;

                renderRows([...unique.values()]);

                status(

                    formatter.format(unique.size)

                    +' ruas pada area peta'

                    +' | '+level.toUpperCase()

                    +(missing

                        ? ' | '+missing+' file belum termuat'

                        : '')

                );

            }catch(error){

                if(generation!==revision) return;

                failureUntil=Date.now()+30000;

                renderRows([]);

                status(

                    'Jaringan jalan belum tersedia: '

                    +error.message

                );

                console.warn(

                    '[IAS Jalan Nasional]',

                    error

                );

            }

        }

        function schedule(delay=180){

            if(!getEnabled()){

                clear();

                return;

            }

            // Batalkan hasil async yang sudah usang.

            revision++;

            if(timer!==null){

                clearTimeout(timer);

            }

            timer=setTimeout(()=>{

                timer=null;

                refresh();

            },delay);

        }

        function restart(){

            failureUntil=0;

            failures.clear();

            schedule(0);

        }

        function state(){

            return {

                active,

                level:selectedLevel,

                rendered:rendered.length,

                cachedFiles:cache.size,

                cacheBytes,

                mode:getMode(),

                selectedId

            };

        }

        return {

            schedule,

            clear,

            repaint,

            restart,

            state

        };

    }

    global.IASRoadLayer=Object.freeze({

        create,

        numeric,

        percent,

        levelForZoom,

        boundsIntersect,

        validBounds,

        conditionCategory,

        roadColor,

        legendItems,

        featureBounds,

        validateCollection

    });

})(

    typeof window!=='undefined'

        ? window

        : globalThis

);