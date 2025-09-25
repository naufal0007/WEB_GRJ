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
    /* Hero */
    .hero{
      background:
        linear-gradient(rgba(110,30,22,.75),rgba(110,30,22,.75)),
        url("{{ asset('images/hero.jpg') }}") center/cover no-repeat;
      color:#fff;
    }
    .site-title{ letter-spacing:.5px; }
    /* Navbar menu strip */
    .menu-strip{
      background: var(--maroon);
    }
    .menu-strip .nav-link{
      color:#f8efe7 !important;
      font-weight:600;
      padding:.65rem 1rem;
    }
    .menu-strip .nav-link:hover{ text-decoration: underline; }

    /* Section heading */
    .section-title{
      font-family: Georgia, "Times New Roman", serif;
      color:#6b3a24;
    }

    /* Card kiri (Galeri) */
    .gallery-card .card-header{
      background: #fff7e8;
      font-weight:700;
    }

    /* Info Terbaru list */
    .latest-list .item{
      border-bottom:1px solid #cdb9a3;
      padding:.6rem 0;
      display:flex; align-items:center; justify-content:space-between;
      font-weight:600; color:#613c2a;
    }
    .latest-list .item:first-child{ border-top:1px solid #cdb9a3; }

    /* Footer */
    footer{
      background: var(--maroon);
      color:#f8efe7;
    }
    .footer-logo{
      width:56px; height:56px; border-radius:.5rem;
      background:#ececec; display:flex; align-items:center; justify-content:center;
      color:#333; font-weight:700;
    }
    .footer-note{
      color:#e7d7c6; font-size:.84rem; line-height:1.2;
    }

    /* Small separators like in mock */
    .sep{ height:1px; background:#cdb9a3; width:100%; }
  </style>
</head>
<body>

  {{-- Top hero with title --}}
  <header class="hero">
    <div class="container py-3">
      <div class="d-flex align-items-center gap-3">
        <div class="bg-light text-dark rounded-2 d-flex align-items-center justify-content-center"
             style="width:90px;height:70px;font-weight:700;">logo</div>
        <h1 class="site-title display-5 m-0 text-uppercase text-center flex-grow-1">GKJ YEREMIA DEPOK</h1>
      </div>
    </div>

    {{-- Menu strip --}}
    <nav class="menu-strip">
      <div class="container">
        <ul class="nav flex-wrap justify-content-start">
          <li class="nav-item"><a class="nav-link" href="{{ route('renungan.index', false) }}">Renungan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('warta.index', false) }}">Warta Jemaat</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('agenda.index', false) }}">Berita Agenda &amp; Kegiatan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('foto.index', false) }}">Foto</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('informasi.index', false) }}">Informasi Penting</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('tentang', false) }}">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('layanan', false) }}">Layanan Jemaat</a></li>
        </ul>
      </div>
    </nav>
  </header>

  {{-- Thin cream band title --}}
  <div style="background:var(--cream);">
    <div class="container py-3 text-center">
      <h3 class="section-title m-0">Lorem ipsum</h3>
    </div>
  </div>

  {{-- Main content --}}
  <main class="container py-4">
    <div class="row g-4">
      {{-- Left column: Galeri Foto --}}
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

      {{-- Right column: Judul Informasi --}}
      <div class="col-lg-7">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h4 class="fw-bold text-center mb-3">Judul Informasi</h4>
            <div class="sep mb-3"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum, arcu sed
              malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
              Integer non mi in leo tincidunt luctus. Suspendisse potenti. Sed interdum dui et
              risus tincidunt, ut vulputate ligula feugiat. Nulla tincidunt luctus mauris, nec
              vestibulum nisi. Cras et efficitur sem. Donec viverra, lacus ut varius aliquet,
              est ex bibendum odio, eu dictum magna lorem ut sapien.
            </p>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum, arcu sed
              malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
              Integer non mi in leo tincidunt luctus. Suspendisse potenti. Sed interdum dui et
              risus tincidunt, ut vulputate ligula feugiat. Nulla tincidunt luctus mauris, nec
              vestibulum nisi. Cras et efficitur sem. Donec viverra, lacus ut varius aliquet,
              est ex bibendum odio, eu dictum magna lorem ut sapien.
            </p>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum, arcu sed
              malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
              Integer non mi in leo tincidunt luctus. Suspendisse potenti. Sed interdum dui et
              risus tincidunt, ut vulputate ligula feugiat. Nulla tincidunt luctus mauris, nec
              vestibulum nisi. Cras et efficitur sem. Donec viverra, lacus ut varius aliquet,
              est ex bibendum odio, eu dictum magna lorem ut sapien.
            </p>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum, arcu sed
              malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
              Integer non mi in leo tincidunt luctus. Suspendisse potenti. Sed interdum dui et
              risus tincidunt, ut vulputate ligula feugiat. Nulla tincidunt luctus mauris, nec
              vestibulum nisi. Cras et efficitur sem. Donec viverra, lacus ut varius aliquet,
              est ex bibendum odio, eu dictum magna lorem ut sapien.
            </p>
            <p class="mb-0">
              Integer varius nisi id libero facilisis, sed dictum ligula tincidunt. Etiam at eros
              in lectus gravida ultrices vitae id ligula. Morbi euismod turpis vel mauris dictum
              vulputate. Ut vel augue a augue dictum tristique. Donec facilisis euismod felis,
              nec facilisis lorem aliquam eget.
            </p>
          </div>
        </div>
      </div>
    </div>
  </main>

  {{-- Footer --}}
  <footer class="pt-4 pb-5 mt-4">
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
