(function(global){

    'use strict';

    const enc = new TextEncoder();

    const fmt = new Intl.NumberFormat('id-ID',{

        maximumFractionDigits:2

    });

    const mimeXlsx =

        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

    function escapeHtml(value){

        return String(value ?? '')

            .replace(/[&<>"']/g,c=>({

                '&':'&amp;',

                '<':'&lt;',

                '>':'&gt;',

                '"':'&quot;',

                "'":'&#39;'

            })[c]);

    }

    function escapeXml(value){

        return String(value ?? '')

            .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F\uFFFE\uFFFF]/g,'')

            .replace(/[&<>"']/g,c=>({

                '&':'&amp;',

                '<':'&lt;',

                '>':'&gt;',

                '"':'&quot;',

                "'":'&apos;'

            })[c]);

    }

    function safeCsv(value){

        if(value===null || value===undefined){

            return '""';

        }

        if(typeof value==='number'){

            return Number.isFinite(value)

                ? String(value)

                : '""';

        }

        let text = String(value);

        // Cegah formula injection ketika CSV
        // dibuka menggunakan aplikasi spreadsheet.

        if(/^[\s\uFEFF]*[=+\-@]/.test(text) ||

            /^[\t\r\n]/.test(text)){

            text = "'" + text;

        }

        return '"' + text.replace(/"/g,'""') + '"';

    }

    function csv(rows){

        return '\uFEFF' +

            rows.map(row=>row.map(safeCsv).join(','))

                .join('\r\n');

    }

    function saveBlob(blob,name){

        const url = URL.createObjectURL(blob);

        const a = document.createElement('a');

        a.href = url;

        a.download = name;

        document.body.appendChild(a);

        a.click();

        a.remove();

        setTimeout(()=>URL.revokeObjectURL(url),30000);

    }

    function timestamp(){

        const d = new Date();

        const p = n=>String(n).padStart(2,'0');

        return [

            d.getFullYear(),

            p(d.getMonth()+1),

            p(d.getDate())

        ].join('') + '-' + [

            p(d.getHours()),

            p(d.getMinutes()),

            p(d.getSeconds())

        ].join('');

    }

    function namaFile(suffix,ext){

        return 'IAS-Geospasial-' +

            suffix + '-' + timestamp() + '.' + ext;

    }

    // ========================================
    // XLSX NATIVE - ZIP STORE + OPEN XML
    // ========================================

    const crcTable = new Uint32Array(256);

    for(let n=0;n<256;n++){

        let c=n;

        for(let k=0;k<8;k++){

            c=(c&1)

                ? 0xEDB88320^(c>>>1)

                : c>>>1;

        }

        crcTable[n]=c>>>0;

    }

    function crc32(bytes){

        let c=0xFFFFFFFF;

        for(const b of bytes){

            c=crcTable[(c^b)&255]^(c>>>8);

        }

        return (c^0xFFFFFFFF)>>>0;

    }

    function zipStore(entries){

        const localParts=[];

        const centralParts=[];

        let offset=0;

        let centralSize=0;

        for(const entry of entries){

            const name=enc.encode(entry.name);

            const content=typeof entry.content==='string'

                ? enc.encode(entry.content)

                : entry.content;

            const crc=crc32(content);

            const local=new Uint8Array(30+name.length);

            const lv=new DataView(local.buffer);

            lv.setUint32(0,0x04034b50,true);

            lv.setUint16(4,20,true);

            lv.setUint16(6,0x0800,true);

            lv.setUint16(8,0,true);

            lv.setUint16(12,33,true);

            lv.setUint32(14,crc,true);

            lv.setUint32(18,content.length,true);

            lv.setUint32(22,content.length,true);

            lv.setUint16(26,name.length,true);

            local.set(name,30);

            localParts.push(local,content);

            const central=new Uint8Array(46+name.length);

            const cv=new DataView(central.buffer);

            cv.setUint32(0,0x02014b50,true);

            cv.setUint16(4,20,true);

            cv.setUint16(6,20,true);

            cv.setUint16(8,0x0800,true);

            cv.setUint16(10,0,true);

            cv.setUint16(14,33,true);

            cv.setUint32(16,crc,true);

            cv.setUint32(20,content.length,true);

            cv.setUint32(24,content.length,true);

            cv.setUint16(28,name.length,true);

            cv.setUint32(42,offset,true);

            central.set(name,46);

            centralParts.push(central);

            centralSize+=central.length;

            offset+=local.length+content.length;

        }

        const end=new Uint8Array(22);

        const ev=new DataView(end.buffer);

        ev.setUint32(0,0x06054b50,true);

        ev.setUint16(8,entries.length,true);

        ev.setUint16(10,entries.length,true);

        ev.setUint32(12,centralSize,true);

        ev.setUint32(16,offset,true);

        return new Blob(

            [...localParts,...centralParts,end],

            {type:mimeXlsx}

        );

    }

    function colName(index){

        let result='';

        let n=index+1;

        while(n>0){

            n--;

            result=String.fromCharCode(65+n%26)+result;

            n=Math.floor(n/26);

        }

        return result;

    }

    const xmlHeader =

        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';

    const sheetNs =

        'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    const relNs =

        'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    const packageRelNs =

        'http://schemas.openxmlformats.org/package/2006/relationships';

    function sheetXml(rows){

        const maxCols=Math.max(

            1,

            ...rows.map(row=>row.length)

        );

        const cols=Array.from(

            {length:maxCols},

            (_,i)=>{

                const width=i===0?36:i===1?32:24;

                return `<col min="${i+1}" max="${i+1}" width="${width}" customWidth="1"/>`;

            }

        ).join('');

        const content=rows.map((row,ri)=>{

            const cells=row.map((value,ci)=>{

                const ref=colName(ci)+(ri+1);

                const style=ri===0?' s="1"':'';

                if(value===null || value===undefined){

                    return `<c r="${ref}"${style}/>`;

                }

                if(typeof value==='number' &&

                    Number.isFinite(value)){

                    return `<c r="${ref}"${style}><v>${value}</v></c>`;

                }

                // Semua teks sebagai inlineStr.
                // Tidak membuat formula spreadsheet.

                const val=escapeXml(

                    String(value).slice(0,32767)

                );

                return `<c r="${ref}"${style} t="inlineStr"><is><t xml:space="preserve">${val}</t></is></c>`;

            }).join('');

            return `<row r="${ri+1}">${cells}</row>`;

        }).join('');

        return xmlHeader +

            `<worksheet xmlns="${sheetNs}">` +

            '<sheetViews><sheetView workbookViewId="0">' +

            '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>' +

            '</sheetView></sheetViews>' +

            `<cols>${cols}</cols>` +

            `<sheetData>${content}</sheetData>` +

            `</worksheet>`;

    }

    function xlsx(sheets){

        if(!sheets.length){

            throw new Error('Workbook kosong.');

        }

        const files=[];

        const overrides=sheets.map((_,i)=>

            `<Override PartName="/xl/worksheets/sheet${i+1}.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>`

        ).join('');

        files.push({

            name:'[Content_Types].xml',

            content:xmlHeader +

                '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' +

                '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' +

                '<Default Extension="xml" ContentType="application/xml"/>' +

                '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' +

                '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' +

                overrides+'</Types>'

        });

        files.push({

            name:'_rels/.rels',

            content:xmlHeader +

                `<Relationships xmlns="${packageRelNs}">` +

                `<Relationship Id="rId1" Type="${relNs}/officeDocument" Target="xl/workbook.xml"/>` +

                '</Relationships>'

        });

        files.push({

            name:'xl/workbook.xml',

            content:xmlHeader +

                `<workbook xmlns="${sheetNs}" xmlns:r="${relNs}"><sheets>` +

                sheets.map((sheet,i)=>{

                    const name=escapeXml(

                        String(sheet.name)

                            .replace(/[\[\]:*?\/\\]/g,' ')

                            .slice(0,31)

                    );

                    return `<sheet name="${name}" sheetId="${i+1}" r:id="rId${i+1}"/>`;

                }).join('') +

                '</sheets></workbook>'

        });

        files.push({

            name:'xl/_rels/workbook.xml.rels',

            content:xmlHeader +

                `<Relationships xmlns="${packageRelNs}">` +

                sheets.map((_,i)=>

                    `<Relationship Id="rId${i+1}" Type="${relNs}/worksheet" Target="worksheets/sheet${i+1}.xml"/>`

                ).join('') +

                `<Relationship Id="rId${sheets.length+1}" Type="${relNs}/styles" Target="styles.xml"/>` +

                '</Relationships>'

        });

        files.push({

            name:'xl/styles.xml',

            content:xmlHeader +

                `<styleSheet xmlns="${sheetNs}">` +

                '<fonts count="2">' +

                '<font><sz val="11"/><name val="Calibri"/></font>' +

                '<font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font>' +

                '</fonts>' +

                '<fills count="3">' +

                '<fill><patternFill patternType="none"/></fill>' +

                '<fill><patternFill patternType="gray125"/></fill>' +

                '<fill><patternFill patternType="solid"><fgColor rgb="FF183653"/><bgColor indexed="64"/></patternFill></fill>' +

                '</fills>' +

                '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>' +

                '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>' +

                '<cellXfs count="2">' +

                '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>' +

                '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>' +

                '</cellXfs>' +

                '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>' +

                '</styleSheet>'

        });

        sheets.forEach((sheet,i)=>{

            files.push({

                name:`xl/worksheets/sheet${i+1}.xml`,

                content:sheetXml(sheet.rows)

            });

        });

        return zipStore(files);

    }

    // ========================================
    // DATA TABLE
    // ========================================

    function facilityRows(s){

        return [

            [

                'ID fasilitas',

                'Nama fasilitas',

                'Moda',

                'Kabupaten/Kota',

                'Provinsi',

                'Latitude',

                'Longitude',

                'Sumber data',

                'Status seleksi spasial',

                'Status verifikasi',

                'Tipe terminal',

                'Kategori OSM',

                'Status pencocokan'

            ],

            ...s.facilities.map(f=>[

                f.id,

                f.nama,

                s.modeNames[f.id_moda] || 'Lainnya',

                f.kab_kota || '',

                f.provinsi || '',

                Number(f.lat),

                Number(f.lon),

                f.sumber || '',

                f.is_osm

                    ? 'OSM - indikatif'

                    : f.perlu_verifikasi

                        ? 'Perlu pemeriksaan'

                        : f.layak_rekomendasi===true &&

                            [1,2,3,4].includes(Number(f.id_moda))

                            ? 'Layak seleksi spasial'

                            : 'Tidak layak seleksi',

                f.status_verifikasi || '',

                f.tipe_terminal || '',

                f.jenis_fasilitas_osm || '',

                f.status_pencocokan || ''

            ])

        ];

    }

    // IAS GAP EXPORT V24

    function gapRows(s){

        return [
            [
                'ID wilayah',
                'Kabupaten/Kota',
                'Provinsi',
                'Moda',
                'Radius analisis (km)',
                'Kategori',
                'Jarak akses geografis (km)',
                'Ruas jalan / fasilitas terdekat',
                'Sumber referensi',
                'Kandidat fasilitas layak',
                'Jumlah laporan',
                'Jumlah hubungan',
                'Peran wilayah',
                'Referensi laporan',
                'Basis analisis',
                'Kelas jalan',
                'Kemantapan ruas (%)',
                'Terminal Kemenhub dalam radius',
                'Terminal GeoJSON dalam radius',
                'Kandidat terminal OSM dalam radius',
                'Catatan analisis'
            ],

            ...s.gaps.map(g=>{

                const road=Number(g.moda)===1;
                const h=g.hybrid;
                const f=g.fasilitas;

                return [
                    g.id,
                    g.nama,
                    g.provinsi || '',
                    s.modeNames[g.moda] || '',
                    s.radius,
                    g.status,

                    Number.isFinite(g.jarak)
                        ? Number(g.jarak.toFixed(3))
                        : null,

                    f?.nama || '',

                    road
                        ? 'Kementerian PU - Jalan Nasional, 2025 Semester 2'
                        : f?.sumber || '',

                    road ? null : g.jumlahKandidat,

                    g.laporan.size,
                    g.hubungan.size,
                    [...g.peran].join(', '),
                    [...g.laporan.values()].join(', '),

                    road
                        ? 'Jaringan jalan nasional'
                        : 'Fasilitas transportasi',

                    road ? f?.roadClass ?? '' : '',
                    road ? f?.mantap ?? null : null,

                    road ? h?.kemenhub ?? null : null,
                    road ? h?.geojson ?? null : null,
                    road ? h?.osmCount ?? null : null,

                    road
                        ? 'Jarak geografis ke segmen LOD3, bukan jarak tempuh kendaraan. Terminal hanya referensi pendukung. OSM belum diverifikasi.'
                        : 'Jarak geografis menuju fasilitas, bukan jarak perjalanan kendaraan.'
                ];
            })
        ];
    }

    // END IAS GAP EXPORT V24


    // IAS GSR.09A EXPORT SYNC

    function relationRows(s){

        const rows=[

            [
                'ID hubungan',
                'ID laporan',
                'Nomor laporan',
                'Tanggal pengajuan',
                'Status geospasial',
                'Daerah asal',
                'Provinsi asal',
                'Daerah tujuan',
                'Provinsi tujuan',
                'Moda',
                'Klasifikasi',
                'Jarak geografis (km)'
            ]

        ];

        const seen=new Set();

        (s.relations || []).forEach(r=>{

            const key=String(r.id_hubungan);

            if(seen.has(key)) return;

            seen.add(key);

            rows.push([

                r.id_hubungan,

                r.id,

                r.laporan,

                r.tanggal_pengajuan || '',

                s.relationStatusLabels?.[
                    r.kategori_geospasial
                ] || r.kategori_geospasial || '',

                r.asal?.nama || '',

                r.asal?.provinsi || '',

                r.tujuan?.nama || '',

                r.tujuan?.provinsi || '',

                r.nama_moda ||
                    s.modeNames[r.moda] || '',

                r.klasifikasi || '',

                r.jarak ?? null

            ]);

        });

        return rows;

    }

    function commodityRows(s){

        const rows=[

            [
                'ID laporan',
                'Nomor laporan',
                'ID detail tujuan',
                'Daerah asal',
                'Daerah tujuan',
                'Moda terkait',
                'ID entri komoditas',
                'Komoditas',
                'Sektor',
                'Jumlah',
                'Satuan'
            ]

        ];

        const entries=new Map();

        (s.relations || []).forEach(r=>{

            const commodities=Array.isArray(r.komoditas)
                ? r.komoditas
                : [];

            commodities.forEach((k,index)=>{

                if(!k) return;

                const name=String(
                    k.nama ?? ''
                ).trim();

                if(!name) return;

                const entryId=k.id_entri==null
                    ? 'index:'+index
                    : String(k.id_entri);

                const key=JSON.stringify([

                    r.id,

                    r.id_detail_tujuan,

                    entryId

                ]);

                if(!entries.has(key)){

                    const value=k.jumlah;

                    const quantity=

                        value!==null &&

                        value!==undefined &&

                        String(value).trim()!=='' &&

                        Number.isFinite(Number(value))

                            ? Number(value)

                            : null;

                    entries.set(key,{

                        route:r,

                        entryId,

                        name,

                        sector:k.sektor || '',

                        quantity,

                        unit:String(
                            k.satuan ?? ''
                        ).trim(),

                        modes:new Set()

                    });

                }

                const moda=r.nama_moda ||
                    s.modeNames[r.moda];

                if(moda){

                    entries.get(key).modes.add(moda);

                }

            });

        });

        entries.forEach(item=>{

            const r=item.route;

            rows.push([

                r.id,

                r.laporan,

                r.id_detail_tujuan,

                r.asal?.nama || '',

                r.tujuan?.nama || '',

                [...item.modes].join(', '),

                item.entryId,

                item.name,

                item.sector,

                item.quantity,

                item.unit || 'Belum diketahui'

            ]);

        });

        return rows;

    }

    function summaryRows(s){

        const stats=s.stats;

        return [

            ['Indikator','Nilai'],

            ['Waktu ekspor',s.time],

            ['Filter moda',s.filters.moda],

            ['Filter status',s.filters.status || ''],

            ['Filter asal',s.filters.asal || ''],

            ['Filter tujuan',s.filters.tujuan || ''],

            ['Jumlah hubungan',s.relationStats?.total ?? 0],

            ['Jumlah laporan unik',s.relationStats?.reports ?? 0],

            ['Wilayah asal unik',s.relationStats?.origins ?? 0],

            ['Wilayah tujuan unik',s.relationStats?.destinations ?? 0],

            ['Hubungan final',s.relationStats?.final ?? 0],

            ...(s.bolehPraFinal?[

                ['Hubungan siap review',s.relationStats?.review ?? 0],

                ['Hubungan menunggu SRT',s.relationStats?.srt ?? 0]

            ]:[]),

            ['Entri komoditas unik',commodityRows(s).length-1],

            ['Radius rekomendasi (km)',s.radius],

            ['Filter sumber',s.filters.sumber],

            ['Kategori OSM',s.filters.osm],

            ['Layer fasilitas',s.filters.layer],

            ['Cakupan fasilitas akun',s.accountTotal],

            ['Fasilitas sesuai filter',stats.total],

            ['Layak seleksi spasial',stats.eligible],

            ['OSM indikatif',stats.osm],

            ['Perlu pemeriksaan non-OSM',stats.warning],

            ['Non-OSM tidak layak lainnya',stats.otherIneligible],

            ['Kabupaten/Kota terdata',stats.regions],

            ['Tanpa referensi wilayah',stats.noRegion],

            ['Fasilitas Darat',stats.perModa[1]],

            ['Fasilitas Laut',stats.perModa[2]],

            ['Fasilitas Udara',stats.perModa[3]],

            ['Fasilitas Kereta Api',stats.perModa[4]],

            ['Moda lainnya',stats.perModa.lainnya],

            ['Kemenhub',stats.sources.kemenhub],

            ['GeoJSON tambahan',stats.sources.geojson],

            ['OpenStreetMap',stats.sources.osm],

            ['Sumber lainnya',stats.sources.lainnya],

            ['Gap analysis',s.gapEnabled?'Aktif':'Nonaktif'],

            ['Radius gap (km)',s.radius],

            ['Filter kategori gap',s.gapFilter],

            ['Kebutuhan wilayah-moda',s.gapStats?.total ?? null],

            ['Dalam radius',s.gapStats?.dalam ?? null],

            ['Di luar radius',s.gapStats?.luar ?? null],

            ['Data belum memadai',s.gapStats?.unknown ?? null],

            ['Baris gap diekspor',s.gaps.length],

            ['Zoom peta',s.zoom],

            ['Batasan',s.disclaimer]

        ];

    }

    function recommendationRows(s){

        const data=s.recommendation;

        const rows=[['Indikator','Nilai']];

        if(!data){

            rows.push(['Status','Tidak ada pengajuan terpilih']);

            return rows;

        }

        const r=data.route;

        const p=data.pair;

        rows.push(

            ['Nomor laporan',r.laporan],

            ['ID hubungan',r.id_hubungan],

            ['Moda',s.modeNames[r.moda] || ''],

            ['Daerah asal',r.asal.nama],

            ['Daerah tujuan',r.tujuan.nama],

            ['Klasifikasi',r.klasifikasi || ''],

            ['Kandidat layak',data.eligible],

            ['Status pengajuan',

                s.relationStatusLabels?.[
                    r.kategori_geospasial
                ] || r.kategori_geospasial || ''

            ],

            ['Radius akses (km)',data.radius ?? s.radius],

            ['Status akses asal',data.statusAsal || ''],

            ['Status akses tujuan',data.statusTujuan || ''],

            ['Kandidat dalam radius asal',data.jumlahDalamAsal ?? 0],

            ['Kandidat dalam radius tujuan',data.jumlahDalamTujuan ?? 0],

            ['Status pasangan',data.statusPasangan || ''],

            ['Referensi fasilitas terdekat asal',

                data.terdekatAsal?.f?.nama || ''

            ],

            ['Jarak terdekat asal (km)',

                data.terdekatAsal?.jarak ?? null

            ],

            ['Referensi fasilitas terdekat tujuan',

                data.terdekatTujuan?.f?.nama || ''

            ],

            ['Jarak terdekat tujuan (km)',

                data.terdekatTujuan?.jarak ?? null

            ],

            ['Jenis pasangan',!p?'Tidak tersedia':data.automatic?'Otomatis':'Alternatif'],

            ['Status',p?'Pasangan tersedia':'Pasangan belum tersedia']

        );

        if(p){

            rows.push(

                ['Fasilitas asal',p.a.nama],

                ['Sumber fasilitas asal',p.a.sumber || ''],

                ['Jarak akses asal (km)',p.da],

                ['Fasilitas tujuan',p.b.nama],

                ['Sumber fasilitas tujuan',p.b.sumber || ''],

                ['Jarak akses tujuan (km)',p.db],

                ['Jarak antarfasilitas (km)',data.between],

                ['Total jarak akses (km)',p.total]

            );

        }

        rows.push(['Batasan',s.disclaimer]);

        return rows;

    }

    // ========================================
    // PNG PETA
    // ========================================

    function cloneMapSvg(svg){

        const clone=svg.cloneNode(true);

        const originalNodes=[svg,...svg.querySelectorAll('*')];

        const clonedNodes=[clone,...clone.querySelectorAll('*')];

        const props=[

            'fill',

            'fill-opacity',

            'stroke',

            'stroke-width',

            'stroke-opacity',

            'stroke-dasharray',

            'stroke-linecap',

            'stroke-linejoin',

            'opacity',

            'display',

            'visibility',

            'font-family',

            'font-size',

            'font-weight',

            'font-style',

            'letter-spacing',

            'text-anchor',

            'dominant-baseline',

            'paint-order',

            'vector-effect',

            'color'

        ];

        originalNodes.forEach((node,i)=>{

            const target=clonedNodes[i];

            if(!target) return;

            const style=getComputedStyle(node);

            props.forEach(prop=>{

                const value=style.getPropertyValue(prop);

                if(value){

                    target.style.setProperty(prop,value);

                }

            });

        });

        clone.querySelectorAll(

            'script,foreignObject,title'

        ).forEach(node=>node.remove());

        clone.querySelectorAll('*').forEach(node=>{

            [...node.attributes].forEach(attr=>{

                if(/^on/i.test(attr.name)){

                    node.removeAttribute(attr.name);

                }

            });

        });

        clone.setAttribute(

            'xmlns',

            'http://www.w3.org/2000/svg'

        );

        const width=svg.clientWidth;

        const height=svg.clientHeight;

        if(width<50 || height<50){

            throw new Error('Ukuran peta belum siap.');

        }

        clone.setAttribute('width',width);

        clone.setAttribute('height',height);

        if(!clone.hasAttribute('viewBox')){

            clone.setAttribute(

                'viewBox',

                `0 0 ${width} ${height}`

            );

        }

        return {

            width,

            height,

            xml:new XMLSerializer().serializeToString(clone)

        };

    }

    function loadImage(url){

        return new Promise((resolve,reject)=>{

            const img=new Image();

            img.onload=()=>resolve(img);

            img.onerror=()=>reject(

                new Error('Peta tidak dapat dirender.')

            );

            img.src=url;

        });

    }

    function wrapText(ctx,text,x,y,maxWidth,lineHeight){

        let line='';

        const words=String(text).split(/\s+/);

        words.forEach(word=>{

            const next=line?line+' '+word:word;

            if(line && ctx.measureText(next).width>maxWidth){

                ctx.fillText(line,x,y);

                line=word;

                y+=lineHeight;

            }else{

                line=next;

            }

        });

        if(line){

            ctx.fillText(line,x,y);

            y+=lineHeight;

        }

        return y;

    }


    // IAS GSR.09B VISUAL EXPORT

    function visualExportMetadata(s){

        const stats=s.relationStats || {};
        const filters=s.filters || {};

        const lines=[

            'Waktu ekspor: '+(s.time || '-'),

            'Moda: '+(filters.moda || 'Semua moda'),

            'Status: '+(filters.status ||

                (s.bolehPraFinal
                    ? 'Sesuai cakupan Intram'
                    : 'Verifikasi Final')),

            'Asal: '+(filters.asal || 'Semua daerah asal'),

            'Tujuan: '+(filters.tujuan || 'Semua daerah tujuan'),

            'Hubungan: '+(stats.total ?? 0)+

                ' | Laporan unik: '+(stats.reports ?? 0),

            'Final: '+(stats.final ?? 0),

            'Radius analisis: '+s.radius+' km',

            'Referensi fasilitas: '+

                (filters.sumber || 'Semua sumber'),

            'Kategori OSM: '+(filters.osm || 'Semua'),

            'Layer fasilitas: '+(filters.layer || '-')

        ];

        if(s.bolehPraFinal){

            lines.push(

                'Siap/sedang ditinjau: '+(stats.review ?? 0),

                'Menunggu SRT: '+(stats.srt ?? 0)

            );

        }

        return lines;

    }

    function visualExportLegend(s){

        const entries=[

            {label:'Moda Darat',color:'#e67e22',type:'line'},

            {label:'Moda Laut',color:'#1688dc',type:'line'},

            {label:'Moda Udara',color:'#8b5cf6',type:'line'},

            {label:'Moda Kereta Api',color:'#159b68',type:'line'},

            {label:'Verifikasi Final',color:'#475569',type:'line'}

        ];

        if(s.bolehPraFinal){

            entries.push(

                {
                    label:'Siap/sedang ditinjau Intram',
                    color:'#475569',
                    type:'line',
                    dash:[6,4]
                },

                {
                    label:'Menunggu rekomendasi teknis',
                    color:'#475569',
                    type:'line',
                    dash:[2,4]
                }

            );

        }

        if(s.recommendation){

            entries.push(

                {
                    label:'Akses fasilitas pilihan',
                    color:'#d18a3a',
                    type:'line',
                    dash:[4,3]
                },

                {
                    label:'Relasi antarfasilitas indikatif',
                    color:'#17466c',
                    type:'line'
                },

                {
                    label:'Radius: dalam cakupan',
                    color:'#087f83',
                    type:'circle'
                },

                {
                    label:'Radius: di luar cakupan',
                    color:'#c2410c',
                    type:'circle'
                },

                {
                    label:'Radius: data belum memadai',
                    color:'#64748b',
                    type:'circle'
                }

            );

        }

        if(s.filters?.layer==='Aktif'){

            entries.push(

                {label:'Terminal / Darat',color:'#e67e22',type:'dot'},

                {label:'Pelabuhan',color:'#1688dc',type:'dot'},

                {label:'Bandara',color:'#8b5cf6',type:'dot'},

                {label:'Stasiun',color:'#159b68',type:'dot'},

                {label:'Kandidat OSM',color:'#f59e0b',type:'dot'},

                {label:'Objek OSM lainnya',color:'#94a3b8',type:'dot'},

                {label:'Perlu pemeriksaan',color:'#dc2626',type:'dot'}

            );

        }

        if(s.gapEnabled){

            entries.push(

                {label:'Gap: dalam radius',color:'#159b68',type:'dot'},

                {label:'Gap: di luar radius',color:'#c2410c',type:'dot'},

                {label:'Gap: data belum memadai',color:'#64748b',type:'dot'}

            );

        }

        return entries;

    }

    function visualExportRecommendation(s){

        const data=s.recommendation;

        if(!data){

            return ['Tidak ada hubungan pengajuan terpilih.'];

        }

        const r=data.route;
        const pair=data.pair;

        const km=value=>{

            return value==null ||
                !Number.isFinite(Number(value))

                ? '-'

                : fmt.format(Number(value))+' km';

        };

        const lines=[

            r.laporan+' | '+(r.nama_moda ||

                s.modeNames[r.moda] || '-'),

            r.asal.nama+' - '+r.tujuan.nama,

            'Status: '+(

                s.relationStatusLabels?.[
                    r.kategori_geospasial
                ] || r.kategori_geospasial || '-'

            ),

            'Radius akses: '+(data.radius ?? s.radius)+' km'

        ];

        if(pair){

            lines.push(

                'Fasilitas asal: '+pair.a.nama+

                    ' | Akses: '+km(pair.da),

                'Fasilitas tujuan: '+pair.b.nama+

                    ' | Akses: '+km(pair.db),

                'Total jarak akses: '+km(pair.da+pair.db),

                'Jenis pasangan: '+(

                    data.automatic
                        ? 'Otomatis'
                        : 'Alternatif'

                )

            );

        }else{

            lines.push(

                'Pasangan fasilitas dalam radius belum tersedia.',

                'Referensi asal: '+(

                    data.terdekatAsal?.f?.nama || '-'

                )+' | '+km(data.terdekatAsal?.jarak),

                'Referensi tujuan: '+(

                    data.terdekatTujuan?.f?.nama || '-'

                )+' | '+km(data.terdekatTujuan?.jarak)

            );

        }

        return lines;

    }

    function visualWrappedLines(ctx,text,maxWidth){

        const result=[];

        let line='';

        String(text ?? '').split(/\s+/).forEach(word=>{

            const next=line?line+' '+word:word;

            if(ctx.measureText(next).width<=maxWidth){

                line=next;

                return;

            }

            if(line){

                result.push(line);
                line='';

            }

            if(ctx.measureText(word).width<=maxWidth){

                line=word;

                return;

            }

            // Nama fasilitas panjang tidak boleh
            // keluar dari batas kanvas.

            for(const char of word){

                const candidate=line+char;

                if(line &&

                    ctx.measureText(candidate).width>maxWidth){

                    result.push(line);
                    line=char;

                }else{

                    line=candidate;

                }

            }

        });

        if(line) result.push(line);

        return result;

    }


    async function mapCanvas(s){

        const map=cloneMapSvg(s.svg);

        const blob=new Blob(

            [map.xml],

            {type:'image/svg+xml;charset=utf-8'}

        );

        const url=URL.createObjectURL(blob);

        try{

            const image=await loadImage(url);

            const width=Math.max(900,map.width);

            const mapHeight=map.height*width/map.width;

            const measureCanvas=document.createElement('canvas');

            const measure=measureCanvas.getContext('2d');

            if(!measure){

                throw new Error('Canvas tidak tersedia.');

            }

            measure.font='12px Arial';

            const pad=22;
            const contentWidth=width-pad*2;
            const lineHeight=17;

            const metadata=visualExportMetadata(s);

            const recommendation=visualExportRecommendation(s);

            const legend=visualExportLegend(s);

            const metadataLines=metadata.flatMap(line=>

                visualWrappedLines(
                    measure,
                    line,
                    contentWidth
                )

            );

            const recommendationLines=recommendation.flatMap(line=>

                visualWrappedLines(
                    measure,
                    line,
                    contentWidth
                )

            );

            const notes=visualWrappedLines(

                measure,

                s.disclaimer ||

                    'Jarak geografis bukan lintasan transportasi aktual.',

                contentWidth

            );

            const cols=width>=1250?3:2;

            const colWidth=contentWidth/cols;

            const legendHeight=Math.ceil(

                legend.length/cols

            )*24;

            const header=80+

                metadataLines.length*lineHeight;

            const footer=105+

                legendHeight+

                recommendationLines.length*lineHeight+

                notes.length*lineHeight;

            const height=header+mapHeight+footer;

            const scale=Math.min(

                2,

                4096/width,

                4096/height,

                Math.sqrt(16000000/(width*height))

            );

            const canvas=document.createElement('canvas');

            canvas.width=Math.max(
                1,
                Math.floor(width*scale)
            );

            canvas.height=Math.max(
                1,
                Math.floor(height*scale)
            );

            const ctx=canvas.getContext('2d');

            if(!ctx){

                throw new Error('Canvas tidak tersedia.');

            }

            ctx.scale(scale,scale);

            ctx.fillStyle='#ffffff';

            ctx.fillRect(0,0,width,height);

            // HEADER LAPORAN

            ctx.fillStyle='#183653';

            ctx.fillRect(0,0,width,header);

            ctx.fillStyle='#ffffff';

            ctx.font='bold 22px Arial';

            ctx.fillText(

                'IAS - Peta Geospasial Transportasi',

                pad,33

            );

            ctx.fillStyle='#d5e4ed';

            ctx.font='12px Arial';

            let y=60;

            metadataLines.forEach(line=>{

                ctx.fillText(line,pad,y);

                y+=lineHeight;

            });

            // PETA AKTUAL DAN RADIUS

            ctx.fillStyle='#d6eaf3';

            ctx.fillRect(

                0,header,width,mapHeight

            );

            ctx.drawImage(

                image,

                0,header,width,mapHeight

            );

            // LEGENDA PETA

            y=header+mapHeight+25;

            ctx.fillStyle='#183653';

            ctx.font='bold 14px Arial';

            ctx.fillText(

                'Legenda hubungan dan fasilitas',

                pad,y

            );

            y+=24;

            const legendTop=y;

            ctx.font='11px Arial';

            legend.forEach((entry,i)=>{

                const x=pad+(i%cols)*colWidth;

                const ly=legendTop+

                    Math.floor(i/cols)*24;

                ctx.save();

                ctx.strokeStyle=entry.color;

                ctx.fillStyle=entry.color;

                ctx.lineWidth=2;

                if(entry.type==='line'){

                    ctx.setLineDash(entry.dash || []);

                    ctx.beginPath();

                    ctx.moveTo(x,ly-4);

                    ctx.lineTo(x+23,ly-4);

                    ctx.stroke();

                }else if(entry.type==='circle'){

                    ctx.setLineDash([3,2]);

                    ctx.beginPath();

                    ctx.arc(x+10,ly-4,7,0,Math.PI*2);

                    ctx.stroke();

                }else{

                    ctx.beginPath();

                    ctx.arc(x+10,ly-4,4.5,0,Math.PI*2);

                    ctx.fill();

                }

                ctx.restore();

                ctx.fillStyle='#334155';

                ctx.fillText(

                    entry.label,

                    x+32,ly,

                    colWidth-36

                );

            });

            y=legendTop+legendHeight+12;

            // REKOMENDASI TERPILIH

            ctx.fillStyle='#183653';

            ctx.font='bold 14px Arial';

            ctx.fillText(

                'Rekomendasi spasial terpilih',

                pad,y

            );

            y+=22;

            ctx.fillStyle='#334155';

            ctx.font='12px Arial';

            recommendationLines.forEach(line=>{

                ctx.fillText(line,pad,y);

                y+=lineHeight;

            });

            y+=8;

            // BATASAN ANALISIS

            ctx.fillStyle='#64748b';

            notes.forEach(line=>{

                ctx.fillText(line,pad,y);

                y+=lineHeight;

            });

            return canvas;

        }finally{

            URL.revokeObjectURL(url);

        }

    }


    function canvasBlob(canvas){

        return new Promise((resolve,reject)=>{

            canvas.toBlob(blob=>{

                if(blob){

                    resolve(blob);

                }else{

                    reject(new Error('Gagal membuat PNG.'));

                }

            },'image/png');

        });

    }

    // ========================================
    // PDF MELALUI DIALOG CETAK BROWSER
    // ========================================

    function htmlTable(rows){

        if(!rows.length) return '';

        return '<table><thead><tr>' +

            rows[0].map(cell=>

                `<th>${escapeHtml(cell)}</th>`

            ).join('') +

            '</tr></thead><tbody>' +

            rows.slice(1).map(row=>

                '<tr>' +

                row.map(cell=>{

                    const value=typeof cell==='number'

                        ? fmt.format(cell)

                        : cell;

                    return `<td>${escapeHtml(value)}</td>`;

                }).join('') +

                '</tr>'

            ).join('') +

            '</tbody></table>';

    }

    async function printReport(s,win){

        const canvas=await mapCanvas(s);

        if(win.closed){

            throw new Error('Jendela cetak ditutup.');

        }

        const image=canvas.toDataURL('image/png');

        // PDF fasilitas menggunakan tabel ringkas
        // agar tetap terbaca pada kertas A4 landscape.

        const facilityPrint=[

            [

                'Nama fasilitas',

                'Moda',

                'Kabupaten/Kota',

                'Provinsi',

                'Sumber',

                'Status'

            ],

            ...facilityRows(s).slice(1).map(row=>[

                row[1],

                row[2],

                row[3],

                row[4],

                row[7],

                row[8]

            ])

        ];

        const gapPrint=[
            [
                'Wilayah',
                'Moda',
                'Radius (km)',
                'Kategori',
                'Jarak akses (km)',
                'Ruas / fasilitas',
                'Kelas jalan',
                'Kemantapan (%)',
                'Laporan'
            ],

            ...gapRows(s).slice(1).map(row=>[
                row[1],
                row[3],
                row[4],
                row[5],
                row[6],
                row[7],
                row[15],
                row[16],
                row[10]
            ])
        ];

        const stats=s.stats;

        win.document.open();

        win.document.write(`

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>IAS - Laporan Geospasial</title>
<style>

@page {
    size:A4 landscape;
    margin:12mm;
}

* {
    box-sizing:border-box;
}

body {
    font-family:Arial,sans-serif;
    color:#183653;
    font-size:10px;
    margin:0;
    background:#fff;
}

h1 {
    font-size:22px;
    margin:0 0 6px;
}

h2 {
    font-size:15px;
    margin:16px 0 8px;
}

p {
    line-height:1.5;
}

.meta {
    color:#64748b;
    margin:4px 0 12px;
}

.map {
    display:block;
    width:100%;
    max-height:125mm;
    object-fit:contain;
    object-position:center;
    border:1px solid #dce5ee;
}

.cards {
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:8px;
    margin:10px 0;
}

.metric {
    padding:10px;
    border:1px solid #dce5ee;
    border-radius:6px;
}

.metric span {
    display:block;
    color:#64748b;
}

.metric strong {
    display:block;
    font-size:20px;
    margin-top:4px;
}

table {
    width:100%;
    border-collapse:collapse;
    table-layout:auto;
    font-size:9px;
    margin:8px 0 16px;
}

th,td {
    border:1px solid #dce5ee;
    padding:6px;
    text-align:left;
    vertical-align:top;
    overflow-wrap:anywhere;
}

th {
    background:#183653;
    color:#fff;
    font-weight:700;
}

thead {
    display:table-header-group;
}

tr {
    break-inside:avoid;
}

.new-page {
    break-before:page;
}

.note {
    font-size:9px;
    color:#64748b;
}

.toolbar {
    padding:10px 0;
    text-align:right;
}

button {
    border:1px solid #cbd5e1;
    border-radius:6px;
    padding:8px 15px;
    background:#fff;
    cursor:pointer;
}

@media screen {
    body {
        max-width:1100px;
        margin:25px auto;
        padding:15px;
    }
}

@media print {
    .toolbar {
        display:none;
    }
    body {
        print-color-adjust:exact;
        -webkit-print-color-adjust:exact;
    }
}

</style>
</head>
<body>

<div class="toolbar">
    <button id="print-report">Cetak / Simpan PDF</button>
</div>

<h1>Laporan Analisis Geospasial IAS</h1>

<p class="meta">

    ${visualExportMetadata(s).map(line=>

        escapeHtml(line)

    ).join(' &nbsp; | &nbsp; ')}

</p>

<div class="cards">

    ${[

        ['Hubungan sesuai filter',s.relationStats?.total ?? 0],

        ['Laporan unik',s.relationStats?.reports ?? 0],

        ['Hubungan final',s.relationStats?.final ?? 0],

        ['Fasilitas sesuai filter',stats.total]

    ].map(item=>`

        <div class="metric">

            <span>${escapeHtml(item[0])}</span>

            <strong>${fmt.format(item[1])}</strong>

        </div>

    `).join('')}

</div>

<img class="map" src="${image}" alt="Peta Geospasial IAS">

<p class="note">${escapeHtml(s.disclaimer)}</p>

<section class="new-page">

    <h2>Ringkasan dan parameter analisis</h2>

    ${htmlTable(summaryRows(s))}

    <h2>Rekomendasi spasial terpilih</h2>

    ${htmlTable(recommendationRows(s))}

</section>

<section class="new-page">

    <h2>Hubungan pengajuan sesuai filter</h2>

    ${htmlTable(

        relationRows(s).map(row=>[

            row[2],

            row[4],

            row[5],

            row[7],

            row[9],

            row[11]

        ])

    )}

</section>

<section class="new-page">

    <h2>Komoditas pada hubungan pengajuan</h2>

    <p class="note">

        Komoditas dihitung berdasarkan entri tujuan.

        Jumlah tidak digandakan karena penggunaan

        beberapa moda. Satuan asli dipertahankan.

    </p>

    ${htmlTable(

        commodityRows(s).map(row=>[

            row[1],

            row[4],

            row[5],

            row[7],

            row[9],

            row[10]

        ])

    )}

</section>

${s.gapEnabled?`

<section class="new-page">

    <h2>Analisis kesenjangan akses transportasi</h2>

    <p>

        Radius analisis: ${s.radius} km.

        Data ditampilkan berdasarkan kategori dan moda aktif.
Moda Darat menggunakan referensi jaringan jalan nasional
Kementerian PU, 2025 Semester 2.
Moda lainnya menggunakan referensi fasilitas transportasi.
Jarak akses merupakan jarak geografis, bukan jarak tempuh kendaraan.
Toleransi simplifikasi geometri jalan sekitar 15 meter.

    </p>

    ${htmlTable(gapPrint)}

    <p class="note">${escapeHtml(s.disclaimer)}</p>

</section>

`:''}

<section class="new-page">

    <h2>Daftar fasilitas sesuai filter</h2>

    ${htmlTable(facilityPrint)}

</section>

</body>
</html>

        `);

        win.document.close();

        win.document.getElementById('print-report')

            .addEventListener('click',()=>win.print());

    }

    // ========================================
    // PUBLIC API
    // ========================================

    async function run(format,snapshot,printWindow){

        const s=snapshot;

        switch(format){

            case 'xlsx': {

                const sheets=[

                    {
                        name:'Hubungan',
                        rows:relationRows(s)
                    },

                    {
                        name:'Komoditas',
                        rows:commodityRows(s)
                    },

                    {

                        name:'Ringkasan',

                        rows:summaryRows(s)

                    },

                    {

                        name:'Fasilitas',

                        rows:facilityRows(s)

                    },

                    {

                        name:'Rekomendasi',

                        rows:recommendationRows(s)

                    }

                ];
                sheets.sort((a,b)=>{

                    const order=[
                        'Ringkasan',
                        'Hubungan',
                        'Komoditas',
                        'Fasilitas',
                        'Rekomendasi'
                    ];

                    return order.indexOf(a.name)
                        - order.indexOf(b.name);

                });

                if(s.gapEnabled){

                    sheets.push({

                        name:'Kesenjangan',

                        rows:gapRows(s)

                    });

                }

                saveBlob(

                    xlsx(sheets),

                    namaFile('Analisis','xlsx')

                );

                break;

            }

            case 'csv-relations':

                saveBlob(

                    new Blob(

                        [csv(relationRows(s))],

                        {type:'text/csv;charset=utf-8'}

                    ),

                    namaFile('Hubungan','csv')

                );

                break;

            case 'csv-facilities':

                saveBlob(

                    new Blob(

                        [csv(facilityRows(s))],

                        {type:'text/csv;charset=utf-8'}

                    ),

                    namaFile('Fasilitas','csv')

                );

                break;

            case 'csv-gap':

                if(!s.gapEnabled){

                    throw new Error(

                        'Aktifkan analisis kesenjangan terlebih dahulu.'

                    );

                }

                saveBlob(

                    new Blob(

                        [csv(gapRows(s))],

                        {type:'text/csv;charset=utf-8'}

                    ),

                    namaFile('Kesenjangan','csv')

                );

                break;

            case 'png':

                saveBlob(

                    await canvasBlob(await mapCanvas(s)),

                    namaFile('Peta','png')

                );

                break;

            case 'pdf':

                if(!printWindow){

                    throw new Error('Jendela cetak tidak tersedia.');

                }

                await printReport(s,printWindow);

                break;

            default:

                throw new Error('Format ekspor tidak dikenal.');

        }

    }

    global.IASGeospatialExport=Object.freeze({

        run,

        csv,

        xlsx,

        crc32,

        colName,

        sheetXml,

        facilityRows,

        gapRows,

        relationRows,

        commodityRows,

        summaryRows,
        recommendationRows,

        visualExportMetadata,

        visualExportLegend,

        visualExportRecommendation
});

})(typeof window!=='undefined'?window:globalThis);