<?php
$p=$_GET['page'] ?? '';

$namastatus=[
  'menunggu_pembayaran'=>'Menunggu Pembayaran',
  'antrean'=>'Antrean',
  'diproses'=>'Diproses',
  'siap'=>'Siap Diambil',
  'selesai'=>'Selesai',
  'dibatalkan'=>'Dibatalkan',
  'bukti_diunggah'=>'Bukti bayar diunggah',
  'pembayaran_diterima'=>'Pembayaran diterima',
  'pembayaran_ditolak'=>'Pembayaran ditolak'
];
$warnastatus=[
  'menunggu_pembayaran'=>'secondary',
  'antrean'=>'primary',
  'diproses'=>'warning',
  'siap'=>'success',
  'selesai'=>'dark',
  'dibatalkan'=>'light',
  'bukti_diunggah'=>'secondary',
  'pembayaran_diterima'=>'secondary',
  'pembayaran_ditolak'=>'secondary'
];

switch ($p) {
	case 'antrean':
		require_once 'antrean.php';
		break;
	case 'detail-pesanan':
		require_once 'detail-pesanan.php';
		break;
	case 'pembayaran':
		require_once 'pembayaran.php';
		break;
	case 'layanan':
		require_once 'layanan.php';
		break;
	case 'tambah-layanan':
		require_once 'form-layanan.php';
		break;
	case 'aktif-layanan':
		require_once 'aktif-layanan.php';
		break;
	case 'arsip':
		require_once 'arsip.php';
		break;
	case 'hapus-arsip':
		require_once 'hapus-arsip.php';
		break;
	case 'laporan':
		require_once 'laporan.php';
		break;
	case 'pengaturan':
		require_once 'pengaturan.php';
		break;
	
	default:
		require_once 'dashboard.php';
		break;
}