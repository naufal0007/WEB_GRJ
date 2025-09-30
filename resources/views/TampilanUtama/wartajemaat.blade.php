{{-- resources/views/wartajemaat.blade.php --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Warta Jemaat - GKJ Yeremia Depok</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --maroon:#6e1e16;
      --cream:#f5e9c9;
      --cream-soft:#f7f0dc;
    }
    body{ background: var(--cream-soft); }

    /* Hero */
    .hero{
      background:
        linear-gradient(rgba(110,30,22,.75),rgba(110,30,22,.75)),
        url("{{ asset('images/hero.jpg') }}") center/cover no-repeat;
      color:#fff;
    }

    /* Navbar */
    .menu-strip{ background: var(--maroon); }
    .menu-strip .nav-link{ color:#f8efe7 !important; font-weight:600; padding:.65rem 1rem; }
    .menu-strip .nav-link:hover{ text-decoration:underline; }
    .menu-strip .nav-link.active{ background: rgba(255,255,255,.12); border-radius:.25rem; }

    /* Band judul */
    .page-band{ background: var(--cream); }
    .section-title{ color:#6b3a24; font-family: Georgia, "Times New Roman", serif; }

    /* List kiri */
    .sep{ height:1px; background:#cdb9a3; width:100%; }
    .list-thin .item{
      border-bottom:1px solid #cdb9a3; padding:.55rem .5rem;
      display:flex; align-items:center; justify-content:space-between;
      color:#613c2a; font-weight:600; transition:background .15s ease;
    }
    .list-thin .item:first-child{ border-top:1px solid #cdb9a3; }
    .list-thin a{ text-decoration:none; }
    .list-thin .item:hover{ background:#fff8ea; }
    .list-thin .item.is-active{ background:#fff; box-shadow:0 1px 4px rgba(0,0,0,.05); border-radius:.25rem; }

    /* Panel kanan */
    .panel{ background:#f2e6c7; border:1px solid #eadcb9; }
    .panel .panel-title{ background:#f6e9cc; padding:.6rem .9rem; font-weight:700; border-bottom:1px solid #eadcb9; }
    .panel .subline{ font-size:.9rem; color:#6a4c3a; }

    /* Footer */
    footer{ background: var(--maroon); color:#f8efe7; }
    .footer-logo{ width:56px;height:56px;border-radius:.5rem;background:#ececec;color:#333;
      display:flex;align-items:center;justify-content:center;font-weight:700; }
    .footer-note{ color:#e7d7c6; font-size:.84rem; line-height:1.2; }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
  @php
    $homeUrl = \Illuminate\Support\Facades\Route::has('beranda') ? route('beranda') : url('/');
  @endphp

  {{-- Header --}}
  <header class="hero">
    <div class="container py-3">
      <div class="d-flex align-items-center gap-3">
        <a href="{{ $homeUrl }}" class="d-inline-block text-decoration-none">
          <div class="bg-light text-dark rounded-2 d-flex align-items-center justify-content-center"
               style="width:90px;height:70px;font-weight:700;">logo</div>
        </a>
        <h1 class="display-6 m-0 text-uppercase text-center flex-grow-1">
          <a href="{{ $homeUrl }}" class="text-white text-decoration-none d-block">GKJ YEREMIA DEPOK</a>
        </h1>
      </div>
    </div>
  </header>

  {{-- Navbar --}}
  <nav class="menu-strip">
    <div class="container">
      <ul class="nav flex-wrap">
        <li class="nav-item"><a class="nav-link"        href="{{ \Illuminate\Support\Facades\Route::has('renungan.index') ? route('renungan.index') : '#' }}">Renungan</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ \Illuminate\Support\Facades\Route::has('warta.index') ? route('warta.index') : '#' }}">Warta Jemaat</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ \Illuminate\Support\Facades\Route::has('agenda.index') ? route('agenda.index') : '#' }}">Agenda &amp; Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ \Illuminate\Support\Facades\Route::has('foto.index') ? route('foto.index') : '#' }}">Foto</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ \Illuminate\Support\Facades\Route::has('informasi.index') ? route('informasi.index') : '#' }}">Informasi Penting</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ \Illuminate\Support\Facades\Route::has('tentang') ? route('tentang') : '#' }}">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ \Illuminate\Support\Facades\Route::has('layanan') ? route('layanan') : '#' }}">Layanan Jemaat</a></li>
      </ul>
    </div>
  </nav>

  {{-- Judul halaman --}}
  <div class="page-band">
    <div class="container py-3 text-center">
      <h3 class="section-title m-0">WARTA JEMAAT</h3>
    </div>
  </div>

  {{-- Konten --}}
  <main class="container py-4 flex-grow-1">
    <div class="row g-4">

      {{-- KIRI --}}
      <div class="col-lg-5">
        <h5 class="fw-bold mb-2">Informasi Terbaru</h5>
        <div class="sep mb-2"></div>

        <div class="list-thin mb-4">
          @foreach ($informasiTerbaru as $i)
            @php $active = ($i['id'] === ($selected['id'] ?? null)); @endphp
            <a href="{{ route('warta.index', ['item' => $i['id']]) }}" class="text-decoration-none">
              <div class="item {{ $active ? 'bg-light' : '' }}">
                <span>{{ $i['title'] }}</span>
                <span class="ms-3">&gt;</span>
              </div>
            </a>
          @endforeach
        </div>

        <h5 class="fw-bold mb-2 mt-4">Warta Jemaat Sebelumnya</h5>
        <div class="sep mb-2"></div>

        <div class="list-thin">
          @foreach ($wartaSblm as $w)
            @php $active = ($w['id'] === ($selected['id'] ?? null)); @endphp
            <a href="{{ route('warta.index', ['item' => $w['id']]) }}" class="text-decoration-none">
              <div class="item {{ $active ? 'bg-light' : '' }}">
                <span>{{ $w['title'] }}</span>
                <span class="ms-3">&gt;</span>
              </div>
            </a>
          @endforeach
        </div>
      </div>

      {{-- KANAN --}}
{{-- Kolom kanan --}}
        <div class="col-lg-7">
          <div class="panel shadow-sm rounded">
            <div class="panel-title">{{ $selected['title'] ?? 'Warta Jemaat' }}</div>
            <div class="p-3">
              <div class="subline mb-2">
                <strong>{{ $selected['tanggal'] ?? '-' }}</strong>
              </div>
              <div class="sep mb-3"></div>

              {{-- Teks isi, pertahankan line-break --}}
              <div class="mb-0">
                {!! nl2br(e($selected['isi'] ?? '')) !!}
              </div>
            </div>
          </div>
        </div>
    </div>
  </main>

  {{-- Footer --}}
  <footer class="pt-4 pb-5 mt-auto">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4 d-flex gap-3">
          <div class="footer-logo">logo</div>
          <div>
            <h6 class="mb-1">GKJ YEREMIA DEPOK</h6>
            <p class="footer-note mb-0">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum,
              arcu sed malesuada placerat, nunc magna volutpat mi.
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <h6 class="mb-2">Tentang Kami</h6>
          <p class="footer-note mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        </div>
        <div class="col-md-4">
          <h6 class="mb-2">Layanan</h6>
          <p class="footer-note mb-0">Informasi pelayanan jemaat, kegiatan, doa, dan lainnya.</p>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
