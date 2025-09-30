{{-- resources/views/foto.blade.php --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Foto - GKJ Yeremia Depok</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --maroon:#6e1e16;
      --maroon-dark:#5a1812;
      --cream:#f5e9c9;
      --cream-soft:#f7f0dc;
      --sep:#cdb9a3;
      --gold:#e1c59c;
    }
    body{ background: var(--cream-soft); }

    /* Header / Hero */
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

    /* Title band */
    .page-band{ background: var(--cream); }
    .section-title{ color:#6b3a24; font-family: Georgia, "Times New Roman", serif; }

    /* Lists (kiri) */
    .sep{ height:1px; background:var(--sep); width:100%; }
    .list-thin .item{
      border-bottom:1px solid var(--sep); padding:.55rem 0;
      display:flex; align-items:center; justify-content:space-between;
      color:#613c2a; font-weight:600;
    }
    .list-thin .item:first-child{ border-top:1px solid var(--sep); }

    /* Gallery panel (kanan) */
    .gallery-box{
      background: var(--maroon-dark);
      color:#fff;
      border: 1px solid #71281f;
    }
    .gallery-box .panel-heading{
      font-family: Georgia, "Times New Roman", serif;
      font-weight:700; font-size:1.25rem; text-align:center;
      padding: .9rem 1rem .3rem;
    }
    .gallery-box .panel-sub{
      text-align:center; color:#f1dfc7; font-size:.9rem; margin-bottom:.5rem;
    }
    .gallery-box .hr{ height:1px; background: var(--gold); opacity:.6; margin:.4rem 1rem 1rem; }
    .gallery-img{
      border: 1px solid var(--gold);
      display:block; width:100%; height:auto; border-radius:.25rem;
    }
    .nav-arrow{
      position:absolute; top:50%; transform:translateY(-50%);
      width:28px; height:28px; border:1px solid var(--gold);
      color:#fff; display:flex; align-items:center; justify-content:center;
      border-radius:50%; cursor:pointer; user-select:none;
    }
    .nav-arrow.left{ left:-18px; }
    .nav-arrow.right{ right:-18px; }
    .caption{ color:#f4e6cf; font-size:.95rem; margin-top:.75rem; }

    /* Footer full-width merah */
    .site-footer{ background: var(--maroon); color:#f8efe7; }
    .footer-note{ color:#e7d7c6; font-size:.84rem; line-height:1.2; }
    .footer-logo{
      width:56px; height:56px; border-radius:.5rem; background:#ececec; color:#333;
      display:flex; align-items:center; justify-content:center; font-weight:700;
    }
    .footer-underline{ height:1px; background:#e1c59c; opacity:.6; margin:.35rem 0 .6rem; }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
@php
    use Illuminate\Support\Facades\Route as R;
    $homeUrl = R::has('beranda') ? route('beranda') : url('/');
    $link = fn(string $name, array $params = []) => R::has($name) ? route($name, $params) : '#';
@endphp

  {{-- Header --}}
  <header class="hero">
    <div class="container py-3">
      <div class="d-flex align-items-center gap-3">
        {{-- LOGO -> beranda --}}
        <a href="{{ $homeUrl }}" class="d-inline-block text-decoration-none">
          <div class="bg-light text-dark rounded-2 d-flex align-items-center justify-content-center"
               style="width:90px;height:70px;font-weight:700;">logo</div>
        </a>

        {{-- JUDUL -> beranda --}}
        <h1 class="display-6 m-0 text-uppercase text-center flex-grow-1">
          <a href="{{ $homeUrl }}" class="text-white text-decoration-none d-block">
            GKJ YEREMIA DEPOK
          </a>
        </h1>
      </div>
    </div>
  </header>

  {{-- Navbar --}}
  <nav class="menu-strip">
    <div class="container">
      <ul class="nav flex-wrap">
        <li class="nav-item"><a class="nav-link"        href="{{ $link('renungan.index') }}">Renungan</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('warta.index') }}">Warta Jemaat</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('agenda.index') }}">Agenda &amp; Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ $link('foto.index') }}">Foto</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('informasi.index') }}">Informasi Penting</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('tentang') }}">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('layanan') }}">Layanan Jemaat</a></li>
      </ul>
    </div>
  </nav>

  {{-- Title band --}}
  <div class="page-band">
    <div class="container py-3 text-center">
      <h3 class="section-title m-0">FOTO</h3>
    </div>
  </div>

  {{-- Content --}}
  <main class="container py-4 flex-grow-1">
    <div class="row g-4">

      {{-- Left column --}}
      <div class="col-lg-5">
        <h5 class="fw-bold mb-2">Informasi Terbaru</h5>
        <div class="sep mb-2"></div>

        @php
          $terbaru = [
            ['title'=>'informasi 1', 'url'=> $link('informasi.show',['id'=>1])],
            ['title'=>'informasi 2', 'url'=> $link('informasi.show',['id'=>2])],
            ['title'=>'informasi 3', 'url'=> $link('informasi.show',['id'=>3])],
          ];
          $sebelumnya = [
            ['title'=>'Nama Peristiwa 1', 'url'=> $link('foto.show',['id'=>1])],
            ['title'=>'Nama Peristiwa 2', 'url'=> $link('foto.show',['id'=>2])],
            ['title'=>'Nama Peristiwa 3', 'url'=> $link('foto.show',['id'=>3])],
          ];
        @endphp

        <div class="list-thin mb-4">
          @foreach ($terbaru as $i)
            <a href="{{ $i['url'] }}" class="text-decoration-none">
              <div class="item">
                <span>{{ $i['title'] }}</span>
                <span class="ms-3">&gt;</span>
              </div>
            </a>
          @endforeach
        </div>

        <h5 class="fw-bold mb-2 mt-4">Foto sebelumnya</h5>
        <div class="sep mb-2"></div>
        <div class="list-thin">
          @foreach ($sebelumnya as $r)
            <a href="{{ $r['url'] }}" class="text-decoration-none">
              <div class="item">
                <span>{{ $r['title'] }}</span>
                <span class="ms-3">&gt;</span>
              </div>
            </a>
          @endforeach
        </div>
      </div>

      {{-- Right column --}}
      <div class="col-lg-7">
        <div class="gallery-box rounded shadow-sm p-3 position-relative">
          <div class="panel-heading">Nama Peristiwa</div>
          <div class="panel-sub">Tanggal Peristiwa</div>
          <div class="hr"></div>

          <div class="position-relative px-2">
            {{-- arrows --}}
            <div class="nav-arrow left">&lt;</div>
            <div class="nav-arrow right">&gt;</div>

            {{-- image --}}
            <img src="{{ asset('images/galeri/foto-utama.jpg') }}" alt="Foto Peristiwa" class="gallery-img">
          </div>

          <div class="caption">Keterangan lanjutan foto</div>
        </div>
      </div>

    </div>
  </main>

  {{-- Footer (merah penuh) --}}
<footer class="site-footer pt-4 pb-5 mt-auto">
    <div class="container py-3">
      <div class="row g-4">
        <div class="col-md-4 d-flex gap-3">
          <div class="footer-logo">logo</div>
          <div class="flex-grow-1">
            <h6 class="mb-1">GKJ YEREMIA DEPOK</h6>
            <p class="footer-note mb-0">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum,
              arcu sed malesuada placerat, nunc magna volutpat mi.
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <h6 class="mb-2">Tentang Kami</h6>
          <div class="footer-underline"></div>
          <p class="footer-note mb-0">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
          </p>
        </div>
        <div class="col-md-4">
          <h6 class="mb-2">Layanan</h6>
          <div class="footer-underline"></div>
          <p class="footer-note mb-0">
            Informasi pelayanan jemaat, kegiatan, doa, dan lainnya.
          </p>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
