<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasifikasi Timun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --brand: #22c55e;
        --brand-dark: #16a34a;
        --bg-soft: #f6f8fb;
        --text: #0f172a;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        color: var(--text);
        background: #fff;
    }

    /* Navbar */
    .navbar-blur {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, .75);
        border-bottom: 1px solid rgba(15, 23, 42, .08);
    }

    /* Hero */
    .hero {
        position: relative;
        padding: 96px 0;
        background:
            radial-gradient(1200px 600px at 20% 10%, rgba(34, 197, 94, .35), transparent 60%),
            radial-gradient(900px 500px at 90% 10%, rgba(16, 185, 129, .25), transparent 60%),
            linear-gradient(135deg, #0f172a, #052e1a);
        color: #fff;
        overflow: hidden;
    }

    .hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background: url("{{ asset('img/timun.jpg') }}") center/cover no-repeat;
        opacity: .12;
        pointer-events: none;
    }

    .hero .container {
        position: relative;
        z-index: 1;
    }

    .pill {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .5rem .85rem;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 999px;
        background: rgba(255, 255, 255, .08);
        font-size: .9rem;
    }

    /* Sections */
    .section {
        padding: 72px 0;
    }

    .section-soft {
        background: var(--bg-soft);
    }

    /* Cards */
    .card-modern {
        border: 1px solid rgba(15, 23, 42, .08);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(2, 6, 23, .06);
    }

    .card-modern .card-body {
        padding: 28px;
    }

    /* Buttons */
    .btn-brand {
        background: var(--brand);
        border-color: var(--brand);
    }

    .btn-brand:hover {
        background: var(--brand-dark);
        border-color: var(--brand-dark);
    }

    /* Result left accent */
    .result-accent {
        border-left: 6px solid var(--brand);
    }

    /* File preview */
    .preview-box {
        border: 1px dashed rgba(15, 23, 42, .18);
        border-radius: 14px;
        background: #fff;
        padding: 14px;
    }

    .preview-img {
        width: 100%;
        max-height: 260px;
        object-fit: cover;
        border-radius: 12px;
        display: none;
    }

    /* Small helper */
    .muted {
        color: rgba(15, 23, 42, .65);
    }

    footer {
        border-top: 1px solid rgba(255, 255, 255, .08);
    }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-blur sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <span class="text-success">🥒</span> Timun
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#klasifikasi">Klasifikasi</a></li>
                    @if(isset($prediction))
                    <li class="nav-item"><a class="nav-link" href="#hasil">Hasil</a></li>
                    @endif
                    <li class="nav-item">
                        <a class="btn btn-brand text-white px-3 " href="#klasifikasi">Mulai</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <header class="hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">

                    <h1 class="display-5 fw-bold lh-sm">
                        Klasifikasi Kualitas Timun <span class="text-success">lebih cepat</span> dan konsisten.
                    </h1>

                    <p class="lead mt-3 mb-4" style="max-width: 56ch;">
                        Upload citra timun, sistem akan memprediksi apakah timun <b>segar</b>
                        atau <b>busuk</b>.
                    </p>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="#klasifikasi" class="btn btn-brand btn-lg text-white px-4">
                            Mulai Klasifikasi
                        </a>
                        <a href="#tentang" class="btn btn-outline-light btn-lg px-4">
                            Pelajari Dulu
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card card-modern bg-white">
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Yang akan kamu dapat</h5>
                            <ul class="mb-0 muted">
                                <li>Prediksi kategori kualitas</li>
                                <li>Ringkasan penjelasan hasil</li>
                                <li>Tampilan gambar yang diunggah</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- TENTANG -->
    <section class="section section-soft" id="tentang">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3">Apa itu Timun?</h2>
                    <p class="muted mb-3">
                        Timun (<i>Cucumis sativus</i>) merupakan komoditas hortikultura yang sering dikonsumsi.
                        Kualitas timun memengaruhi kelayakan konsumsi dan keamanan pangan.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card card-modern">
                                <div class="card-body">
                                    <div class="fw-semibold">✅ Segar</div>
                                    <div class="muted small mt-1">
                                        Kondisi visual baik, tidak busuk/berjamur, warna sesuai.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-modern">
                                <div class="card-body">
                                    <div class="fw-semibold">⚠️ Busuk</div>
                                    <div class="muted small mt-1">
                                        Ada indikasi busuk, kerusakan parah, atau bercak abnormal.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 text-center">
                    <img src="{{ asset('img/timun.jpg') }}" class="img-fluid rounded-4 shadow-sm" alt="Timun"
                        style="max-height: 420px; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- FORM -->
    <section class="section" id="klasifikasi">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-2">Upload Gambar Timun</h2>
                        <p class="muted mb-0">Pilih file gambar (.jpg/.png) lalu klik tombol klasifikasi.</p>
                    </div>

                    @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                    @endif

                    <div class="card card-modern">
                        <div class="card-body">

                            <form action="{{ route('classify') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Pilih gambar timun</label>
                                    <input id="imageInput" type="file" name="image" class="form-control"
                                        accept="image/*" required>
                                    <div class="form-text muted">Pastikan gambar jelas dan tidak blur.</div>
                                </div>

                                <div class="preview-box mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="fw-semibold">Preview</div>
                                        <span id="fileName" class="small muted"></span>
                                    </div>
                                    <img id="previewImg" class="preview-img" alt="Preview gambar">
                                    <div id="previewHint" class="muted small">
                                        Preview akan muncul setelah kamu memilih file.
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-brand btn-lg text-white">
                                        Klasifikasikan
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- HASIL -->
    @if(isset($prediction))
    <section class="section section-soft" id="hasil">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card card-modern result-accent">
                        <div class="card-body">

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <h4 class="fw-bold mb-0">Hasil Prediksi</h4>

                                @php
                                // ====== INI LOGIKA UTAMANYA ======
                                // busuk => merah, selain busuk => hijau
                                $isBusuk = str_contains(strtolower($prediction), 'busuk');
                                @endphp

                                <span class="badge rounded-pill px-3 py-2 {{ $isBusuk ? 'bg-danger' : 'bg-success' }}">
                                    {{ $prediction }}
                                </span>
                            </div>

                            <h5 class="fw-semibold mb-2">{{ $title }}</h5>
                            <p class="muted mb-4">{{ $description }}</p>

                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="fw-semibold mb-2">Gambar yang diunggah</div>
                                    <img src="{{ asset('storage/' . $imagePath) }}"
                                        class="img-fluid rounded-4 shadow-sm" alt="Gambar timun">
                                </div>
                            </div>

                            <div class="mt-4 d-flex gap-2 flex-wrap">
                                <a href="#klasifikasi" class="btn btn-outline-success">
                                    Klasifikasi Lagi
                                </a>
                                <a href="#" class="btn btn-light">
                                    Kembali ke Atas
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- FOOTER -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <div class="small mb-0">
                    © {{ date('Y') }} | Sistem Klasifikasi Timun
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Preview upload
    const input = document.getElementById('imageInput');
    const previewImg = document.getElementById('previewImg');
    const previewHint = document.getElementById('previewHint');
    const fileName = document.getElementById('fileName');

    input?.addEventListener('change', (e) => {
        const file = e.target.files?. [0];
        if (!file) return;

        fileName.textContent = file.name;

        const reader = new FileReader();
        reader.onload = () => {
            previewImg.src = reader.result;
            previewImg.style.display = 'block';
            previewHint.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
    </script>
</body>

</html>