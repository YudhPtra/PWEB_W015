<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Tugas Akhir - SMKN 1 Indonesia</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .main-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            background: white;
            transition: transform 0.3s;
        }
        .main-card:hover {
            transform: translateY(-5px);
        }
        .header-bg {
            background: linear-gradient(45deg, #0d6efd, #0099ff);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .btn-custom {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-print {
            background-color: #ff4757;
            border: none;
            color: white;
        }
        .btn-print:hover {
            background-color: #ff6b81;
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4);
        }
        .footer-text {
            font-size: 0.8rem;
            color: #888;
            margin-top: 20px;
        }
        /* Tambahan style untuk form */
        .form-select {
            border-radius: 10px;
            padding: 10px;
            border: 2px solid #eef2f7;
        }
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <div class="card main-card">
                    <div class="header-bg">
                        <i class="fas fa-graduation-cap fa-4x mb-3"></i>
                        <h2 class="fw-bold">Sistem Informasi</h2>
                        <p class="mb-0">Manajemen Judul Final Project Siswa</p>
                    </div>

                    <div class="card-body p-5 text-center">
                        <h5 class="text-primary mb-3">Selamat Datang, Admin!</h5>
                        <p class="text-muted mb-4">
                            Sistem ini digunakan untuk memantau dan mencetak laporan usulan judul tugas akhir siswa jurusan 
                            <strong>Rekayasa Perangkat Lunak</strong>.
                        </p>
                        
                        <form action="cetak.php" method="GET" target="_blank">
                            
                            <div class="mb-4 text-start">
                                <label for="orientasi" class="form-label fw-bold text-dark">
                                    <i class="fas fa-print me-2"></i>Pilih Orientasi Kertas:
                                </label>
                                <select name="orientasi" id="orientasi" class="form-select form-select-lg">
                                    <option value="L" selected>Landscape (Mendatar)</option>
                                    <option value="P">Portrait (Tegak)</option>
                                </select>
                                <div class="form-text text-muted fst-italic mt-2">
                                    *Gunakan mode <b>Landscape</b> agar Judul Proyek yang panjang dapat terbaca jelas tanpa terpotong.
                                </div>
                            </div>

                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-print btn-lg btn-custom" id="btnPrint">
                                    <i class="fas fa-file-pdf me-2"></i> Cetak Laporan PDF
                                </button>
                            </div>
                        </form>
                        </div>

                    <div class="card-footer bg-white border-0 text-center pb-4">
                        <small class="footer-text">
                            &copy; 2024 SMKN 1 Indonesia - EAS Project<br>
                            Developed by <strong>Nama Kamu</strong>
                        </small>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('btnPrint').addEventListener('click', function() {
            // Efek loading sederhana saat diklik
            const btn = this;
            const originalText = btn.innerHTML;
            
            // Ubah tombol jadi loading
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memproses...';
            // btn.disabled = true; // Opsional: disable tombol biar ga diklik 2x
            
            // Balik ke asal setelah 3 detik (estimasi PDF terdownload)
            setTimeout(() => {
                btn.innerHTML = originalText;
                // btn.disabled = false;
            }, 3000); 
        });
    </script>

</body>
</html>