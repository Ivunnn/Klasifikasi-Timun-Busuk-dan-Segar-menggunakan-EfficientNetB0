<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Klasifikasi Timun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { scroll-behavior: smooth; }
        .hero {
            background: linear-gradient(135deg, #4CAF50, #81C784);
            color: white;
            padding: 80px 20px;
        }
        .section { padding: 60px 20px; }
        .result-card { border-left: 6px solid #4CAF50; }
        .badge-result { font-size: 1rem; }
    </style>
</head>
<body>

<!-- HERO -->
<section class="hero text-center">
    <div class="container">
        <h1 class="fw-bold">Klasifikasi Kualitas Timun</h1>
        <p class="lead mt-3">
            Sistem berbasis <b>Deep Learning (CNN)</b> untuk mengidentifikasi
            kondisi timun berdasarkan citra digital.
        </p>
        <a href="#klasifikasi" class="btn btn-light btn-lg mt-4">
            Mulai Klasifikasi
        </a>
    </div>
</section>

<!-- PENJELASAN -->
<section class="section bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2>Apa itu Timun?</h2>
                <p>
                    Timun (<i>Cucumis sativus</i>) merupakan komoditas hortikultura
                    yang banyak dikonsumsi masyarakat. Kualitas timun menentukan
                    kelayakan konsumsi dan keamanan pangan.
                </p>
                <p>
                    Aplikasi ini membantu mengklasifikasikan timun secara otomatis
                    menjadi <b>layak konsumsi</b> atau <b>tidak layak</b>.
                </p>
            </div>
            <div class="col-md-6 text-center">
                <img src="{{ asset('img/timun.jpg') }}"
                     class="img-fluid rounded shadow"
                     alt="Timun">
            </div>
        </div>
    </div>
</section>

<!-- FORM -->
<section class="section" id="klasifikasi">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <h2 class="text-center mb-4">Upload Gambar Timun</h2>

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ route('classify') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Pilih gambar timun</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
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
<section class="section bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card result-card shadow">
                    <div class="card-body">

                        <h4 class="mb-3">
                            Hasil Prediksi:
                            <span class="badge bg-success badge-result">
                                {{ $prediction }}
                            </span>
                        </h4>

                        <h5>{{ $title }}</h5>
                        <p>{{ $description }}</p>

                        <hr>
                        <p><b>Gambar yang diunggah:</b></p>
                        <img src="{{ asset('storage/' . $imagePath) }}"
                             class="img-fluid rounded">

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endif

<!-- FOOTER -->
<footer class="text-center py-4 bg-dark text-white">
    <p class="mb-0">
        © {{ date('Y') }} | Sistem Klasifikasi Timun Berbasis CNN
    </p>
</footer>

</body>
</html>
