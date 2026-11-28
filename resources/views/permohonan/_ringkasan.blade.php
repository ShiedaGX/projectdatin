@php
    $ringkasanModa = isset($relasiModa);

    $namaModaRingkasan = $rute->moda->nama_moda ?? '-';

    if ($ringkasanModa) {
        $namaModaRingkasan = $relasiModa->moda->nama_moda
            ?? $namaModaRingkasan;
    }
@endphp

<section class="rv-panel">

    <h3>

        <svg viewBox="0 0 24 24"
             width="20"
             height="20"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">

            <path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/>
            <path d="M14 3v5h5M9 13h6M9 17h6"/>

        </svg>

        Ringkasan Pengajuan

    </h3>

    <dl>

        <dt>Pemohon / Instansi</dt>

        <dd>
            {{ $pengaju?->instansi ?: 'Pemerintah Daerah ' . $rute->kabKotaAsal->nama_lengkap }}
        </dd>

        <dt>Wilayah</dt>

        <dd>

            {{ $rute->kabKotaAsal->nama_lengkap }},

            Provinsi
            {{ $rute->kabKotaAsal->provinsi->nama_provinsi ?? '-' }}

        </dd>

        <dt>Tanggal pengajuan</dt>

        <dd>{{ $rute->tanggal_lengkap }}</dd>

        <dt>Nomor laporan</dt>

        <dd>{{ $rute->nomor_laporan }}</dd>

        @if ($ringkasanModa)

            <dt>Jenis pengajuan</dt>

            <dd>

                @if ($rute->is_multimoda)

                    <span class="rv-summary-multimoda">

                        <svg viewBox="0 0 24 24"
                             width="14"
                             height="14"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <rect x="8" y="3" width="8" height="5" rx="1"/>
                            <rect x="2" y="16" width="8" height="5" rx="1"/>
                            <rect x="14" y="16" width="8" height="5" rx="1"/>
                            <path d="M12 8v4M6 16v-4h12v4"/>

                        </svg>

                        Multimoda

                    </span>

                @else

                    Satu Moda

                @endif

            </dd>

            <dt>Moda yang ditinjau</dt>

            <dd>{{ $namaModaRingkasan }}</dd>

            <dt>Status moda</dt>

            <dd>

                <span class="pm-status {{ $rute->kelas_status_moda }}">

                    {{ $rute->label_status_moda }}

                </span>

            </dd>

            <dt>Jumlah tujuan moda</dt>

            <dd>

                {{ $rute->tujuan->count() }} Kabupaten/Kota

            </dd>

        @else

            <dt>Moda transportasi</dt>

            <dd>{{ $namaModaRingkasan }}</dd>

        @endif

    </dl>

    @if ($ringkasanModa)

        <div class="rv-summary-destinations">

            <h4>

                <svg viewBox="0 0 24 24"
                     width="16"
                     height="16"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1116 0z"/>
                    <circle cx="12" cy="10" r="2.5"/>

                </svg>

                Tujuan Moda {{ $namaModaRingkasan }}

            </h4>

            <ul>

                @forelse ($rute->tujuan as $tujuan)

                    <li>

                        <span class="rv-summary-dot"></span>

                        <span>
                            {{ $tujuan->nama_lengkap }}
                        </span>

                    </li>

                @empty

                    <li class="rv-summary-empty">

                        Belum terdapat tujuan untuk moda ini.

                    </li>

                @endforelse

            </ul>

        </div>

    @endif

    @if ($pengaju)

        <div class="rv-user">

            <i>

                <svg viewBox="0 0 24 24"
                     width="20"
                     height="20"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>

                </svg>

            </i>

            <div>

                <strong>{{ $pengaju->full_name }}</strong>

                <small>

                    {{ mb_strtolower($pengaju->role->nama_role ?? 'pemda') }}

                </small>

            </div>

            <a href="mailto:{{ $pengaju->email }}"
               title="Kirim email"
               aria-label="Kirim email ke {{ $pengaju->full_name }}">

                <svg viewBox="0 0 24 24"
                     width="20"
                     height="20"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="M3 7l9 6 9-6"/>

                </svg>

            </a>

        </div>

    @endif

</section>

<section class="rv-panel">

    <h3>

        <svg viewBox="0 0 24 24"
             width="20"
             height="20"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">

            <path d="M3 12a9 9 0 109-9 9 9 0 00-7 3.4M3 4v4h4M12 7v5l3 2"/>

        </svg>

        @if ($ringkasanModa)

            Riwayat Moda {{ $namaModaRingkasan }}

        @else

            Riwayat Persetujuan

        @endif

    </h3>

    @if ($ringkasanModa)

        <p class="rv-summary-history-info">

            Riwayat berikut menampilkan proses peninjauan
            khusus untuk Moda {{ $namaModaRingkasan }}.

        </p>

    @endif

    <ol class="rv-timeline">

        <li class="done">

            <strong>Laporan diajukan</strong>

            <span>

                Oleh {{ $pengaju->full_name ?? '-' }}

                @if ($pengaju && $pengaju->instansi)

                    , {{ $pengaju->instansi }}

                @endif

            </span>

            <small>

                {{ \App\Support\Tanggal::pendek($rute->waktu_pengajuan) }}

                &bull;

                {{ $rute->jam_pengajuan }}

            </small>

        </li>

        @foreach ($riwayat as $v)

            <li class="done s-{{ \App\Support\StatusPengajuan::grup($v->status_verifikasi) }}">

                <strong>

                    @if ($ringkasanModa && $v->tahap_verifikasi === 'Moda')

                        {{ $namaModaRingkasan }}:
                        {{ $v->status_verifikasi }}

                    @else

                        {{ $v->tahap_verifikasi }}:
                        {{ $v->status_verifikasi }}

                    @endif

                </strong>

                <span>

                    Oleh {{ $v->verifikator->full_name ?? '-' }}

                </span>

                @if ($v->catatan_verifikasi)

                    <p class="rv-note">

                        {{ $v->catatan_verifikasi }}

                    </p>

                @endif

                <small>

                    {{ \App\Support\Tanggal::pendek($v->tanggal_verifikasi) }}

                    &bull;

                    {{ \App\Support\Tanggal::jam($v->tanggal_verifikasi) }}

                </small>

            </li>

        @endforeach

        @if ($rute->sedang_menunggu)

            <li class="now">

                <strong>

                    Peninjauan laporan

                    <em class="now-badge">Saat ini</em>

                </strong>

                <span>Sedang ditinjau</span>

                <small>

                    Menunggu keputusan Moda
                    {{ $namaModaRingkasan }}

                </small>

            </li>

        @endif

    </ol>

</section>

<style>
    .rv-summary-multimoda {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border-radius: 5px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
    }

    .rv-summary-destinations {
        margin-top: 16px;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .rv-summary-destinations h4 {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0 0 10px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.5;
    }

    .rv-summary-destinations h4 svg {
        flex-shrink: 0;
        color: #64748b;
    }

    .rv-summary-destinations ul {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .rv-summary-destinations li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        color: #475569;
        font-size: 12px;
        line-height: 1.6;
    }

    .rv-summary-dot {
        display: inline-block;
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        margin-top: 7px;
        border-radius: 50%;
        background: #0d9488;
    }

    .rv-summary-destinations .rv-summary-empty {
        color: #94a3b8;
        font-style: italic;
    }

    .rv-summary-history-info {
        margin: 0 0 15px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.7;
    }
</style>
