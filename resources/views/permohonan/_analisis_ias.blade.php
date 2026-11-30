@php
    $iasReferensi = collect(
        json_decode(
            @file_get_contents(
                resource_path('data/ias-land-classification.json')
            ) ?: '[]',
            true
        ) ?: []
    )->keyBy('id');

    $iasWilayah = collect([
        $rute->kabKotaAsal,
        $tujuan
    ])->filter();

    $iasStasiun = \Illuminate\Support\Facades\DB::table('fasilitas_transportasi as f')
        ->join('moda as m', 'm.id_moda', '=', 'f.id_moda')
        ->where('m.nama_moda', 'like', '%kereta%')
        ->where('f.aktif', 1)
        ->whereIn('f.id_kab_kota', $iasWilayah->pluck('id_kab_kota'))
        ->select('f.id_kab_kota', 'f.nama')
        ->distinct()
        ->get()
        ->groupBy('id_kab_kota');

    $iasKab = $iasWilayah->map(function ($k) use (
        $iasReferensi, $iasStasiun
    ) {
        return [
            'id' => $k->id_kab_kota,
            'nama' => $k->nama_kab_kota,
            'latitude' => is_numeric($k->latitude)
                ? (float) $k->latitude : null,
            'longitude' => is_numeric($k->longitude)
                ? (float) $k->longitude : null,
            'land_part_id' => data_get(
                $iasReferensi->get($k->id_kab_kota),
                'land_part_id'
            ),
            'stasiun' => $iasStasiun
                ->get($k->id_kab_kota, collect())
                ->pluck('nama')->values()->all(),
        ];
    })->values();

    $iasKomoditas = $daftarKomoditas->map(function ($k) {
        return [
            'nama' => $k->nama_komoditas,
            'jumlah' => $k->jumlah,
            'satuan_data' => $k->satuan_data ?? '',
            'sektor' => (array) \App\Support\Sektor::dariKomoditas(
                $k->nama_komoditas
            ),
        ];
    })->values();

    $iasModa = strtolower(trim(
        $namaModaReview
        ?? ($relasiModa->moda->nama_moda ?? null)
        ?? ($rute->moda->nama_moda ?? '')
    ));

    // IAS_INTRAM_V5

    $iasIsIntram = ($iasContext ?? '') === 'intram';

    $iasModaDiajukan = [];

    if ($iasIsIntram) {
        $iasModa = strtolower(trim($iasChrModa ?? ''));

        $iasModaDiajukan = collect(
            ($iasModaPerTujuan ?? collect())
                ->get($tujuan->id_kab_kota, [])
        )
            ->map(fn ($nama) => strtolower(trim($nama)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    $iasPanelId = 'ias-review-' . $tujuan->id_kab_kota;
@endphp

<div class="ias-rv-panel" id="{{ $iasPanelId }}">
    <div class="ias-rv-title">
        {{ $iasIsIntram
    ? 'Analisis Integrasi Antarmoda IAS'
    : 'Analisis Kesesuaian Moda IAS' }}
    </div>

    <div class="ias-rv-status"></div>
    <div class="ias-rv-grid"></div>

    <details class="ias-rv-details">
        <summary>Dasar pertimbangan rekomendasi</summary>
        <ul></ul>
    </details>

    <small class="ias-rv-note">
        Analisis indikatif, bukan keputusan persetujuan.
        Kelayakan jaringan, layanan dan kapasitas
        tetap harus diverifikasi oleh petugas.
    </small>
</div>

<script>
(() => {
    const panel = document.getElementById(
        @json($iasPanelId)
    );

    const kab = @json($iasKab);
    const komoditas = @json($iasKomoditas);
    const modaReview = @json($iasModa);

    const isIntram = @json($iasIsIntram);
    const diajukan = @json($iasModaDiajukan);

    const asal = () => ({
        value: @json($rute->id_kab_kota_asal)
    });

    const cariSektor = nama => {
        const item = komoditas.find(k =>
            String(k.nama).trim().toLowerCase() ===
            String(nama).trim().toLowerCase()
        );
        return item?.sektor || [];
    };

    function saranModa(d, id) {
        const asalData = kab.find(k => Number(k.id) === Number(asal()?.value));
        const tujuanData = kab.find(k => Number(k.id) === Number(id));
        const norm = x => String(x || '').trim().toLowerCase();
        // Kelompok kepulauan, bukan bukti koneksi jalan atau layanan aktif.
        const a = asalData?.land_part_id;
const b = tujuanData?.land_part_id;

const sama = !!(a && b && a === b);
const beda = !!(a && b && a !== b);

function jarakGeografis(p1, p2) {
    const raw = [
        p1?.latitude, p1?.longitude,
        p2?.latitude, p2?.longitude
    ];

    if (raw.some(v => v === null || v === undefined || String(v).trim() === '')) {
        return null;
    }

    const [lat1, lon1, lat2, lon2] = raw.map(Number);

    if (![lat1, lon1, lat2, lon2].every(Number.isFinite)) {
        return null;
    }

    if (Math.abs(lat1) > 90 || Math.abs(lat2) > 90 ||
        Math.abs(lon1) > 180 || Math.abs(lon2) > 180) {
        return null;
    }

    const rad = x => x * Math.PI / 180;
    const dLat = rad(lat2 - lat1);
    const dLon = rad(lon2 - lon1);

    const h =
        Math.sin(dLat / 2) ** 2 +
        Math.cos(rad(lat1)) *
        Math.cos(rad(lat2)) *
        Math.sin(dLon / 2) ** 2;

    return 6371 * 2 * Math.asin(
        Math.sqrt(Math.max(0, Math.min(1, h)))
    );
}

const jarak = jarakGeografis(asalData, tujuanData);

const jauh = jarak !== null && jarak >= 1000;
const sangatJauh = jarak !== null && jarak >= 2000;
        const darat = new Set(), laut = new Set(), udara = new Set(), catatan = new Set();
        let barang = false, orang = false, besar = false;
        for (const k of d.komoditas) {
            const n = norm(k.nama), u = norm(k.satuan_data);
            const q = Number(String(k.jumlah || '').replace(',', '.'));
            if (!n) continue;

            const jumlahValid =
                String(k.jumlah ?? '').trim() !== '' &&
                Number.isFinite(q) &&
                q > 0;

            const dataKuantitasLengkap =
                jumlahValid && Boolean(u);

            if (!dataKuantitasLengkap) {
                catatan.add(
                    k.nama + ': jumlah atau satuan belum tersedia. ' +
                    'Rekomendasi menggunakan karakteristik komoditas ' +
                    'dan kondisi geografis. Kapasitas muatan belum dapat dinilai.'
                );
            }
            const sektor = (cariSektor(n) || []).map(norm);
            if (/wisatawan|penumpang/.test(n) || /wisatawan|penumpang/.test(u)) {
                orang = true;
                darat.add('angkutan penumpang'); laut.add('kapal penumpang'); udara.add('penerbangan penumpang');
                catatan.add('Jumlah perjalanan bukan jumlah penumpang dalam satu keberangkatan.');
                continue;
            }
            if (sektor.includes('pariwisata')) {
                catatan.add(k.nama + ': konfirmasi apakah indikator perjalanan orang atau barang.');
                continue;
            }
            if (/\b(gas alam|lng|lpg|bahan berbahaya)\b/.test(n)) {
                catatan.add(k.nama + ': kajian angkutan khusus dan izin diperlukan.'); continue;
            }
            barang = true;
            const kg = dataKuantitasLengkap
                ? /^(ton|tonase)$/.test(u)
                    ? q * 1000
                    : /^(kg|kilogram)$/.test(u)
                        ? q
                        : /^(kwintal|kuintal)$/.test(u)
                            ? q * 100
                            : null
                : null;
            if (kg !== null && kg >= 10000) besar = true;
            if (u === 'ekor' || /\bhidup\b/.test(n)) {
                darat.add('angkutan hewan sesuai jenis'); laut.add('kapal dengan fasilitas angkutan hewan');
                catatan.add('Hewan hidup: konfirmasi jenis, karantina dan kapasitas.');
            } else if (/\b(udang|ikan|kepiting|daging|susu|buah|sayur)\b/.test(n) || sektor.some(x => /perikanan|hortikultura/.test(x))) {
                darat.add('truk sesuai kebutuhan suhu'); laut.add('kapal dengan penanganan suhu sesuai'); udara.add('kargo mudah rusak jika mendesak');
                catatan.add('Komoditas mudah rusak: konfirmasi bentuk dan kebutuhan rantai dingin.');
            } else {
                darat.add('truk barang'); laut.add('kapal barang');
            }
        }
        const hasil = [];
const utama = [];
const alternatif = [];

if (!barang && !orang) {
    return {
        hasil: [...catatan],
        utama,
        alternatif
    };
}

if (jarak !== null) {
    hasil.push(
        'Jarak geografis: sekitar ' +
        Math.round(jarak).toLocaleString('id-ID') +
        ' km (garis lurus).'
    );
}

if (!sama && !beda) {
    hasil.push(
        'Poligon daratan belum teridentifikasi. ' +
        'Rekomendasi utama belum dapat ditentukan.'
    );

    return {
        hasil: hasil.concat([...catatan]),
        utama,
        alternatif
    };
}

if (sama) {
    utama.push('darat');

    hasil.push(
        'Satu poligon daratan. Darat menjadi prioritas ' +
        'apabila jaringan jalan memadai.'
    );
}

if (beda) {
    utama.push('darat');

    hasil.push(
        'Lintas poligon daratan. Darat berperan sebagai ' +
        'penghubung menuju simpul transportasi.'
    );
}

// Rekomendasi angkutan barang

if (barang) {
    if (beda) {
        utama.push('laut');

        hasil.push(
            'Barang: kandidat Darat - Laut - Darat.'
        );
    } else {
        alternatif.push('laut');

        hasil.push(
            'Barang: prioritaskan angkutan darat sesuai karakteristik muatan.'
        );
    }

    if (besar) {
        catatan.add(
            'Volume besar memerlukan kajian kapasitas dan frekuensi ' +
            'angkutan apabila benar-benar didistribusikan.'
        );
    }

    if (udara.size) {
        catatan.add(
            'Kargo udara hanya dipertimbangkan untuk kebutuhan ' +
            'mendesak dan muatan yang memenuhi persyaratan.'
        );
    }
}

// Rekomendasi angkutan penumpang

if (orang) {
    if (beda && jauh) {
        utama.push('udara');

        hasil.push(
            'Penumpang: Udara menjadi kandidat prioritas ' +
            'untuk perjalanan lintas daratan jarak jauh.'
        );

        hasil.push(
            'Pola penumpang: Darat - Udara - Darat.'
        );

        if (!barang) {
            alternatif.push('laut');
        }
    } else if (beda) {
        utama.push('laut');

        alternatif.push('udara');

        hasil.push(
            'Penumpang: Laut sebagai kandidat utama; ' +
            'Udara sebagai alternatif.'
        );
    } else if (sangatJauh) {
        utama.push('udara');

        hasil.push(
            'Penumpang: pertimbangkan Udara karena jarak geografis yang jauh.'
        );
    } else {
        alternatif.push('udara');

        hasil.push(
            'Penumpang: prioritaskan Darat jika akses jalan memadai.'
        );
    }
}

if (darat.size) {
    hasil.push(
        'Darat: ' + [...darat].join('; ') + '.'
    );
}

if (laut.size) {
    hasil.push(
        'Laut: ' + [...laut].join('; ') + '.'
    );
}

if (udara.size) {
    alternatif.push('udara');

    hasil.push(
        'Udara: ' + [...udara].join('; ') + '.'
    );
}

if (barang && orang) {
    catatan.add(
        'Rekomendasi barang dan penumpang merupakan kebutuhan ' +
        'layanan terpisah, bukan satu perjalanan angkutan.'
    );
}

const stasiunAsal = asalData?.stasiun || [];
const stasiunTujuan = tujuanData?.stasiun || [];

const adaKAAsal = stasiunAsal.length > 0;
const adaKATujuan = stasiunTujuan.length > 0;

if (sama && adaKAAsal && adaKATujuan) {

    const layananKA = [];

    if (barang && besar && jarak !== null && jarak >= 100) {
        layananKA.push('KA Barang');
    }

    if (orang) {
        layananKA.push('KA Penumpang');
    }

    if (layananKA.length) {
        alternatif.push('kereta api');

        hasil.push(
            'Kereta Api: kandidat ' + layananKA.join(' dan ') +
            ' berdasarkan keberadaan fasilitas di kedua wilayah.'
        );

        hasil.push(
            'Referensi stasiun asal: ' +
            stasiunAsal.slice(0, 3).join(', ') + '.'
        );

        hasil.push(
            'Referensi stasiun tujuan: ' +
            stasiunTujuan.slice(0, 3).join(', ') + '.'
        );

        hasil.push(
            'Pola kandidat: Darat - Kereta Api - Darat.'
        );

        catatan.add(
            'Koneksi rel, jenis layanan stasiun dan kapasitas ' +
            'Kereta Api masih memerlukan verifikasi.'
        );
    }

} else if (beda && (adaKAAsal || adaKATujuan)) {

    hasil.push(
        'Kereta Api dapat dikaji sebagai segmen regional ' +
        'pada wilayah yang memiliki fasilitas stasiun.'
    );

} else if (sama && (adaKAAsal || adaKATujuan)) {

    catatan.add(
        'Referensi stasiun hanya tersedia pada salah satu wilayah. ' +
        'Perlu kajian akses ke stasiun penghubung.'
    );
}

const rekomendasi = [...new Set(utama)];

return {
    hasil: hasil.concat([...catatan]),
    utama: rekomendasi,
    alternatif: [...new Set(alternatif)].filter(
        m => !rekomendasi.includes(m)
    )
};
    }

    const saran = saranModa(
        {komoditas},
        @json($tujuan->id_kab_kota)
    );

    const utama = saran.utama || [];
    const alternatif = saran.alternatif || [];

    const status = panel.querySelector('.ias-rv-status');

    if (isIntram) {
        const sesuai = diajukan.filter(
            m => utama.includes(m)
        );

        const justifikasi = diajukan.filter(
            m => alternatif.includes(m)
        );

        const evaluasi = diajukan.filter(
            m => !utama.includes(m) &&
                 !alternatif.includes(m)
        );

        const belumDiajukan = utama.filter(
            m => !diajukan.includes(m)
        );

        if (!diajukan.length) {
            status.textContent =
                'Relasi moda per tujuan belum tersedia';
            status.dataset.level = 'neutral';

        } else if (!utama.length) {
            status.textContent =
                'Belum dapat dianalisis';
            status.dataset.level = 'neutral';

        } else if (evaluasi.length) {
            status.textContent =
                'Terdapat moda yang memerlukan evaluasi teknis';
            status.dataset.level = 'danger';

        } else if (justifikasi.length) {
            status.textContent =
                'Sebagian moda memerlukan justifikasi teknis';
            status.dataset.level = 'warning';

        } else if (belumDiajukan.length) {
            status.textContent =
                'Moda sesuai, tetapi terdapat rekomendasi tambahan';
            status.dataset.level = 'warning';

        } else {
            status.textContent =
                'Seluruh moda yang diajukan sesuai rekomendasi IAS';
            status.dataset.level = 'success';
        }

    } else if (!utama.length) {
        status.textContent = 'Belum dapat dianalisis';
        status.dataset.level = 'neutral';
    } else if (utama.includes(modaReview)) {
        status.textContent = 'Sesuai rekomendasi IAS';
        status.dataset.level = 'success';
    } else if (alternatif.includes(modaReview)) {
        status.textContent = 'Memerlukan justifikasi teknis';
        status.dataset.level = 'warning';
    } else {
        status.textContent = 'Perlu evaluasi teknis';
        status.dataset.level = 'danger';
    }

    const icons = {
        darat: '<rect x="2" y="5" width="13" height="12" rx="2"/><path d="M15 9h4l3 4v4h-7"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
        laut: '<path d="M12 3v4M8 7h8v6M5 13l7-3 7 3-3 6H8zM2 21h20"/>',
        udara: '<path d="M12 2v20M3 14l9-7 9 7v3l-9-4-9 4zM8 20l4-3 4 3"/>',
        'kereta api': '<rect x="4" y="3" width="16" height="15" rx="4"/><path d="M4 11h16M12 3v8M8 18l-3 3M16 18l3 3"/>'
    };

    const grid = panel.querySelector('.ias-rv-grid');

    ['Darat', 'Laut', 'Udara', 'Kereta Api'].forEach(nama => {

        const key = nama.toLowerCase();
        const item = document.createElement('div');

        item.className = 'ias-rv-card';

        if (utama.includes(key)) {
            item.classList.add('ias-rv-primary');
        }

        if (
            (!isIntram && key === modaReview) ||
            (isIntram && diajukan.includes(key))
        ) {
            item.classList.add('ias-rv-current');

            if (!utama.length) {
                item.classList.add('ias-rv-current-neutral');
            } else if (utama.includes(key)) {
                item.classList.add('ias-rv-current-success');
            } else if (alternatif.includes(key)) {
                item.classList.add('ias-rv-current-warning');
            } else {
                item.classList.add('ias-rv-current-danger');
            }
        }

        const icon = document.createElement('div');
        icon.className = 'ias-rv-icon';

        icon.innerHTML =
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' +
            icons[key] + '</svg>';

        const body = document.createElement('div');

        const title = document.createElement('strong');
        title.textContent = nama;

        const label = document.createElement('small');

        label.textContent = !utama.length
            ? 'Belum dianalisis'
            : utama.includes(key)
                ? 'Direkomendasikan'
                : alternatif.includes(key)
                    ? 'Alternatif'
                    : 'Belum direkomendasikan';

        body.append(title, label);

        if (isIntram) {

            const submitted = document.createElement('b');

            if (!diajukan.length) {

                submitted.textContent =
                    'Data pengajuan belum tersedia';
                submitted.className = 'ias-rv-muted';

            } else if (diajukan.includes(key)) {

                submitted.textContent = 'Diajukan Pemda';

            } else if (utama.includes(key)) {

                submitted.textContent =
                    'Direkomendasikan, belum diajukan';

                submitted.className = 'ias-rv-missing';

            } else {

                submitted.textContent = 'Tidak diajukan';
                submitted.className = 'ias-rv-muted';
            }

            body.appendChild(submitted);

            if (key === modaReview) {

                const chr = document.createElement('b');

                chr.className = 'ias-rv-chr';
                chr.textContent = 'CHR yang diperiksa';

                item.classList.add('ias-rv-chr-current');

                body.appendChild(chr);
            }

        } else if (key === modaReview) {

            const current = document.createElement('b');

            current.textContent = 'Moda yang ditinjau';

            body.appendChild(current);
        }

        item.append(icon, body);
        grid.appendChild(item);
    });

    if (isIntram) {

        const summary = document.createElement('div');

        summary.className = 'ias-rv-summary';

        const valid = utama.length > 0 && diajukan.length > 0;

        const sesuai = diajukan.filter(
            m => utama.includes(m)
        );

        const justifikasi = diajukan.filter(
            m => alternatif.includes(m)
        );

        const evaluasi = diajukan.filter(
            m => !utama.includes(m) &&
                 !alternatif.includes(m)
        );

        const missing = utama.filter(
            m => !diajukan.includes(m)
        );

        const stats = [
            [
                diajukan.length || '-',
                'Moda diajukan',
                'neutral'
            ],
            [
                valid ? sesuai.length : '-',
                'Sesuai rekomendasi',
                'success'
            ],
            [
                valid ? justifikasi.length : '-',
                'Perlu justifikasi',
                'warning'
            ],
            [
                valid ? evaluasi.length : '-',
                'Perlu evaluasi',
                'danger'
            ],
            [
                valid ? missing.length : '-',
                'Rekomendasi belum diajukan',
                'warning'
            ]
        ];

        stats.forEach(([nilai, label, warna]) => {

            const box = document.createElement('div');
            box.className = 'ias-rv-stat';
            box.dataset.level = warna;

            const angka = document.createElement('strong');
            angka.textContent = nilai;

            const judul = document.createElement('small');
            judul.textContent = label;

            box.append(angka, judul);
            summary.appendChild(box);
        });

        grid.after(summary);

        if (valid && missing.length) {

            const note = document.createElement('div');

            note.className = 'ias-rv-integration-note';

            const namaModa = {
                darat: 'Darat',
                laut: 'Laut',
                udara: 'Udara',
                'kereta api': 'Kereta Api'
            };

            note.textContent =
                'Pertimbangkan kebutuhan moda tambahan: ' +
                missing.map(m => namaModa[m] || m).join(', ') +
                '. Konfirmasi kebutuhan dan kelayakan teknis.';

            summary.after(note);
        }
    }

    const list = panel.querySelector('ul');

    (saran.hasil || []).forEach(teks => {
        const li = document.createElement('li');
        li.textContent = teks;
        list.appendChild(li);
    });
})();
</script>

@once
<style>
.ias-rv-panel {
    margin-top: 14px;
    padding: 16px;
    border: 1px solid #dbe4ee;
    border-left: 3px solid #0891b2;
    border-radius: 10px;
    background: #fff;
}

.ias-rv-title {
    font-size: 14px;
    font-weight: 700;
    color: #0e7490;
}

.ias-rv-status {
    margin: 10px 0;
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
}

.ias-rv-status[data-level="success"] {
    color: #15803d;
}

.ias-rv-status[data-level="warning"] {
    color: #b45309;
}

.ias-rv-grid {
    display: grid;
    grid-template-columns: repeat(
        auto-fit, minmax(145px, 1fr)
    );
    gap: 8px;
}

.ias-rv-card {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    background: #f8fafc;
    font-size: 12px;
}

.ias-rv-card strong,
.ias-rv-card small,
.ias-rv-card b {
    display: block;
}

.ias-rv-card small {
    font-size: 10px;
    color: #64748b;
    margin-top: 3px;
}

.ias-rv-card b {
    font-size: 10px;
    color: #0891b2;
    margin-top: 4px;
}

.ias-rv-primary {
    border-color: #86efac;
    background: #f0fdf4;
}

.ias-rv-primary small {
    color: #15803d;
}

.ias-rv-current {
    outline: 2px solid #0891b2;
    outline-offset: -1px;
}

.ias-rv-icon {
    flex-shrink: 0;
    color: #0891b2;
}

.ias-rv-icon svg {
    width: 24px;
    height: 24px;
}

.ias-rv-details {
    margin-top: 12px;
    font-size: 12px;
    line-height: 1.7;
}

.ias-rv-details summary {
    cursor: pointer;
    font-weight: 600;
    color: #0e7490;
}

.ias-rv-note {
    display: block;
    margin-top: 10px;
    font-size: 11px;
    line-height: 1.5;
    color: #64748b;
}

/* IAS_REVIEW_CONTEXT_COLOR_V1 */

.ias-rv-status[data-level="danger"] {
    color: #b91c1c;
}

/* Rekomendasi utama tetap hijau */

.ias-rv-primary {
    border-color: #86efac;
    background: #f0fdf4;
}

.ias-rv-primary .ias-rv-icon {
    color: #16a34a;
}

/* Moda yang sedang ditinjau */

.ias-rv-current {
    outline: none;
    border-width: 2px;
}

/* Sesuai rekomendasi */

.ias-rv-current-success {
    border-color: #22c55e;
    background: #f0fdf4;
}

.ias-rv-current-success .ias-rv-icon,
.ias-rv-current-success small,
.ias-rv-current-success b {
    color: #15803d;
}

/* Alternatif: memerlukan justifikasi */

.ias-rv-current-warning {
    border-color: #f59e0b;
    background: #fffbeb;
}

.ias-rv-current-warning .ias-rv-icon,
.ias-rv-current-warning small,
.ias-rv-current-warning b {
    color: #b45309;
}

/* Belum direkomendasikan */

.ias-rv-current-danger {
    border-color: #f87171;
    background: #fef2f2;
}

.ias-rv-current-danger .ias-rv-icon,
.ias-rv-current-danger small,
.ias-rv-current-danger b {
    color: #b91c1c;
}

/* Data belum cukup untuk analisis */

.ias-rv-current-neutral {
    border-color: #94a3b8;
    background: #f8fafc;
}

.ias-rv-current-neutral .ias-rv-icon,
.ias-rv-current-neutral small,
.ias-rv-current-neutral b {
    color: #64748b;
}


/* IAS INTRAM */

.ias-rv-summary {
    display: grid;
    grid-template-columns: repeat(
        auto-fit, minmax(110px, 1fr)
    );
    gap: 8px;
    margin-top: 12px;
}

.ias-rv-stat {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px;
}

.ias-rv-stat strong {
    display: block;
    color: #334155;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.3;
}

.ias-rv-stat small {
    display: block;
    color: #64748b;
    font-size: 10px;
    line-height: 1.4;
    margin-top: 4px;
}

.ias-rv-stat[data-level="success"] strong {
    color: #15803d;
}

.ias-rv-stat[data-level="warning"] strong {
    color: #b45309;
}

.ias-rv-stat[data-level="danger"] strong {
    color: #b91c1c;
}

.ias-rv-card .ias-rv-muted {
    font-weight: 500;
    color: #94a3b8;
}

.ias-rv-card .ias-rv-missing {
    color: #b45309;
}

.ias-rv-card .ias-rv-chr {
    display: inline-block;
    font-size: 9px;
    color: #0e7490;
    background: #ecfeff;
    border: 1px solid #a5f3fc;
    padding: 2px 6px;
    border-radius: 4px;
    margin-top: 5px;
}

.ias-rv-chr-current {
    box-shadow: 0 2px 6px rgba(15,23,42,.08);
}

.ias-rv-integration-note {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
    font-size: 11px;
    line-height: 1.6;
    border-radius: 7px;
    padding: 10px;
    margin-top: 10px;
}

</style>
@endonce