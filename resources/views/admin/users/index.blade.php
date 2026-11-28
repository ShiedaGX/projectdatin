@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('heading', 'Manajemen Pengguna')
@section('search_action', route('admin.user.index'))
@section('search_placeholder', 'Cari pengguna...')

@section('content')

{{-- IAS USER ROLE SUMMARY --}}

@php

    $iasJumlahPerRole = \App\Models\User::query()
        ->select('id_role')
        ->selectRaw('COUNT(*) AS jumlah')
        ->groupBy('id_role')
        ->pluck('jumlah', 'id_role');

    $iasTotalPengguna = (int) $iasJumlahPerRole->sum();

    $iasRoleCards = [
        [
            'label' => 'Total Pengguna',
            'role' => null,
            'desc' => 'Seluruh akun terdaftar',
            'icon' => 'users',
            'color' => 'teal',
        ],
        [
            'label' => 'Super Admin',
            'role' => 'Super Admin',
            'desc' => 'Pengelola sistem',
            'icon' => 'shield',
            'color' => 'slate',
        ],
        [
            'label' => 'Pemda',
            'role' => 'Pemda',
            'desc' => 'Pemerintah daerah',
            'icon' => 'government',
            'color' => 'blue',
        ],
        [
            'label' => 'Moda',
            'role' => 'Moda',
            'desc' => 'Peninjau transportasi',
            'icon' => 'truck',
            'color' => 'amber',
        ],
        [
            'label' => 'INTRAM',
            'role' => 'Intram',
            'desc' => 'Peninjau dan persetujuan',
            'icon' => 'building',
            'color' => 'purple',
        ],
    ];

@endphp

<style>
    /* IAS USER ROLE SUMMARY */

    .ias-user-summary {
        margin-bottom: 20px;
    }

    .ias-user-summary-heading {
        margin-bottom: 15px;
    }

    .ias-user-summary-heading h2 {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.4;
        color: #18324f;
    }

    .ias-user-summary-heading p {
        margin: 0;
        font-size: 12px;
        color: #64748b;
        line-height: 1.6;
    }

    .ias-user-summary-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        align-items: stretch;
    }

    .ias-user-stat {
        position: relative;
        display: flex;
        flex-direction: column;

        min-width: 0;
        padding: 16px;

        background: #fff;
        border: 1px solid #dce5ee;
        border-radius: 11px;

        color: #18324f;
        text-decoration: none !important;
        box-sizing: border-box;

        transition:
            border-color .15s ease,
            background .15s ease;
    }

    a.ias-user-stat:hover {
        background: #f8fcfb;
        border-color: #8bc6c0;
    }

    a.ias-user-stat:focus-visible {
        outline: 2px solid #087f83;
        outline-offset: 2px;
    }

    .ias-user-stat.is-active {
        border-color: #0d9488;
        background: #f3faf9;
    }

    .ias-user-stat.is-active::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 15px;
        right: 15px;
        height: 3px;
        background: #087f83;
        border-radius: 3px 3px 0 0;
    }

    .ias-user-stat-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 7px;
        margin-bottom: 13px;
    }

    .ias-user-stat-label {
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
        color: #64748b;
    }

    .ias-user-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 34px;
        height: 34px;
        flex: 0 0 34px;

        border-radius: 8px;
        background: #e7f5f3;
        color: #087f83;
    }

    .ias-user-stat-icon.is-slate {
        background: #edf2f7;
        color: #475569;
    }

    .ias-user-stat-icon.is-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .ias-user-stat-icon.is-amber {
        background: #fff7ed;
        color: #b45309;
    }

    .ias-user-stat-icon.is-purple {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .ias-user-stat-value {
        display: block;
        margin-bottom: 8px;

        font-size: 30px;
        font-weight: 700;
        line-height: 1.2;

        color: #18324f;
        font-variant-numeric: tabular-nums;
    }

    .ias-user-stat-desc {
        margin-top: auto;
        font-size: 11px;
        line-height: 1.6;
        color: #64748b;
    }

    @media (max-width: 1200px) {
        .ias-user-stat {
            padding: 13px;
        }

        .ias-user-stat-value {
            font-size: 27px;
        }
    }

    @media (max-width: 1050px) {
        .ias-user-summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .ias-user-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .ias-user-stat:first-child {
            grid-column: 1 / -1;
        }

        .ias-user-stat-value {
            font-size: 25px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ias-user-stat {
            transition: none;
        }
    }
</style>

<section class="ias-user-summary">

    <div class="ias-user-summary-heading">
        <h2>Ringkasan Pengguna</h2>

        <p>
            Jumlah akun terdaftar berdasarkan peran pengguna
            dalam sistem IAS.
        </p>
    </div>

    <div class="ias-user-summary-grid">

        @foreach ($iasRoleCards as $card)

            @php

                $roleCard = $card['role'] === null
                    ? null
                    : $roles->first(fn ($role) =>
                        strcasecmp(
                            trim($role->nama_role),
                            $card['role']
                        ) === 0
                    );

                $jumlahCard = $card['role'] === null
                    ? $iasTotalPengguna
                    : (int) $iasJumlahPerRole->get(
                        $roleCard?->id_role,
                        0
                    );

                $bisaKlikCard =
                    $card['role'] === null || $roleCard !== null;

                $aktifCard = $card['role'] === null
                    ? empty($filter['role'])
                    : (
                        $roleCard
                        && (int) $filter['role']
                            === (int) $roleCard->id_role
                    );

                $urlCard = route(
                    'admin.user.index',
                    $roleCard
                        ? ['role' => $roleCard->id_role]
                        : []
                );

            @endphp

            @if ($bisaKlikCard)
                <a href="{{ $urlCard }}"
                   class="ias-user-stat {{ $aktifCard ? 'is-active' : '' }}"
                   title="Tampilkan {{ $card['label'] }}"
                   @if ($aktifCard && empty($filter['q']))
                       aria-current="page"
                   @endif>
            @else
                <div class="ias-user-stat">
            @endif

                <div class="ias-user-stat-head">

                    <span class="ias-user-stat-label">
                        {{ $card['label'] }}
                    </span>

                    <span class="ias-user-stat-icon is-{{ $card['color'] }}">

                        <svg viewBox="0 0 24 24"
                             width="19"
                             height="19"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            @switch($card['icon'])

                                @case('users')
                                    <circle cx="9" cy="7" r="3"/>
                                    <path d="M3 21v-3a6 6 0 0112 0v3"/>
                                    <path d="M16 4a3 3 0 010 6M21 21v-3a6 6 0 00-4-5.6"/>
                                    @break

                                @case('shield')
                                    <path d="M12 3l8 4v5c0 5-4 8-8 10-4-2-8-5-8-10V7z"/>
                                    <path d="m8 12 3 3 5-6"/>
                                    @break

                                @case('government')
                                    <path d="m3 8 9-5 9 5M3 10h18M6 10v8M12 10v8M18 10v8M3 21h18M4 18h16"/>
                                    @break

                                @case('truck')
                                    <rect x="3" y="5" width="12" height="12" rx="2"/>
                                    <path d="M15 9h4l3 4v4h-3M15 17h2"/>
                                    <circle cx="7" cy="18" r="2"/>
                                    <circle cx="18" cy="18" r="2"/>
                                    @break

                                @default
                                    <rect x="5" y="3" width="14" height="18" rx="2"/>
                                    <path d="M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1M10 21v-3h4v3"/>

                            @endswitch

                        </svg>

                    </span>

                </div>

                <strong class="ias-user-stat-value">
                    {{ number_format($jumlahCard, 0, ',', '.') }}
                </strong>

                <span class="ias-user-stat-desc">
                    {{ $card['desc'] }}
                </span>

            @if ($bisaKlikCard)
                </a>
            @else
                </div>
            @endif

        @endforeach

    </div>

</section>

{{-- ===== Filter & aksi ===== --}}
<form class="box filter-bar" method="GET" action="{{ route('admin.user.index') }}">
    @if ($filter['q'] !== '')
        <input type="hidden" name="q" value="{{ $filter['q'] }}">
    @endif

    <label class="filter">
        <span>Peran:</span>
        <select name="role" data-autosubmit aria-label="Filter peran pengguna">
            <option value="">Semua Peran</option>
            @foreach ($roles as $r)
                <option value="{{ $r->id_role }}" @selected($filter['role'] === (int) $r->id_role)>{{ $r->nama_role }}</option>
            @endforeach
        </select>
    </label>

    <noscript><button type="submit" class="btn btn-outline">Terapkan</button></noscript>

    <span class="count">Menampilkan {{ $users->count() }} dari {{ number_format($users->total(), 0, ',', '.') }} entri</span>
    @if ($adaFilter)
        <a class="reset" href="{{ route('admin.user.index') }}">Atur Ulang</a>
    @endif

    <a class="btn btn-new" href="{{ route('admin.user.create') }}">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
        Tambah Pengguna
    </a>
    <a class="btn btn-export" href="{{ route('admin.user.export', array_filter(['q' => $filter['q'], 'role' => $filter['role']])) }}">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/><path d="M14 3v5h5M9 13h6M9 17h6M9 9h2"/></svg>
        Ekspor Excel
    </a>
</form>

{{-- ===== Tabel ===== --}}
<section class="box box-table">
    <div class="table-box">
        <table class="table table-data table-users">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>Peran</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td data-label="No">{{ $users->firstItem() + $loop->index }}</td>
                        <td data-label="Username">
                            <strong>{{ $u->username }}</strong>
                            @if ($u->diverifikasi_at === null)
                                <span class="badge status-belum badge-mini">Belum aktif</span>
                            @endif
                        </td>
                        <td data-label="Role" class="soft">{{ $u->role->nama_role ?? '-' }}</td>
                        <td data-label="Email"><strong>{{ $u->email }}</strong></td>
                        <td class="td-aksi">
                            <div class="acts">
                                <a class="act act-edit" href="{{ route('admin.user.edit', $u->id_user) }}" title="Edit" aria-label="Edit {{ $u->username }}">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9a2.8 2.8 0 00-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/></svg>
                                </a>
                                @if ($u->id_user !== $sayaId)
                                    <form method="POST" action="{{ route('admin.user.destroy', $u->id_user) }}" data-confirm="Hapus akun {{ $u->username }}? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="act act-del" title="Hapus" aria-label="Hapus {{ $u->username }}">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>
                                        </button>
                                    </form>
                                @endif
                                <a class="act act-view" href="{{ route('admin.user.show', $u->id_user) }}" title="Lihat detail" aria-label="Lihat detail {{ $u->username }}">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Tidak ada user yang cocok.@if ($adaFilter) <a class="link-teal" href="{{ route('admin.user.index') }}">Reset filter</a>@endif</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-foot">
        <p class="muted">
            @if ($users->total() > 0)
                Menampilkan {{ $users->firstItem() }}-{{ $users->lastItem() }} dari {{ number_format($users->total(), 0, ',', '.') }} data user
            @else
                Tidak ada data user
            @endif
        </p>

        @if ($users->lastPage() > 1)
            <nav class="pager-num" aria-label="Halaman">
                @if ($users->onFirstPage())
                    <span class="pg pg-nav is-disabled" aria-hidden="true">&lsaquo;</span>
                @else
                    <a class="pg pg-nav" href="{{ $users->previousPageUrl() }}" aria-label="Halaman sebelumnya">&lsaquo;</a>
                @endif

                @foreach ($halaman as $h)
                    @if ($h === '...')
                        <span class="gap">&hellip;</span>
                    @elseif ($h === $users->currentPage())
                        <span class="pg active" aria-current="page">{{ $h }}</span>
                    @else
                        <a class="pg" href="{{ $users->url($h) }}" aria-label="Halaman {{ $h }}">{{ $h }}</a>
                    @endif
                @endforeach

                @if ($users->hasMorePages())
                    <a class="pg pg-nav" href="{{ $users->nextPageUrl() }}" aria-label="Halaman berikutnya">&rsaquo;</a>
                @else
                    <span class="pg pg-nav is-disabled" aria-hidden="true">&rsaquo;</span>
                @endif
            </nav>
        @endif
    </div>
</section>

{{-- ===== Role & hak akses ===== --}}
<section class="role-section">
    <div class="role-head">
        <h2>Role &amp; hak akses</h2>
        <p class="muted">Tetapkan role dan cakupan melalui panel kelola akun</p>
    </div>

    <div class="role-grid">
        @foreach ($kartu as $r)
            <article class="role-card">
                <header>
                    <i class="tile tile-teal">
                        @if ($r->nama_role === 'Pemda')
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18"/></svg>
                        @elseif ($r->nama_role === 'Moda')
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="14" rx="3"/><path d="M5 11h14M9 21l2-4M15 21l-2-4"/><circle cx="9" cy="14" r=".6"/><circle cx="15" cy="14" r=".6"/></svg>
                        @else
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg>
                        @endif
                    </i>
                    <h3>User {{ $r->nama_role === 'Intram' ? 'INTRAM' : $r->nama_role }}</h3>
                </header>
                <p class="muted">Cakupan: {{ $cakupan[$r->nama_role] ?? '-' }}</p>
                <ul class="checks">
                    @forelse ($r->hakAkses as $h)
                        <li>{{ $h->nama }}</li>
                    @empty
                        <li class="kosong">Belum ada hak akses</li>
                    @endforelse
                </ul>
                <a class="link-teal role-atur" href="{{ route('admin.role.hak-akses.edit', $r->id_role) }}">Atur hak akses &rarr;</a>
            </article>
        @endforeach
    </div>
</section>
@endsection
