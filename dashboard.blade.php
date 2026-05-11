<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartClean Batam | Pelaporan & Monitoring 🦋</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --pink-primary: #ff6a97;
            --pink-btn: linear-gradient(90deg, #ff758c 0%, #ff7eb3 100%);
            --pink-light: #fff5f7;
        }

        body { background-color: var(--pink-light); font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }
        
        .navbar { background: white !important; box-shadow: 0 2px 15px rgba(255, 106, 151, 0.1); }
        .nav-link:hover, .nav-link.active { color: var(--pink-primary) !important; font-weight: 600; }
        
        .hero-section {
            background: var(--pink-btn);
            color: white; padding: 60px 0;
            border-bottom-left-radius: 50px; border-bottom-right-radius: 50px;
            box-shadow: 0 10px 20px rgba(255, 117, 140, 0.2);
        }

        .card-custom { 
            border-radius: 25px; border: none; transition: 0.3s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); background: white;
        }
        .card-custom:hover { transform: translateY(-8px); }

        .btn-pink {
            background: var(--pink-btn); border: none; color: white;
            border-radius: 15px; padding: 10px 25px; font-weight: 600;
        }
        .btn-pink:hover { box-shadow: 0 5px 15px rgba(255, 117, 140, 0.4); color: white; }

        .modal-content { border-radius: 30px; border: none; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #ffe0e6; background-color: #fffcfd; }
        .form-control:focus { box-shadow: 0 0 0 0.25rem rgba(255, 106, 151, 0.25); border-color: var(--pink-primary); }

        .section-title { font-weight: 600; color: var(--pink-primary); margin-bottom: 30px; position: relative; display: inline-block; }
        .section-title::after { content: ''; width: 50%; height: 3px; background: var(--pink-btn); position: absolute; bottom: -5px; left: 0; border-radius: 10px; }
        
        .butterfly-deco { position: absolute; top: -5px; right: -5px; font-size: 50px; opacity: 0.1; color: var(--pink-primary); pointer-events: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top navbar-light">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#" style="color: var(--pink-primary)">
            <span class="me-2">🦋</span> SmartClean Batam
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto text-center">
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-house-door"></i> Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#monitoring"><i class="bi bi-map"></i> Peta</a></li>
                <li class="nav-item"><a class="nav-link" href="#lapor"><i class="bi bi-megaphone"></i> Lapor</a></li>
                <li class="nav-item"><a class="nav-link" href="#edukasi"><i class="bi bi-book"></i> Edukasi</a></li>
            </ul>
            <div class="text-center">
                <button class="btn btn-pink ms-lg-3" data-bs-toggle="modal" data-bs-target="#loginModal">Login Petugas</button>
            </div>
        </div>
    </div>
</nav>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="fw-bold">SmartClean Monitoring System</h1>
        <p class="lead opacity-90 small">Kota Batam Lebih Bersih dengan Integrasi IoT 🦋</p>
    </div>
</div>

<div class="container mt-5">
    
    <section id="monitoring" class="mb-5">
        <h4 class="section-title">Status Real-time</h4>
        <div class="row">
            @forelse($bins as $bin)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card card-custom p-4 position-relative">
                    <div class="butterfly-deco">🦋</div>
                    <h5 class="fw-bold mb-3">{{ $bin->location_name }} <span class="badge bg-pink rounded-pill float-end" style="font-size: 10px; background-color: var(--pink-primary)">{{ $bin->status }}</span></h5>
                    <div class="mb-4 text-center py-3 rounded-4" style="background: #fff0f3;">
                        <h1 class="fw-bold text-pink mb-0" style="color: var(--pink-primary)">{{ $bin->fill_level }}%</h1>
                        <small class="text-muted fw-bold">TERISI</small>
                    </div>
                    <div class="p-3 mb-3 rounded-4" style="background: #fffafb; border: 1px dashed #ffb6c1;">
                        <p class="small fw-bold text-pink mb-2">Komposisi Sampah:</p>
                        <div class="mb-2 small d-flex justify-content-between"><span>Organik</span><span class="text-success fw-bold">45%</span></div>
                        <div class="progress mb-2" style="height: 5px;"><div class="progress-bar bg-success" style="width: 45%"></div></div>
                        <div class="mb-2 small d-flex justify-content-between"><span>Anorganik</span><span class="text-primary fw-bold">35%</span></div>
                        <div class="progress mb-2" style="height: 5px;"><div class="progress-bar bg-primary" style="width: 35%"></div></div>
                    </div>
                    <a href="https://www.google.com/maps?q={{ $bin->latitude }},{{ $bin->longitude }}" target="_blank" class="btn btn-outline-pink btn-sm w-100 rounded-pill" style="color: var(--pink-primary); border-color: var(--pink-primary)">Buka Maps</a>
                </div>
            </div>
            @empty
            <p>Data tidak ditemukan.</p>
            @endforelse
        </div>
    </section>

    <section id="lapor" class="py-5">
        <h4 class="section-title">Layanan Lapor Sampah</h4>
        <div class="card card-custom p-4 border-0 shadow-sm" style="background: linear-gradient(to right, #ffffff, #fff0f3);">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h5 class="fw-bold">Melihat Sampah Menumpuk di Batam?</h5>
                    <p class="text-muted">Gunakan fitur <strong>Lapor Sampah</strong> untuk memberitahu petugas. Laporan Anda sangat berarti bagi kebersihan kota kita.</p>
                    <ul class="small text-muted mb-4">
                        <li><i class="bi bi-check2-circle text-pink"></i> Respon cepat dalam 24 jam</li>
                        <li><i class="bi bi-check2-circle text-pink"></i> Tracking status secara real-time</li>
                    </ul>
                    <button class="btn btn-pink" data-bs-toggle="modal" data-bs-target="#laporModal">Mulai Buat Laporan</button>
                </div>
                <div class="col-md-5 text-center d-none d-md-block">
                    <i class="bi bi-megaphone-fill" style="font-size: 100px; color: #ffccd5;"></i>
                </div>
            </div>
        </div>
    </section>

    <section id="edukasi" class="py-5 mb-5">
        <h4 class="section-title">Edukasi & Tips Kebersihan</h4>
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm">
                    <i class="bi bi-recycle text-pink mb-3" style="font-size: 2.5rem; color: var(--pink-primary)"></i>
                    <h6 class="fw-bold">Pilah Sampah Yuk!</h6>
                    <p class="small text-muted">Pisahkan organik (sisa makanan) dan anorganik (plastik) untuk daur ulang.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm">
                    <i class="bi bi-droplet-fill text-pink mb-3" style="font-size: 2.5rem; color: var(--pink-primary)"></i>
                    <h6 class="fw-bold">Bahaya Limbah Cair</h6>
                    <p class="small text-muted">Minyak jelantah di selokan mencemari perairan dan merusak ekosistem laut Batam.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm">
                    <i class="bi bi-tree-fill text-pink mb-3" style="font-size: 2.5rem; color: var(--pink-primary)"></i>
                    <h6 class="fw-bold">Reusable Bag</h6>
                    <p class="small text-muted">Bawa tas belanja sendiri untuk kurangi sampah kantong plastik di mall Batam.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="laporModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content p-4 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-pink" style="color: var(--pink-primary)">Formulir Aduan Sampah 🦋</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="small fw-bold mb-1">Nama Pelapor</label>
                            <input type="text" class="form-control shadow-sm" placeholder="Nama lengkap Anda" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small fw-bold mb-1">Nomor WhatsApp</label>
                            <input type="tel" class="form-control shadow-sm" placeholder="0812xxxx" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold mb-1">Lokasi Kejadian (Kecamatan/Jalan)</label>
                        <input type="text" class="form-control shadow-sm" placeholder="Contoh: Jl. Engku Putri, Batam Centre" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold mb-1">Deskripsi Laporan</label>
                        <textarea class="form-control shadow-sm" rows="3" placeholder="Ceritakan kondisi sampah di lokasi..." required></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold mb-1">Unggah Foto Bukti</label>
                        <input type="file" class="form-control shadow-sm" accept="image/*" required>
                        <small class="text-muted" style="font-size: 11px;">*Maksimal ukuran file 2MB</small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pink px-5 rounded-pill shadow">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-pink" style="color: var(--pink-primary)">Login Petugas 🦋</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="small fw-bold mb-1">ID Petugas</label>
                        <input type="email" class="form-control" placeholder="Masukkan ID resmi" required>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold mb-1">Password</label>
                        <input type="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-pink w-100 py-2 rounded-pill shadow">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-5 bg-white border-top">
    <p class="text-muted small">© 2026 SmartClean Batam - Lingkungan Bersih, Batam Nyaman 🦋</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>