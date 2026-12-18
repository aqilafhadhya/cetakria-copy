<?php
$menunggu=$db->countWhere("pesanan",['id'=>$idu,'status'=>'menunggu_pembayaran']);
$proses=$db->countWhere("pesanan",['id'=>$idu,'status'=>'antrean'])+$db->countWhere("pesanan",['id'=>$idu,'status'=>'diproses']);
$siap=$db->countWhere("pesanan",['id'=>$idu,'status'=>'siap']);

$daftar=$db->sql("select * from pesanan where id=$idu and status not in ('selesai','dibatalkan') order by created_at desc");
$harga=$db->sql("select * from layanan where aktif=1 order by jenis, harga");
$toko=$db->get("pengaturan",['id_pengaturan'=>1]);

?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Halo, <?=$_SESSION['nama'];?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Halo, <?=$_SESSION['nama'];?></li>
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
<?php
if($menunggu>0){
  echo "<div class='alert alert-warning'>$menunggu pesanan menunggu pembayaran. <a href='./?page=pembayaran' class='alert-link'>Bayar sekarang</a></div>";
}
?>
<div class="row">
<?php
$kotak=[
  ['Menunggu Pembayaran',$menunggu,'background-color: #8c0f06; color: #fdf6ea;', 'bi-wallet2'],
  ['Antrean / Diproses',$proses,'background-color: #7c9cbe; color: #ffffff;', 'bi-printer'],
  ['Siap Diambil',$siap,'background-color: #560D07; color: #fdf6ea;', 'bi-bag-check']
];
foreach ($kotak as $k) {
  echo "<div class='col-lg-4 col-6'>
          <div class='small-box shadow-sm' style='$k[2]'>
            <div class='inner'>
              <h3>$k[1]</h3>
              <p>$k[0]</p>
            </div>
            <div class='small-box-icon' style='color: rgba(255, 255, 255, 0.2);'>
                <i class='bi $k[3]'></i>
            </div>
          </div>
        </div>";
}
?>

</div>
<div class="row">
<div class="col-lg-8">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Pesanan aktif</h3>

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
  <div class="card-body table-responsive">
<a href="./?page=buat-pesanan" class="btn text-white mb-3" style="background-color: #8c0f06; border-color: #8c0f06;">Buat Pesanan</a>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Kode</th><th>Total</th><th>Status</th><th>Opsi</th></tr>
<?php

$a=0;
foreach ($daftar as $d) {
  $a++;
  echo"<tr><td>$a</td><td>$d[kode_pesanan]<br><small class='text-secondary'>".date('d/m/Y H:i',strtotime($d['created_at']))."</small></td>
  <td>Rp ".number_format($d['total_harga'],0,',','.')."</td>
  <td><span class='badge text-bg-".$warnastatus[$d['status']]."'>".$namastatus[$d['status']]."</span></td>
  <td><a href='./?page=detail-pesanan&id=$d[id_pesanan]' class='btn btn-primary btn-sm'>Detail</a></td></tr>";
}

if($a==0){
  echo"<tr><td colspan=5 align=center>Belum ada pesanan aktif.</td></tr>";
}

?>
</table>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->
</div>
<div class="col-lg-4">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title"><?=$toko['nama_toko'];?></h3>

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
<p class="mb-1">
<?php
if($toko['status_buka']){
  echo "<span class='badge text-bg-success'>Buka</span>";
}else{
  echo "<span class='badge text-bg-danger'>Tutup</span>";
}
?>
<?=substr($toko['jam_buka'],0,5);?> - <?=substr($toko['jam_tutup'],0,5);?></p>
<p class="mb-0 text-secondary"><?=$toko['alamat'];?></p>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Daftar harga</h3>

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
<table class="table mb-0">
<?php

foreach ($harga as $h) {
  echo"<tr><td>$h[nama_layanan]</td><td align=right>Rp ".number_format($h['harga'],0,',','.')." / $h[satuan]</td></tr>";
}

?>
</table>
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