(function(){
  var DATA = window.__IAS_HUBUNGAN__ || [];
  var $ = function(id){return document.getElementById(id)};
  var root = $('ias-section'); if(!root) return;
  var COL = {'darat':'#e67e22','laut':'#1688dc','udara':'#8b5cf6','kereta api':'#159b68'};
  var warna = function(m){return COL[String(m).toLowerCase()]||'#64748b'};
  var KELAS = ['<100 km','100–300 km','300–700 km','700–1500 km','>1500 km'];
  var kelas = function(j){return j<100?KELAS[0]:j<300?KELAS[1]:j<700?KELAS[2]:j<=1500?KELAS[3]:KELAS[4]};
  var nf = new Intl.NumberFormat('id-ID'), nf1 = new Intl.NumberFormat('id-ID',{minimumFractionDigits:1,maximumFractionDigits:1});
  var esc = function(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})};
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  DATA.forEach(function(r){ r.kl = r.kl || kelas(r.j); r.sk = r.k.map(function(x){return x.s}); r.hay = (r.a+' '+r.p+' '+r.t+' '+r.m+' '+r.k.map(function(x){return x.n}).join(' ')).toLowerCase(); });

  var S = {moda:{}, prov:'', jarak:'', sektor:'', q:'', asal:null, tujuan:null, kom:null, top:{asal:5,tujuan:5,sektor:5,kom:5,prov:5}};
  var uniq = function(a){return Array.from(new Set(a))};
  var modaList = uniq(DATA.map(function(r){return r.m})).sort(function(a,b){return DATA.filter(function(r){return r.m===b}).length-DATA.filter(function(r){return r.m===a}).length});
  var provList = uniq(DATA.map(function(r){return r.p})).sort();
  var sektorList = uniq([].concat.apply([],DATA.map(function(r){return r.sk}))).sort();

  function pass(r, ex){
    ex = ex||{};
    if(!ex.moda){var ms=Object.keys(S.moda).filter(function(k){return S.moda[k]}); if(ms.length&&ms.indexOf(r.m)<0) return false;}
    if(!ex.prov && S.prov && r.p!==S.prov) return false;
    if(!ex.jarak && S.jarak && r.kl!==S.jarak) return false;
    if(!ex.sektor && S.sektor && r.sk.indexOf(S.sektor)<0) return false;
    if(!ex.asal && S.asal && r.ai!==S.asal.id) return false;
    if(!ex.tujuan && S.tujuan && r.ti!==S.tujuan.id) return false;
    if(!ex.kom && S.kom && !r.k.some(function(x){return x.n.toLowerCase()===S.kom})) return false;
    if(S.q && r.hay.indexOf(S.q.toLowerCase())<0) return false;
    return true;
  }
  var rows = function(ex){return DATA.filter(function(r){return pass(r,ex)})};
  function count(list, keyFn, nameFn){
    var m = Object.create(null); list.forEach(function(r){ keyFn(r).forEach(function(k){ var o=m[k.key]||(m[k.key]={key:k.key,nama:k.nama,n:0}); o.n++; }); });
    return Object.keys(m).map(function(k){return m[k]}).sort(function(a,b){return b.n-a.n||String(a.nama).localeCompare(b.nama)});
  }

  /*
   * Komoditas tersimpan pada tingkat tujuan.
   * Satu entri dapat muncul pada beberapa hubungan moda,
   * tetapi hanya dihitung sekali pada grafik komoditas.
   */
  function entriKomoditasUnik(list){
    var seen = new Set(), hasil = [];

    list.forEach(function(r){
      r.k.forEach(function(x,i){

        var key = x.e != null
          ? String(x.e)
          : String(r.id)+':'+String(r.di || r.ti)+':'+i;

        if(seen.has(key)) return;

        seen.add(key);

        hasil.push(x);
      });
    });

    return hasil;
  }

  /* ---------- kontrol filter ---------- */
  function buildControls(){
    $('f-moda').innerHTML = modaList.map(function(m){return '<button type="button" class="ias-chip" data-m="'+esc(m)+'" aria-pressed="false" style="--c:'+warna(m)+'"><i></i>'+esc(m)+'</button>'}).join('');
    $('f-prov').innerHTML = '<option value="">Semua provinsi</option>'+provList.map(function(p){return '<option>'+esc(p)+'</option>'}).join('');
    $('f-jarak').innerHTML = '<option value="">Semua jarak</option>'+KELAS.map(function(p){return '<option>'+esc(p)+'</option>'}).join('');
    $('f-sektor').innerHTML = '<option value="">Semua sektor</option>'+sektorList.map(function(p){return '<option>'+esc(p)+'</option>'}).join('');
    $('f-moda').addEventListener('click',function(e){var b=e.target.closest('button'); if(!b) return; toggleModa(b.dataset.m)});
    $('f-prov').addEventListener('change',function(){S.prov=this.value; render()});
    $('f-jarak').addEventListener('change',function(){S.jarak=this.value; render()});
    $('f-sektor').addEventListener('change',function(){S.sektor=this.value; render()});
    var t; $('f-q').addEventListener('input',function(){var v=this.value.trim(); clearTimeout(t); t=setTimeout(function(){S.q=v; render()},180)});
    $('ias-status').addEventListener('click',function(e){var b=e.target.closest('[data-clear]'); if(!b) return; clearFacet(b.dataset.clear)});
  }
  function toggleModa(m){S.moda[m]=!S.moda[m]; render()}
  function toggleVal(key, val){S[key]=S[key]===val?'':val; render()}
  function toggleFacet(key, obj){S[key]=(S[key]&&S[key].id===obj.id&&S[key].key===obj.key)?null:obj; render()}
  function clearFacet(k){
    if(k==='all'){S.moda={};S.prov='';S.jarak='';S.sektor='';S.q='';S.asal=null;S.tujuan=null;S.kom=null;$('f-q').value='';}
    else if(k.indexOf('moda:')===0){S.moda[k.slice(5)]=false}
    else if(k==='q'){S.q='';$('f-q').value=''}
    else if(k==='asal'||k==='tujuan'||k==='kom'){S[k]=null}
    else {S[k]=''}
    render();
  }

  /* ---------- tampilan ---------- */
  function animateNum(el, to, fmt){
    var from = parseFloat(el.dataset.v||'0'); el.dataset.v = to;
    if(reduce || from===to){el.textContent=fmt(to);return}
    var t0=performance.now(), d=450;
    (function step(t){var p=Math.min(1,(t-t0)/d), e=1-Math.pow(1-p,3); el.textContent=fmt(from+(to-from)*e); if(p<1) requestAnimationFrame(step)})(t0);
  }
  function renderKpis(list){
    var asal=uniq(list.map(function(r){return r.ai})), tuj=uniq(list.map(function(r){return r.ti}));
    var uni=uniq(asal.concat(tuj));
    var tot=list.reduce(function(a,r){return a+r.j},0), avg=list.length?tot/list.length:0, mx=list.reduce(function(a,r){return Math.max(a,r.j)},0);
    var items=[
      ['Total Hubungan',list.length,'Kombinasi laporan, tujuan, dan moda',0],
      ['Daerah Asal',asal.length,'Kabupaten/kota asal unik',0],
      ['Simpul Tujuan',tuj.length,'Kabupaten/kota tujuan unik',0],
      ['Wilayah Terhubung',uni.length,'Gabungan asal dan tujuan unik',0],
      ['Rata-rata Jarak',Math.round(avg),'Garis lurus, terjauh '+nf.format(Math.round(mx))+' km',0,' km'],
      ['Hubungan per Daerah',asal.length?list.length/asal.length:0,'Rata-rata hubungan tiap daerah asal',1]
    ];
    var el=$('ias-kpis');
    if(!el.children.length){ el.innerHTML = items.map(function(it,i){return '<article class="intram-connect-kpi"><span>'+it[0]+'</span><strong><b data-i="'+i+'">0</b>'+(it[4]?'<em>'+it[4]+'</em>':'')+'</strong><small></small></article>'}).join(''); }
    items.forEach(function(it,i){
      animateNum(el.querySelector('b[data-i="'+i+'"]'), it[1], it[3]?function(v){return nf1.format(v)}:function(v){return nf.format(Math.round(v))});
      el.children[i].querySelector('small').textContent = it[2];
    });
  }
  function renderInsight(list){
    var el=$('ias-insight');
    if(!list.length){el.hidden=true;return} el.hidden=false;
    var mo=count(list,function(r){return [{key:r.m,nama:r.m}]})[0], as=count(list,function(r){return [{key:r.ai,nama:r.a}]})[0], tj=count(list,function(r){return [{key:r.ti,nama:r.t}]})[0];
    var kc=count(list,function(r){return [{key:r.kl,nama:r.kl}]})[0];
    var li=[];
    li.push('Moda dominan: <b>'+esc(mo.nama)+'</b> ('+nf1.format(mo.n/list.length*100)+'% dari hubungan yang ditampilkan).');
    li.push('Daerah asal teraktif: <b>'+esc(as.nama)+'</b> dengan '+nf.format(as.n)+' hubungan.');
    li.push('Simpul tujuan terbanyak dituju: <b>'+esc(tj.nama)+'</b> ('+nf.format(tj.n)+' hubungan).');
    li.push('Sebagian besar hubungan berjarak <b>'+esc(kc.nama)+'</b> ('+nf1.format(kc.n/list.length*100)+'%).');
    el.innerHTML='<strong>Temuan utama</strong><ul>'+li.map(function(x){return '<li>'+x+'</li>'}).join('')+'</ul>';
  }
  function renderStatus(list){
    var chips=[];
    Object.keys(S.moda).filter(function(k){return S.moda[k]}).forEach(function(m){chips.push(['moda:'+m,'Moda: '+m])});
    if(S.prov) chips.push(['prov','Provinsi: '+S.prov]); if(S.jarak) chips.push(['jarak','Jarak: '+S.jarak]); if(S.sektor) chips.push(['sektor','Sektor: '+S.sektor]);
    if(S.asal) chips.push(['asal','Asal: '+S.asal.nama]); if(S.tujuan) chips.push(['tujuan','Tujuan: '+S.tujuan.nama]); if(S.kom) chips.push(['kom','Komoditas: '+S.kom]);
    if(S.q) chips.push(['q','Cari: '+S.q]);
    $('ias-status').innerHTML = '<span class="ias-count">Menampilkan <b>'+nf.format(list.length)+'</b> dari '+nf.format(DATA.length)+' hubungan</span>'+
      chips.map(function(c){return '<button type="button" class="ias-tag" data-clear="'+esc(c[0])+'" title="Hapus filter">'+esc(c[1])+' <span aria-hidden="true">×</span></button>'}).join('')+
      (chips.length?'<button type="button" class="ias-link" data-clear="all">Atur ulang semua</button>':'');
    var act=Object.keys(S.moda).filter(function(k){return S.moda[k]});
    Array.prototype.forEach.call($('f-moda').children,function(b){b.setAttribute('aria-pressed',S.moda[b.dataset.m]?'true':'false')});
    $('f-prov').value=S.prov; $('f-jarak').value=S.jarak; $('f-sektor').value=S.sektor;
  }
  function renderDonut(){
    var list=rows({moda:1}), tot=list.length, items=count(list,function(r){return [{key:r.m,nama:r.m}]});
    var aw=0, arcs='', leg='';
    items.forEach(function(it){
      var pc=tot?it.n/tot*100:0, on=S.moda[it.key], dim=Object.keys(S.moda).some(function(k){return S.moda[k]})&&!on;
      arcs+='<circle class="ias-arc'+(dim?' dim':'')+'" data-m="'+esc(it.key)+'" cx="100" cy="100" r="75" fill="none" stroke="'+warna(it.key)+'" stroke-width="'+(on?30:26)+'" pathLength="100" stroke-dasharray="'+pc.toFixed(3)+' '+(100-pc).toFixed(3)+'" stroke-dashoffset="-'+aw.toFixed(3)+'" transform="rotate(-90 100 100)"><title>'+esc(it.nama)+': '+nf.format(it.n)+' hubungan ('+nf1.format(pc)+'%)</title></circle>';
      aw+=pc;
      leg+='<button type="button" class="intram-cdonut-item ias-leg'+(on?' on':'')+(dim?' dim':'')+'" data-m="'+esc(it.key)+'" aria-pressed="'+(on?'true':'false')+'"><span class="intram-cdonut-dot" style="background:'+warna(it.key)+'"></span><span class="intram-cdonut-name">'+esc(it.nama)+'</span><span class="intram-cdonut-val">'+nf.format(it.n)+'<small> · '+nf1.format(pc)+'%</small></span></button>';
    });
    $('ias-donut').innerHTML='<div class="intram-cdonut-chart"><svg viewBox="0 0 200 200" role="img" aria-label="Distribusi moda"><circle cx="100" cy="100" r="75" fill="none" stroke="#edf2f7" stroke-width="26"/>'+arcs+'</svg><div class="intram-cdonut-center"><strong>'+nf.format(tot)+'</strong><span>Hubungan</span></div></div><div class="intram-cdonut-legend">'+(leg||'<div class="intram-empty">Tidak ada data.</div>')+'</div>';
  }
  function renderJarak(){
    var list=rows({jarak:1}), m={}; list.forEach(function(r){m[r.kl]=(m[r.kl]||0)+1});
    var mx=Math.max.apply(null,KELAS.map(function(k){return m[k]||0}).concat([1])), tot=list.length;
    $('ias-jarak').innerHTML=KELAS.map(function(k){var n=m[k]||0, on=S.jarak===k, dim=S.jarak&&!on;
      return '<button type="button" class="intram-col ias-colbtn'+(on?' on':'')+(dim?' dim':'')+'" data-k="'+esc(k)+'" aria-pressed="'+(on?'true':'false')+'" title="'+esc(k)+': '+nf.format(n)+' hubungan"><span class="intram-col-val">'+nf.format(n)+'</span><div class="intram-col-track"><div class="intram-col-fill" style="height:'+(n?Math.max(3,n/mx*100):0)+'%"></div></div><span class="intram-col-label">'+esc(k)+'</span><span class="intram-col-pct">'+nf1.format(tot?n/tot*100:0)+'%</span></button>'}).join('');
  }
  function rank(id, items, key, color, cur, showPct, total){
    var lim=S.top[key], shown=items.slice(0,lim), mx=Math.max(1,items.length?items[0].n:1);
    var h=shown.map(function(it,i){var on=cur(it);
      return '<button type="button" class="ias-rank'+(on?' on':'')+'" data-i="'+i+'"><span class="intram-connect-row-head"><span>'+(i+1)+'. '+esc(it.nama)+'</span><strong>'+nf.format(it.n)+(showPct&&total?'<small class="intram-muted"> · '+nf1.format(it.n/total*100)+'%</small>':'')+'</strong></span><span class="intram-connect-bar"><span class="intram-connect-fill" style="width:'+(it.n/mx*100)+'%;background:'+color+'"></span></span></button>'}).join('');
    if(!shown.length) h='<div class="intram-empty">Tidak ada data untuk ditampilkan.</div>';
    if(items.length>5) h+='<button type="button" class="ias-more" data-more="'+key+'">'+(lim>5?'Tampilkan lebih sedikit':'Tampilkan '+Math.min(10,items.length)+' teratas')+'</button>';
    var el=$(id); el.innerHTML=h; el._items=shown; return el;
  }
  function renderRanks(){
    var a=count(rows({asal:1}),function(r){return [{key:r.ai,nama:r.a}]});
    var e=rank('ias-asal',a,'asal','#087f83',function(it){return S.asal&&S.asal.id===Number(it.key)}); e.onclick=function(ev){var b=ev.target.closest('.ias-rank'); if(b) toggleFacet('asal',{id:Number(this._items[b.dataset.i].key),nama:this._items[b.dataset.i].nama}); moreHandler(ev)};
    var t=count(rows({tujuan:1}),function(r){return [{key:r.ti,nama:r.t}]});
    e=rank('ias-tujuan',t,'tujuan','#7c3aed',function(it){return S.tujuan&&S.tujuan.id===Number(it.key)}); e.onclick=function(ev){var b=ev.target.closest('.ias-rank'); if(b) toggleFacet('tujuan',{id:Number(this._items[b.dataset.i].key),nama:this._items[b.dataset.i].nama}); moreHandler(ev)};
    var sl=entriKomoditasUnik(rows({sektor:1})), sc=count(sl,function(x){return [{key:x.s,nama:x.s}]}), stot=sc.reduce(function(a,x){return a+x.n},0);
    e=rank('ias-sektor',sc,'sektor','#0d9488',function(it){return S.sektor===it.key},true,stot); e.onclick=function(ev){var b=ev.target.closest('.ias-rank'); if(b) toggleVal('sektor',this._items[b.dataset.i].key); moreHandler(ev)};
    var kc=count(entriKomoditasUnik(rows({kom:1})),function(x){return [{key:x.n.toLowerCase(),nama:x.n}]});
    e=rank('ias-komoditas',kc,'kom','#2563eb',function(it){return S.kom===it.key}); e.onclick=function(ev){var b=ev.target.closest('.ias-rank'); if(b){var k=this._items[b.dataset.i].key; S.kom=S.kom===k?null:k; render()} moreHandler(ev)};
    var pv=count(rows({prov:1}),function(r){return [{key:r.p,nama:r.p}]});
    e=rank('ias-prov',pv,'prov','#d97706',function(it){return S.prov===it.key}); e.onclick=function(ev){var b=ev.target.closest('.ias-rank'); if(b) toggleVal('prov',this._items[b.dataset.i].key); moreHandler(ev)};
    // rata-rata jarak per moda
    var ml=rows({moda:1}), g={}; ml.forEach(function(r){var o=g[r.m]||(g[r.m]={n:0,t:0}); o.n++; o.t+=r.j});
    var arr=Object.keys(g).map(function(k){return {nama:k,avg:g[k].t/g[k].n}}).sort(function(a,b){return b.avg-a.avg}), mx=Math.max(1,arr.length?arr[0].avg:1);
    $('ias-jmoda').innerHTML=arr.length?arr.map(function(x){return '<div class="intram-connect-row"><div class="intram-connect-row-head"><span>'+esc(x.nama)+'</span><strong>'+nf.format(Math.round(x.avg))+' km</strong></div><div class="intram-connect-bar"><div class="intram-connect-fill" style="width:'+Math.max(2,x.avg/mx*100)+'%;background:'+warna(x.nama)+'"></div></div></div>'}).join(''):'<div class="intram-empty">Tidak ada data.</div>';
  }
  function moreHandler(ev){var b=ev.target.closest('.ias-more'); if(!b) return; var k=b.dataset.more; S.top[k]=S.top[k]>5?5:10; render()}

  function render(){
    var list=rows();
    renderStatus(list); renderKpis(list); renderInsight(list); renderDonut(); renderJarak(); renderRanks();
  }

  if(!DATA.length){ $('ias-filters').hidden=true; $('ias-body').hidden=true; $('ias-status').hidden=true; $('ias-empty').hidden=false; return; }
  buildControls();
  $('ias-donut').addEventListener('click',function(e){var b=e.target.closest('[data-m]'); if(b) toggleModa(b.dataset.m)});
  $('ias-jarak').addEventListener('click',function(e){var b=e.target.closest('[data-k]'); if(b) toggleVal('jarak',b.dataset.k)});
  render();
})();
