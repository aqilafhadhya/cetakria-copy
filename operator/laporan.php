<?php
$tbulan=$_POST['tbulan'];
if(empty($tbulan)){
  $tbulan=date('Y-m');
}

$harian=$db->sql("select date(created_at) as tgl, count(*) as jumlah_transaksi, sum(jumlah) as total
  from pembayaran where status='diterima' and date_format(created_at,'%Y-%m')='$tbulan' group by date(created_at) order by tgl");
$jmlpesanan=$db->sql("select count(*) as n from pesanan where status<>'dibatalkan' and date_format(created_at,'%Y-%m')='$tbulan'");
$terlaris=$db->sql("select l.nama_layanan, sum(i.jumlah_halaman*i.rangkap) as lembar, sum(i.subtotal) as omzet from pesanan_item i join pesanan p on p.id_pesanan=i.id_pesanan join layanan l on l.id_layanan=i.id_layanan where not p.status='dibatalkan' and date_format(p.created_at,'%Y-%m')='$tbulan' group by l.id_layanan, l.nama_layanan order by lembar desc");

$totalbulan=0;
foreach ($harian as $h) {
  $totalbulan+=$h['total'];
}
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Laporan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Laporan</li>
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
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title fw-semibold" style="color: #560D07;">Pilih bulan</h3>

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
<form method="post" action="./?page=laporan">
<table>
  <tr><td>
    <input type="month" name="tbulan" class="form-control" value="<?=$tbulan;?>">
  </td><td>
    <input type="submit" name="ctampil" value="Tampilkan" class="btn text-white" style="background-color: #8c0f06; border-color: #8c0f06;">
  </td><td>
    <input type="button" value="Cetak" class="btn btn-secondary" onclick="window.print()">
  </td></tr>
</table>
</form>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

<div class="row">
  <div class="col-md-6">
    <div class="small-box shadow-sm" style="background-color: #560D07; color: #fdf6ea;">
      <div class="inner">
        <h3>Rp <?=number_format($totalbulan,0,',','.');?>
        </h3>
        <p>Pendapatan <?=$tbulan;?></p>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="small-box style="color: rgba(253, 246, 234, 0.15);">
      <div class="inner">
        <h3>
          <?=$jmlpesanan[0]['n'];?>
        </h3>
        <p>Pesanan (tidak termasuk batal)</p>
      </div>
    </div>
  </div>
</div>
<div class="row">
<div class="col-lg-6">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Pendapatan per hari</h3>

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
<table class="table table-striped table-bordered table-hover">
  <tr><th>Tanggal</th><th>Transaksi</th><th>Pendapatan</th></tr>

<?php
foreach($harian as $h) {
  $tanggal = new DateTime($h['tgl']);
  $hasil_tanggal = $tanggal->format('d/m/Y');
  echo "<tr><td>$hasil_tanggal</td><td>$h[jumlah_transaksi]</td><td>Rp ".number_format($h['total'], 0, ',', '.')."</td></tr>";
}

if(count($harian)==0){
  echo"<tr><td colspan=3 align=center>Belum ada pendapatan.</td></tr>";
}else{
  echo"<tr><th colspan=2>Total</th><th>Rp ".number_format($totalbulan,0,',','.')."</th></tr>";
}

?>
</table>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->
</div>
<div class="col-lg-6">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Layanan terlaris</h3>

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
<table class="table table-striped table-bordered table-hover">
  <tr><th>Layanan</th><th>Lembar / buku</th><th>Nilai</th></tr>

<?php
foreach($terlaris as $t) {
  echo "<tr><td>$t[nama_layanan]</td><td>$t[lembar]</td><td>Rp ".number_format($t['omzet'], 0, ',', '.')."</td></tr>";
}

if(count($terlaris)==0){
  echo"<tr><td colspan=3 align=center>Belum ada data.</td></tr>";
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
