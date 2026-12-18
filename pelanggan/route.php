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
	case 'buat-pesanan':
		require_once 'form-pesanan.php';
		break;
	case 'pembayaran':
		require_once 'pembayaran.php';
		break;
	case 'detail-pesanan':
		require_once 'detail-pesanan.php';
		break;
	case 'batal-pesanan':
		require_once 'batal-pesanan.php';
		break;
	case 'riwayat':
		require_once 'riwayat.php';
		break;
	case 'profil':
		require_once 'profil.php';
		break;

	default:
		require_once 'dashboard.php';
		break;
}
