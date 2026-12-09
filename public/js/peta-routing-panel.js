(function(global){
    'use strict';

    const VERSION='20261128-gsd06e8d1';

    const format=new Intl.NumberFormat('id-ID',{
        maximumFractionDigits:3
    });

    const distanceFormat=new Intl.NumberFormat('id-ID',{
        maximumFractionDigits:2
    });

    function durationLabel(value){
        const minutes=Math.round(Number(value));
        if(!Number.isFinite(minutes) || minutes<0) return '—';
        const hours=Math.floor(minutes/60);
        const remainder=minutes%60;
        return hours ? hours+' jam '+remainder+' menit' : remainder+' menit';
    }

    function validId(value){

        if(
            typeof value==='string' &&
            /^[1-9]\d*$/.test(value)
        ){
            value=Number(value);
        }

        return Number.isSafeInteger(value) &&
            value>0
                ? value
                : null;
    }

    function node(tag,className,text){

        const element=global.document.createElement(tag);

        if(className){
            element.className=className;
        }

        if(text!==undefined){
            element.textContent=String(text);
        }

        return element;
    }

    function relationKey(route){

        if(!route){
            return null;
        }

        const id=validId(route.id_hubungan);

        if(id===null || Number(route.moda)!==1){
            return null;
        }

        return JSON.stringify([
            id,
            route.asal?.lon,
            route.asal?.lat,
            route.tujuan?.lon,
            route.tujuan?.lat
        ]);
    }

    function eligibility(route,land,enabled){

        if(!route || Number(route.moda)!==1){
            return {
                allowed:false,
                message:'Routing jalan hanya tersedia untuk moda darat.'
            };
        }

        if(validId(route.id_hubungan)===null){
            return {
                allowed:false,
                message:'Identitas hubungan tidak valid.'
            };
        }

        if(land==='LOADING'){
            return {
                allowed:false,
                message:'Memeriksa klasifikasi geografis...'
            };
        }

        if(land==='DIFFERENT_LAND_PART'){
            return {
                allowed:false,
                message:'Routing lintas poligon daratan belum tersedia. Perlu pemeriksaan jembatan atau penyeberangan.'
            };
        }

        if(land!=='SAME_LAND_PART'){
            return {
                allowed:false,
                message:'Identitas daratan belum dapat dipastikan.'
            };
        }

        if(enabled!==true){
            return {
                allowed:false,
                message:'Pengiriman koordinat ke provider routing belum diizinkan atau layanan belum aktif.'
            };
        }

        return {
            allowed:true,
            message:'Perhitungan dilakukan hanya setelah tombol Hitung Rute Jalan ditekan.'
        };
    }

    function create(options){

        const opts=options || {};

        if(
            !global.IASRoadRouting ||
            !opts.host ||
            typeof opts.getRoute!=='function'
        ){
            throw new Error(
                'Routing panel dependencies unavailable'
            );
        }

        const host=opts.host;

        const routing=global.IASRoadRouting.create({
            endpoint:opts.endpoint,
            timeoutMs:60000
        });

        const enabled=opts.enabled===true;

        let destroyed=false;

        let panel=null;

        let anchor=null;

        let currentKey=null;

        let currentSignature=null;

        let revision=0;

        let scheduled=false;

        let pending=false;

        let failure=null;

        let result=null;

        let observer=null;

        function publishResult(value){

            if(typeof opts.onResult==='function'){

                try{
                    opts.onResult(value);
                }catch(error){
                    console.warn(
                        '[IAS] Routing result callback failed.'
                    );
                }
            }
        }

        function notify(){

            if(typeof opts.onLayout==='function'){
                opts.onLayout();
            }
        }

        function removePanel(){

            if(panel){
                panel.remove();
            }

            panel=null;

            anchor=null;

            currentSignature=null;
        }

        function resetState(){

            revision++;

            routing.clear();

            pending=false;

            failure=null;

            result=null;

            currentSignature=null;

            publishResult(null);
        }

        function selected(){

            if(destroyed || host.hidden){
                return null;
            }

            const route=opts.getRoute();

            return relationKey(route)!==null
                ? route
                : null;
        }

        function landState(route,landHost){

            if(
                !route ||
                !landHost ||
                landHost.dataset.routingRelation
                    !==String(route.id_hubungan)
            ){
                return 'LOADING';
            }

            return landHost.dataset.routingGeographic
                || 'UNKNOWN';
        }

        function button(label,handler,secondary=false){

            const element=node(
                'button',
                secondary
                    ? 'gsd-routing-button gsd-routing-secondary'
                    : 'gsd-routing-button',
                label
            );

            element.type='button';

            element.addEventListener('click',event=>{

                event.preventDefault();

                event.stopPropagation();

                if(!element.disabled && !destroyed){
                    handler();
                }
            });

            return element;
        }

        function metric(label,value){

            const cell=node(
                'div',
                'gsd-routing-metric'
            );

            cell.append(
                node('small','',label),
                node('strong','',value)
            );

            return cell;
        }

        function paint(route,land){

            const state=eligibility(
                route,
                land,
                enabled
            );

            const signature=JSON.stringify([
                relationKey(route),
                land,
                enabled,
                pending,
                routing.busy(),
                failure?.code || null,
                failure?.retryAfter || null,
                result?.calculated_at || null
            ]);

            if(
                currentSignature===signature &&
                panel &&
                panel.isConnected
            ){
                return;
            }

            currentSignature=signature;

            panel.replaceChildren();

            const title=node(
                'strong',
                'gsd-routing-title',
                'Konektivitas jaringan jalan'
            );

            const subtitle=node(
                'small',
                'gsd-routing-subtitle',
                'OpenRouteService | Driving-car'
            );

            panel.append(
                title,
                subtitle
            );

            const status=node(
                'div',
                'gsd-routing-status'
            );

            status.setAttribute(
                'role',
                'status'
            );

            status.setAttribute(
                'aria-live',
                'polite'
            );

            if(pending){

                status.dataset.state='loading';

                status.textContent=
                    'Menghitung rute jaringan jalan...';

                panel.append(
                    status,
                    button(
                        'Batalkan perhitungan',
                        clear,
                        true
                    )
                );

            }else if(result){

                status.dataset.state='success';

                status.textContent=
                    'Rute jaringan jalan ditemukan.';

                const metrics=node(
                    'div',
                    'gsd-routing-metrics'
                );

                metrics.append(

                    metric(
                        'Jarak tempuh',
                        distanceFormat.format(
                            result.distance_km
                        )+' km'
                    ),

                    metric(
                        'Estimasi perjalanan',
                        durationLabel(result.duration_minutes)
                    )

                );

                const info=node(
                    'small',
                    'gsd-routing-subtitle',
                    'Geometri: LineString | '+
                    format.format(
                        result.coordinate_count
                    )+' titik'
                );

                const technical=node('details','gsd-routing-technical');
                technical.append(
                    node('summary','','Detail teknis routing'),
                    info
                );

                const attribution=node(
                    'small',
                    'gsd-routing-attribution',
                    result.attribution
                );

                panel.append(
                    status,
                    metrics,
                    technical,
                    attribution,
                    button(
                        'Hapus hasil rute',
                        clear,
                        true
                    )
                );

            }else{

                if(failure){

                    status.dataset.state='error';

                    status.textContent=
                        failure.message;

                    if(
                        Number.isFinite(
                            failure.retryAfter
                        ) &&
                        failure.retryAfter>0
                    ){
                        status.textContent+=
                            ' Waktu tunggu: '+
                            failure.retryAfter+
                            ' detik.';
                    }

                }else{

                    status.dataset.state=
                        state.allowed
                            ? 'ready'
                            : 'blocked';

                    status.textContent=
                        state.message;
                }

                const calculateButton=button(

                    failure
                        ? 'Hitung ulang rute jalan'
                        : 'Hitung Rute Jalan',

                    calculate

                );

                calculateButton.disabled=
                    !state.allowed ||
                    routing.busy();

                panel.append(
                    status,
                    calculateButton
                );
            }

            panel.appendChild(
                node(
                    'small',
                    'gsd-routing-disclaimer',
                    'Estimasi jaringan OpenStreetMap untuk mobil. Bukan rute resmi PU, bukan jaminan kelayakan angkutan barang, dan bukan jarak garis lurus.'
                )
            );

            notify();
        }

        function sync(){

            if(destroyed){
                return;
            }

            const route=selected();

            const key=relationKey(route);

            if(key!==currentKey){

                resetState();

                currentKey=key;
            }

            const landHost=host.querySelector(
                '[data-gsd-land-summary]'
            );

            if(!route || !landHost){

                if(result || pending || failure){
                    resetState();
                }

                removePanel();

                publishResult(null);

                return;
            }

            const land=landState(
                route,
                landHost
            );

            if(
                land!=='SAME_LAND_PART' &&
                (result || pending || failure)
            ){
                resetState();
            }

            if(
                anchor!==landHost ||
                !panel ||
                !panel.isConnected
            ){

                removePanel();

                anchor=landHost;

                panel=node(
                    'section',
                    'gsd-routing-panel'
                );

                panel.dataset.gsdRoutingPanel='1';

                panel.setAttribute(
                    'aria-label',
                    'Konektivitas jaringan jalan'
                );

                landHost.after(panel);
            }

            paint(route,land);

            publishResult(getResult());
        }

        function schedule(){

            if(scheduled || destroyed){
                return;
            }

            scheduled=true;

            Promise.resolve().then(()=>{

                scheduled=false;

                if(!destroyed){
                    sync();
                }
            });
        }

        async function calculate(){

            const route=selected();

            const key=relationKey(route);

            const landHost=host.querySelector(
                '[data-gsd-land-summary]'
            );

            const land=landState(
                route,
                landHost
            );

            if(
                pending ||
                routing.busy() ||
                !eligibility(
                    route,
                    land,
                    enabled
                ).allowed
            ){
                return;
            }

            if(key!==currentKey){
                sync();
                return;
            }

            const requestRevision=++revision;

            pending=true;

            failure=null;

            result=null;

            currentSignature=null;

            sync();

            function requestContextValid(){

                const activeRoute=selected();

                const activeLandHost=host.querySelector(
                    '[data-gsd-land-summary]'
                );

                return !destroyed &&
                    requestRevision===revision &&
                    key===relationKey(activeRoute) &&
                    eligibility(
                        activeRoute,
                        landState(activeRoute,activeLandHost),
                        enabled
                    ).allowed;
            }

            if(!requestContextValid()){

                if(requestRevision===revision){
                    resetState();
                }

                schedule();

                return;
            }

            try{

                const response=await routing.calculate(
                    validId(route.id_hubungan)
                );

                if(requestContextValid()){
                    result=response;
                }

            }catch(error){

                if(requestContextValid()){

                    if(error?.code!=='REQUEST_CANCELLED'){

                        failure={
                            code:error?.code ||
                                'ROUTING_FAILED',

                            message:
                                error instanceof
                                    global.IASRoadRouting.RoutingError

                                    ? error.message
                                    : 'Perhitungan rute jalan gagal.',

                            retryAfter:
                                error?.retryAfter || null
                        };
                    }
                }

            }finally{

                // Only the current request owns pending state.
                if(requestRevision===revision){

                    pending=false;
                }

                // Refresh busy state after any request settles.
                currentSignature=null;

                schedule();
            }
        }

        function clear(){

            resetState();

            schedule();
        }

        function getResult(){

            if(destroyed || !result || pending){

                return null;
            }

            const route=selected();

            if(
                !route ||
                currentKey!==relationKey(route) ||
                result.id_hubungan!==validId(route.id_hubungan)
            ){
                return null;
            }

            const landHost=host.querySelector(
                '[data-gsd-land-summary]'
            );

            const land=landState(
                route,
                landHost
            );

            if(!eligibility(route,land,enabled).allowed){

                return null;
            }

            return result;
        }

        /*
         * Observe the existing detail card, not the map SVG.
         *
         * No polling, fetch, zoom listener or automatic
         * routing dispatch is installed.
         */

        observer=new global.MutationObserver(
            schedule
        );

        observer.observe(host,{

            subtree:true,

            childList:true,

            attributes:true,

            attributeFilter:[
                'hidden',
                'data-routing-relation',
                'data-routing-geographic'
            ]
        });

        function onChange(){
            schedule();
        }

        global.document.addEventListener(
            'change',
            onChange,
            true
        );

        function destroy(){

            destroyed=true;

            observer.disconnect();

            global.document.removeEventListener(
                'change',
                onChange,
                true
            );

            resetState();

            removePanel();
        }

        schedule();

        return Object.freeze({

            sync:schedule,

            clear,

            getResult,

            destroy

        });
    }

    global.IASRoadRoutingPanel=Object.freeze({

        version:VERSION,

        create,

        eligibility,

        relationKey

    });

})(
    typeof window!=='undefined'
        ? window
        : globalThis
);