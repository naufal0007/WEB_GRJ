{{-- resources/views/agenda.blade.php --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Agenda & Kegiatan - GKJ Yeremia Depok</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --maroon:#6e1e16;
      --cream:#f5e9c9;
      --cream-soft:#f7f0dc;
      --brown:#7d4f3a;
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
    .menu-strip .nav-link{
      color:#f8efe7 !important; font-weight:600; padding:.65rem 1rem;
    }
    .menu-strip .nav-link:hover{ text-decoration:underline; }
    .menu-strip .nav-link.active{
      background: rgba(255,255,255,.12); border-radius:.25rem;
    }

    /* Band judul halaman */
    .page-band{ background: var(--cream); }
    .section-title{ color:#6b3a24; font-family: Georgia, "Times New Roman", serif; }

    /* List kiri */
    .sep{ height:1px; background:#cdb9a3; width:100%; }
    .list-thin .item{
      border-bottom:1px solid #cdb9a3; padding:.55rem 0;
      display:flex; align-items:center; justify-content:space-between;
      color:#613c2a; font-weight:600;
    }
    .list-thin .item:first-child{ border-top:1px solid #cdb9a3; }

    /* Panel kanan */
    .panel{ background:#f2e6c7; border:1px solid #eadcb9; }
    .panel .panel-title{
      background:#f6e9cc; padding:.6rem .9rem; font-weight:700; border-bottom:1px solid #eadcb9;
      text-align:center;
    }

    /* Footer */
    footer{ background: var(--maroon); color:#f8efe7; }
    .footer-logo{
      width:56px;height:56px;border-radius:.5rem;background:#ececec;color:#333;
      display:flex;align-items:center;justify-content:center;font-weight:700;
    }
    .footer-note{ color:#e7d7c6; font-size:.84rem; line-height:1.2; }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
@php
    use Illuminate\Support\Facades\Route as R;

    $homeUrl = R::has('beranda') ? route('beranda') : url('/');

    // helper link dengan dukungan parameter & fallback '#'
    $link = fn(string $name, array $params = []) =>
        R::has($name) ? route($name, $params) : '#';
@endphp

  {{-- Header --}}
  <header class="hero">
    <div class="container py-3">
      <div class="d-flex align-items-center gap-3">
        {{-- LOGO -> ke beranda --}}
        <a href="{{ $homeUrl }}" class="d-inline-block text-decoration-none">
          <div class="bg-light text-dark rounded-2 d-flex align-items-center justify-content-center"
               style="width:90px;height:70px;font-weight:700;">logo</div>
        </a>

        {{-- JUDUL -> ke beranda --}}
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
        <li class="nav-item"><a class="nav-link active" href="{{ $link('agenda.index') }}">Agenda &amp; Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('foto.index') }}">Foto</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('informasi.index') }}">Informasi Penting</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('tentang') }}">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link"        href="{{ $link('layanan') }}">Layanan Jemaat</a></li>
      </ul>
    </div>
  </nav>

  {{-- Judul halaman --}}
  <div class="page-band">
    <div class="container py-3 text-center">
      <h3 class="section-title m-0">AGENDA &amp; KEGIATAN</h3>
    </div>
  </div>

  {{-- Konten --}}
  <main class="container py-4 flex-grow-1">
    <div class="row g-4">

      {{-- Kolom kiri --}}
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
            ['title'=>'Agenda & Kegiatan 1', 'url'=> $link('agenda.show',['id'=>1])],
            ['title'=>'Agenda & Kegiatan 2', 'url'=> $link('agenda.show',['id'=>2])],
            ['title'=>'Agenda & Kegiatan 3', 'url'=> $link('agenda.show',['id'=>3])],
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

        <h5 class="fw-bold mb-2 mt-4">Agenda &amp; Kegiatan Sebelumnya</h5>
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

      {{-- Kolom kanan --}}
      <div class="col-lg-7">
        <div class="panel shadow-sm rounded">
          <div class="panel-title">Agenda &amp; Kegiatan</div>
          <div class="p-3">
            <div class="sep mb-3"></div>
            <p class="mb-2">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum, arcu sed malesuada
              placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla. Integer non mi in leo
              tincidunt luctus. Suspendisse potenti. Sed interdum dui et risus tincidunt, at vulputate
              ligula feugiat.
            </p>
            <p class="mb-2">
              Nulla tincidunt luctus mauris, nec vestibulum nisi. Cras et efficitur sem. Donec viverra,
              lacus ut varius aliquet, est ex bibendum odio, eu dictum magna lorem ut sapien. Ut sed
              pretium ligula. Integer varius nisl id libero facilisis, sed dictum ligula tincidunt.
            </p>
            <p class="mb-0">
              Etiam at eros in lectus gravida ultrices vitae id ligula. Morbi euismod turpis vel mauris
              dictum vulputate. Ut vel augue a augue dictum tristique. Donec facilisis euismod felis,
              nec facilisis lorem aliquam eget.
            </p>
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
              arcu sed malesuada placerat, nunc magna volutpat mi, in lacinia libero turpis a nulla.
              Integer non mi.
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <h6 class="mb-2">Tentang Kami</h6>
          <p class="footer-note mb-0">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum, arcu sed malesuada
            placerat, nunc magna volutpat mi.
          </p>
        </div>
        <div class="col-md-4">
          <h6 class="mb-2">Layanan</h6>
          <p class="footer-note mb-0">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin dictum, arcu sed malesuada
            placerat, nunc magna volutpat mi.
          </p>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
