<?php
// --- KODE DEBUGGING MULAI ---
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek apakah file FPDF ada
if (!file_exists('fpdf.php')) {
    die("Error: File fpdf.php tidak ditemukan di folder ini!");
}

require('fpdf.php');
include 'koneksi.php';

// 1. TANGKAP PILIHAN ORIENTASI DARI INDEX.PHP
$orientasi = isset($_GET['orientasi']) ? $_GET['orientasi'] : 'L';
// Validasi biar cuma bisa 'P' atau 'L', default L
if ($orientasi != 'P' && $orientasi != 'L') {
    $orientasi = 'L'; 
}

// 2. TENTUKAN LEBAR KOLOM (LAYOUT 5 KOLOM)
// Kita harus membagi lebar kertas untuk 5 kolom: No, NIS, Nama, Jurusan, Judul

if ($orientasi == 'L') {
    // --- MODE LANDSCAPE (Mendatar) ---
    // Total Area Cetak: 277mm
    $lebar_halaman = 277;
    
    $kolom_no = 10;
    $kolom_nis = 20;
    $kolom_nama = 60;
    $kolom_jurusan = 50; // Kolom Jurusan Cukup Lebar
    $kolom_judul = 137;  // Sisanya untuk Judul (277 - total yang lain)
} else {
    // --- MODE PORTRAIT (Tegak) ---
    // Total Area Cetak: 190mm
    $lebar_halaman = 190;
    
    $kolom_no = 8;
    $kolom_nis = 15;
    $kolom_nama = 45;    // Dipersempit
    $kolom_jurusan = 35; // Dipersempit (nanti teks panjang kita potong)
    $kolom_judul = 87;   // Sisanya untuk Judul (190 - total yang lain)
}

class PDF extends FPDF
{
    function Header()
    {
        global $lebar_halaman; // Ambil variabel lebar dari luar

        $this->SetFont('Arial','B',14);
        $this->Cell($lebar_halaman,7,'SMK NEGERI 1 INDONESIA',0,1,'C');
        
        $this->SetFont('Arial','B',12);
        // Judul diganti jadi umum (karena mencakup semua jurusan)
        $this->Cell($lebar_halaman,7,'DAFTAR USULAN FINAL PROJECT SEMUA JURUSAN',0,1,'C');
        
        // Garis Pembatas
        $this->Line(10, 25, $lebar_halaman + 10, 25);
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

// 3. BUAT OBJEK PDF
$pdf = new PDF($orientasi,'mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();

// --- HEADER TABEL ---
$pdf->SetFont('Arial','B',9); // Font header tabel ukuran 9
$pdf->SetFillColor(52, 152, 219); // Warna Biru
$pdf->SetTextColor(255, 255, 255); // Teks Putih

$pdf->Cell($kolom_no, 10, 'NO', 1, 0, 'C', true);
$pdf->Cell($kolom_nis, 10, 'NIS', 1, 0, 'C', true);
$pdf->Cell($kolom_nama, 10, 'NAMA LENGKAP', 1, 0, 'C', true);
$pdf->Cell($kolom_jurusan, 10, 'JURUSAN', 1, 0, 'C', true); // Kolom Baru
$pdf->Cell($kolom_judul, 10, 'USULAN JUDUL FINAL PROJECT', 1, 1, 'C', true);

// --- ISI TABEL ---
$pdf->SetFont('Arial','',9); // Font isi tabel ukuran 9
$pdf->SetTextColor(0, 0, 0); // Teks Hitam

// 4. QUERY DATABASE (SESUAI REQUEST: URUTKAN NIS -> JURUSAN -> NAMA)
// Kita hapus "WHERE" agar semua jurusan muncul
$sql = "SELECT * FROM siswa ORDER BY nis ASC, jurusan ASC, nama_lengkap ASC";
$query = mysqli_query($koneksi, $sql) or die("Error Query: " . mysqli_error($koneksi));

$no = 1;
while($row = mysqli_fetch_array($query)){
    $nomor = $no++;
    $nis = $row['nis'];
    $nama = $row['nama_lengkap'];
    $jurusan = $row['jurusan']; // Ambil data jurusan
    $judul = $row['judul_proyek'];

    // 5. LOGIKA PEMOTONGAN TEKS (BIAR RAPI DI PORTRAIT)
    // Jika mode Portrait, batas karakter lebih sedikit biar tabel tidak pecah
    
    // Batas karakter untuk Judul
    $max_judul = ($orientasi == 'P') ? 45 : 75; 
    // Batas karakter untuk Nama
    $max_nama = ($orientasi == 'P') ? 22 : 35;
    // Batas karakter untuk Jurusan (misal: "Teknik Komputer Jaringan" itu panjang)
    $max_jurusan = ($orientasi == 'P') ? 18 : 28;

    // Proses potong string + tambah "..."
    if(strlen($judul) > $max_judul) $judul = substr($judul, 0, $max_judul) . '...';
    if(strlen($nama) > $max_nama) $nama = substr($nama, 0, $max_nama) . '...';
    if(strlen($jurusan) > $max_jurusan) $jurusan = substr($jurusan, 0, $max_jurusan) . '...';

    // Cetak Baris
    $pdf->Cell($kolom_no, 8, $nomor, 1, 0, 'C');
    $pdf->Cell($kolom_nis, 8, $nis, 1, 0, 'C');
    $pdf->Cell($kolom_nama, 8, $nama, 1, 0, 'L');
    $pdf->Cell($kolom_jurusan, 8, $jurusan, 1, 0, 'L'); // Tampilkan Jurusan
    $pdf->Cell($kolom_judul, 8, $judul, 1, 1, 'L');
}

$pdf->Output();
?>