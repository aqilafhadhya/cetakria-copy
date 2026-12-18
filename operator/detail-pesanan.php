<?php
$id=(int)$_GET['id'];
$q=$db->sql("select p.*, u.nama, u.username as user from pesanan p join users u on u.id=p.id where p.id_pesanan=$id");
if(empty($q)){
  echo "<script>alert('Pesanan tidak ditemukan');window.location.assign('./?page=antrean');</script>";
  exit;
}

$pesanan=$q[0];

$alur=[
  'menunggu_pembayaran'=>['dibatalkan'],
  'antrean'=>['diproses','dibatalkan'],
  'diproses'=>['siap','dibatalkan'],
  'siap'=>['selesai'],
  'selesai'=>[],
  'dibatalkan'=>[]
];
$boleh=$alur[$pesanan['status']];

if(isset($_POST['cstatus'])){
  $tstatus=$_POST['tstatus'];

  $error="";
  if(!in_array($tstatus,$boleh)){
    $error="Perubahan status tidak diizinkan";
  }

  if($error==""){
    $db->save("pesanan",['status'=>$tstatus],['id_pesanan'=>$id]);
    $db->insert("riwayat_status",[
      'id_pesanan'=>$id,
      'status'=>$tstatus,
      'keterangan'=>''
    ]);

    if($tstatus=='selesai'){
      $db->save("pembayaran",['status'=>'diterima'],['id_pesanan'=>$id,'metode'=>'tunai','status'=>'menunggu']);
    }
    echo "<script>window.location.assign('./?page=detail-pesanan&id=$id');</script>";
  }else{
    echo "<script>alert('$error');</script>";
  }
}

$item=$db->sql("select i.*, l.nama_layanan, j.nama_layanan as nama_jilid
  from pesanan_item i
  join layanan l on l.id_layanan=i.id_layanan
  left join layanan j on j.id_layanan=i.id_jilid
  where i.id_pesanan=$id order by i.id_item");
$bayar=$db->sql("select * from pembayaran where id_pesanan=$id order by id_pembayaran");
$riwayat=$db->sql("select * from riwayat_status where id_pesanan=$id order by id_riwayat desc");
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pesanan <?=$pesanan['kode_pesanan'];?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pesanan <?=$pesanan['kode_pesanan'];?></li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
<div class="row">
<div class="col-lg-8">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Dokumen yang dicetak</h3>

    <div class="card-tools">
      <button
        type="button"
        class="btn btn-tool"
        data-lte-toggle="card-collapse"
        aria-label="Collapse card"
      >
        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
      </button>
    </div>
  </div>
  <!-- /.card-header -->
  <div class="card-body p-0 table-responsive">
<table class="table mb-0">
  <tr><th>File</th><th>Cetak</th><th>Halaman</th><th>Jilid</th><th>Subtotal</th></tr>

<?php
foreach ($item as $i) {
  if($i['nama_file']!=""){
    $aksi="<a href='../assets/uploads/dokumen/" . $i['nama_file'] . "' target='_blank' class='btn btn-outline-primary btn-sm py-0'>Buka</a>
    <a href='../assets/uploads/dokumen/" . $i['nama_file'] . "' download='" . $i['nama_asli'] . "' class='btn btn-outline-secondary btn-sm py-0'>Unduh</a>";
  }else{
    $aksi="<small class='text-secondary'>(file sudah dihapus)</small>";
  }

  if($i['sisi'] == 2) {
    $sisi = "Bolak-balik";
  } else {
    $sisi = "Satu sisi";
  }

  if(empty($i['nama_jilid'])) {
    $jilid = "-";
  } else {
    $jilid = $i['nama_jilid'];
  }

  if(empty($i['catatan'])) {
    $catatan = "";
  } else {
    $catatan = "<div class='small text-secondary'>Catatan: ".$i['catatan']."</div>";
  }

  echo "<tr><td>$i[nama_asli]<div class='mt-1'>$aksi</div>$catatan</td><td>$i[nama_layanan]<br><small>$sisi</small></td><td>$i[jumlah_halaman] hlm &times; $i[rangkap] rangkap</td><td>$jilid</td><td>Rp ".number_format($i['subtotal'], 0, ',', '.')."</td></tr>";
}
?>

  <tr><th colspan="4" class="text-end">Total</th><th>Rp <?=number_format($pesanan['total_harga'],0,',','.');?></th></tr>
</table>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Riwayat status</h3>

    <div class="card-tools">
      <button
        type="button"
        class="btn btn-tool"
        data-lte-toggle="card-collapse"
        aria-label="Collapse card"
      >
        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
      </button>
    </div>
  </div>
  <!-- /.card-header -->
  <div class="card-body p-0">
<ul class="list-group list-group-flush">

<?php
foreach($riwayat as $h) {
  if(empty($h['keterangan'])) {
    $ket = "";
  }else{
   $ket = "<div class='small mt-1'>" . $h['keterangan'] . "</div>";
  }

  $tanggal = new DateTime($h['created_at']);
  $tanggal_riwayat = $tanggal->format('d/m/Y H:i');

  echo "<li class='list-group-item'>
          <span class='badge text-bg-".$warnastatus[$h['status']]."'> ".$namastatus[$h['status']]."</span>
          <small class='text-secondary ms-2'>$tanggal_riwayat</small>
          $ket
        </li>";
}
?>

</ul>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->
</div>
<div class="col-lg-4">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Info pesanan</h3>

    <div class="card-tools">
      <button
        type="button"
        class="btn btn-tool"
        data-lte-toggle="card-collapse"
        aria-label="Collapse card"
      >
        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
      </button>
    </div>
  </div>
  <!-- /.card-header -->
  <div class="card-body">
<?php
$tanggal_pesan = new DateTime($pesanan['created_at']);
$hasil_tanggal_pesan = $tanggal_pesan->format('d/m/Y H:i');

if(empty($pesanan['tenggat'])) {
  $hasil_tenggat = "-";
}else{
  $tanggal_tenggat = new DateTime($pesanan['tenggat']);
  $hasil_tenggat = $tanggal_tenggat->format('d/m/Y H:i');
}
?>

<p class="mb-1"><b>Pelanggan:</b><?php echo $pesanan['nama']; ?> (<?php echo $pesanan['user']; ?>)</p>
<p class="mb-1"><b>Dipesan:</b><?php echo $hasil_tanggal_pesan; ?></p>
<p class="mb-1"><b>Tenggat:</b><?php echo $hasil_tenggat; ?></p>
<p class="mb-0"><b>Status:</b><span class="badge text-bg-<?php echo $warnastatus[$pesanan['status']]; ?>"><?php echo $namastatus[$pesanan['status']]; ?></span></p>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Ubah status</h3>

    <div class="card-tools">
      <button
        type="button"
        class="btn btn-tool"
        data-lte-toggle="card-collapse"
        aria-label="Collapse card"
      >
        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
      </button>
    </div>
  </div>
  <!-- /.card-header -->
  <div class="card-body">
<?php 
if(count($boleh)>0){ 
?>
<form method="post" action="./?page=detail-pesanan&id=<?=$id;?>">
  <select name="tstatus" id="pilihStatus" class="form-select mb-2">
<?php
foreach ($boleh as $b) {
  echo "<option value='$b'>$namastatus[$b]</option>";
}
?>
  </select>
  <input type="submit" name="cstatus" value="Simpan" class="btn btn-primary w-100">
</form>
<?php 
}else{ 
?>
<p class="mb-0 text-secondary">Pesanan ini sudah final</p>
<?php 
}
?>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Pembayaran</h3>

    <div class="card-tools">
      <button
        type="button"
        class="btn btn-tool"
        data-lte-toggle="card-collapse"
        aria-label="Collapse card"
      >
        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
      </button>
    </div>
  </div>
  <!-- /.card-header -->
  <div class="card-body">
<?php
foreach($bayar as $b) {
  if($b['metode'] == 'tunai') {
    $metode = "Tunai (bayar di tempat)";
  }else{
    $metode = "Transfer / e-wallet";
  }

  echo "<p class='mb-1'>$metode &middot; Rp ".number_format($b['jumlah'], 0, ',', '.')."</p>";
  echo "<p class='mb-1'>Status: <b>$b[status]</b></p>";

  if($b['bukti_bayar'] != "") {
    echo "<a href='../assets/uploads/bukti_bayar/" . $b['bukti_bayar'] . "' target='_blank'>Lihat bukti</a>";
  }
}
echo "<div class='mt-2'><a href='./?page=pembayaran'>Ke halaman pembayaran</a></div>";
?>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->
</div>
</div>

          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
