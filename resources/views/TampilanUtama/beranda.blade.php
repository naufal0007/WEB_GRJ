{{-- resources/views/beranda.blade.php --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GKJ Yeremia Depok</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --maroon:#6e1e16;
      --cream:#f5e9c9;
      --cream-soft:#f7f0dc;
      --brown:#7d4f3a;
    }
    body{ background: var(--cream-soft); }

    .hero{
      background:
        linear-gradient(rgba(110,30,22,.75),rgba(110,30,22,.75)),
        url("{{ asset('images/hero.jpg') }}") center/cover no-repeat;
      color:#fff;
    }

    .menu-strip{ background: var(--maroon); }
    .menu-strip .nav-link{
      color:#f8efe7 !important;
      font-weight:600;
      padding:.65rem 1rem;
    }
    .menu-strip .nav-link:hover{ text-decoration: underline; }
    .menu-strip .nav-link.active{ background: rgba(255,255,255,.12); border-radius:.25rem; }

    .section-title{
      font-family: Georgia, "Times New Roman", serif;
      color:#6b3a24;
    }

    .gallery-card .card-header{ background:#fff7e8; font-weight:700; }

    .latest-list .item{
      border-bottom:1px solid #cdb9a3;
      padding:.6rem 0;
      display:flex; align-items:center; justify-content:space-between;
      font-weight:600; color:#613c2a;
    }
    .latest-list .item:first-child{ border-top:1px solid #cdb9a3; }

    footer{ background: var(--maroon); color:#f8efe7; }
    .footer-logo{
      width:56px; height:56px; border-radius:.5rem;
      background:#ececec; display:flex; align-items:center; justify-content:center;
      color:#333; font-weight:700;
    }
    .footer-note{ color:#e7d7c6; font-size:.84rem; line-height:1.2; }

    .sep{ height:1px; background:#cdb9a3; width:100%; }
  </style>
</head>

<!-- CHANGED: sticky footer setup -->
<body class="d-flex flex-column min-vh-100">

  <header class="hero">
    <div class="container py-3">
      <div class="d-flex align-items-center gap-3">
        <a href="{{ route('beranda') }}" class="d-inline-block text-decoration-none">
          <div class="bg-light text-dark rounded-2 d-flex align-items-center justify-content-center"
               style="width:90px;height:70px;font-weight:700;">logo</div>
        </a>

        <h1 class="display-6 m-0 text-uppercase text-center flex-grow-1">
          <a href="{{ route('beranda') }}" class="text-white text-decoration-none d-block">
            GKJ YEREMIA DEPOK
          </a>
        </h1>
      </div>
    </div>
  </header>

  <nav class="menu-strip">
    <div class="container">
      <ul class="nav flex-wrap">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('renungan.index') ? 'active' : '' }}" href="{{ route('renungan.index') }}">Renungan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('warta.index') ? 'active' : '' }}" href="{{ route('warta.index') }}">Warta Jemaat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('berita.index') ? 'active' : '' }}" href="{{ route('berita.index') }}">Berita</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('agenda.index') ? 'active' : '' }}" href="{{ route('agenda.index') }}">Agenda &amp; Kegiatan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('foto.index') ? 'active' : '' }}" href="{{ route('foto.index') }}">Foto</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('informasi.index') ? 'active' : '' }}" href="{{ route('informasi.index') }}">Informasi Penting</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('layanan') ? 'active' : '' }}" href="{{ route('layanan') }}">Layanan Jemaat</a>
        </li>
      </ul>
    </div>
  </nav>

  <div style="background:var(--cream);">
    <div class="container py-3 text-center">
      <h3 class="section-title m-0">Lorem ipsum</h3>
    </div>
  </div>

  <!-- CHANGED: add flex-grow-1 so content takes remaining height -->
  <main class="container py-4 flex-grow-1">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="card gallery-card shadow-sm border-0">
          <div class="card-header">
            Galeri Foto
            <div class="small text-muted fw-normal">Bazar Kasih GKJ Yeremia, Depok, 21 Juni 2023</div>
          </div>
          <div class="card-body">
            <img src="{{ asset('images/galeri/foto-utama.jpg') }}" class="img-fluid rounded"
                 alt="Galeri Foto">
          </div>
        </div>

        <div class="mt-4">
          <h5 class="fw-bold mb-2">Informasi Terbaru</h5>
          <div class="sep mb-2"></div>
          <div class="latest-list">
            @php
              $items = [
                ['title' => 'informasi 1', 'url' => route('informasi.show', ['id' => 1])],
                ['title' => 'informasi 2', 'url' => route('informasi.show', ['id' => 2])],
                ['title' => 'informasi 3', 'url' => route('informasi.show', ['id' => 3])],
              ];
            @endphp

            @foreach ($items as $item)
              <a href="{{ $item['url'] }}" class="text-decoration-none">
                <div class="item">
                  <span>{{ $item['title'] }}</span>
                  <span class="ms-3">&gt;</span>
                </div>
              </a>
            @endforeach
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h4 class="fw-bold text-center mb-3">Judul Informasi</h4>
            <div class="sep mb-3"></div>
            <p>...</p>
            <p>...</p>
            <p>...</p>
            <p>...</p>
            <p class="mb-0">...</p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- CHANGED: mt-auto to push footer to bottom -->
  <footer class="pt-4 pb-5 mt-auto">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4 d-flex gap-3">
          <div class="footer-logo">logo</div>
          <div>
            <h6 class="mb-1">GKJ YEREMIA DEPOK</h6>
            <p class="footer-note mb-0">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum,
              arcu sed malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
              Integer non mi.
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <h6 class="mb-2">Tentang Kami</h6>
          <p class="footer-note mb-0">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum,
            arcu sed malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
            Integer non mi.
          </p>
        </div>
        <div class="col-md-4">
          <h6 class="mb-2">Layanan</h6>
          <p class="footer-note mb-0">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum, arcu sed malesuada
            placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla. Integer non mi.
          </p>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
