<style>
    .jdih-main-tabs { display:flex !important; justify-content:flex-start !important; align-items:center; gap:20px; flex-wrap:wrap; border-bottom:1px solid #dbe4e8; margin:0 0 16px; }
    .jdih-main-tabs a { display:inline-flex; padding:10px 4px; color:#64748b; text-decoration:none; font-weight:600; border-bottom:3px solid transparent; }
    .jdih-main-tabs a[aria-current="page"] { color:#0f766e; border-bottom-color:#0d9488; }
    .jdih-main-tabs a:hover { color:#0f766e; }
</style>
<nav class="jdih-main-tabs" aria-label="Tab fasilitas transportasi">
    <a href="{{ route('fasilitas.index') }}" @if(request('tab') !== 'jdih') aria-current="page" @endif>Data Fasilitas</a>
    <a href="{{ route('fasilitas.index', ['tab'=>'jdih']) }}" @if(request('tab') === 'jdih') aria-current="page" @endif>Referensi JDIH</a>
</nav>
