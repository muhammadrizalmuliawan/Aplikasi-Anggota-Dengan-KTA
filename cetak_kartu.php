<?php
require('fpdf/fpdf.php');
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM anggota WHERE id=$id"));

// === Inisialisasi PDF ===
$pdf = new FPDF('L', 'mm', array(90, 60)); // 9x6 cm (ukuran kartu)
$pdf->SetMargins(0, 0, 0);

// =============== HALAMAN DEPAN ===============
$pdf->AddPage();

// Background depan
$pdf->Image('background_depan.png', 0, 0, 90, 60);

// Teks dan foto
$pdf->SetFont('Arial','B',12);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(0,10,'KARTU ANGGOTA',0,1,'C');

$pdf->Image('uploads/'.$data['foto'], 6, 20, 22, 28); // Foto

$pdf->SetFont('Arial','',10);
$pdf->SetTextColor(0,0,0);
$pdf->SetXY(32,15);
$pdf->Cell(50,6,'Nama: '.$data['nama'],0,1);
$pdf->SetX(32);
$pdf->Cell(50,6,'Nomor: '.$data['nomor_anggota'],0,1);
$pdf->SetX(32);
$pdf->Cell(50,6,'Jabatan: '.$data['jabatan'],0,1);
$pdf->SetX(32);
$pdf->Cell(50,6,'Lahir: '.$data['tanggal_lahir'],0,1);

// =============== HALAMAN BELAKANG ===============
$pdf->AddPage();
$pdf->Image('background_belakang.jpg', 0, 0, 90, 60);

// Kamu bisa tambahkan info tambahan di sisi belakang:
$pdf->SetFont('Arial','',9);
$pdf->SetTextColor(0,0,0);
$pdf->SetXY(10,10);
$pdf->MultiCell(120,5,
"Ketentuan:
1. Kartu ini hanya berlaku untuk anggota resmi.
2. Dilarang meminjamkan kartu kepada orang lain.
3. Jika kartu hilang, segera laporkan ke pengurus.");

$pdf->SetXY(10,33);
$pdf->Cell(70,5,'Terbit: '.date('d-m-Y'),0,1,'C');

$pdf->Output('I', 'kartu_'.$data['nama'].'.pdf');
?>
