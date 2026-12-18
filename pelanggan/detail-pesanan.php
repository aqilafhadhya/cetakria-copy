<script>
  function konfirmasi(id) {

    if(confirm("Batalkan pesanan ini?")==true){
      window.location.assign("./?page=batal-pesanan&id="+id);
    }
  }
</script>

<?php
$id = (int)($_GET['id'] ?? 0);
$id_user_login = (int)$_SESSION['id'];
$q = $db->sql("select * from pesanan where id_pesanan=$id and id=$id_user_login");
if(empty($q)){
  echo "<script>alert('Pesanan tidak ditemukan');window.location.assign('./');</script>";
  exit;
}
$ps=$q[0];

$item=$db->sql("select i.*, l.nama_layanan, j.nama_layanan as nama_jilid from pesanan_item i join layanan l on l.id_layanan=i.id_layanan left join layanan j on j.id_layanan=i.id_jilid where i.id_pesanan=$id order by i.id_item");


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
                <h1 class="mb-0 fs-3">Pesanan <?=$ps['kode_pesanan'];?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pesanan <?=$ps['kode_pesanan'];?></li>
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
if($ps['status']=='siap'){
  echo "<div class='alert alert-success'><b>Pesanan siap diambil.</b> Sebutkan kode ini di toko:
  <span class='fs-4 fw-bold ms-2'>$ps[kode_pesanan]</span></div>";
}
?>
<div class="row">
<div class="col-lg-8">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Dokumen</h3>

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
  <tr><th>File</th><th>Cetak</th><th>Jilid</th><th>Subtotal</th></tr>
<?php

foreach ($item as $i) {
  if($i['nama_file']!=""){
    $buka="<a href='../assets/uploads/dokumen/" . $i['nama_file'] . "' target='_blank' class='small ms-1'>buka</a>";
  }else{
    $buka="<small class='text-secondary'>(file sudah dihapus)</small>";
  }
  
  if($i['sisi'] == 2) {
    $sisi = "Bolak-balik";
  }else{
    $sisi = "Satu sisi";
  }

  if(empty($i['nama_jilid'])) {
    $jilid = "-";
  }else{
    $jilid = $i['nama_jilid'];
  }

  echo"<tr><td>{$i['nama_asli']} $buka</td>
  <td>$i[nama_layanan]<br><small>$sisi, $i[jumlah_halaman] hlm &times; $i[rangkap]</small></td><td>$jilid</td><td>Rp ".number_format($i['subtotal'],0,',','.')."</td></tr>";
}

?>
  <tr><th colspan="3" class="text-end">Total</th><th>Rp <?=number_format($ps['total_harga'],0,',','.');?></th></tr>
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
    <h3 class="card-title">Status</h3>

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
$tanggal_pesan = new DateTime($ps['created_at']);
$hasil_tanggal_pesan = $tanggal_pesan->format('d/m/Y H:i');

if(empty($ps['tenggat'])) {
    $hasil_tenggat = "-";
} else {
    $tanggal_tenggat = new DateTime($ps['tenggat']);
    $hasil_tenggat = $tanggal_tenggat->format('d/m/Y H:i');
}
?>

<p class="mb-1"><span class="badge text-bg-<?=$warnastatus[$ps['status']]; ?>"><?=$namastatus[$ps['status']]; ?></span></p>
<p class="mb-1"><b>Dipesan:</b> <?=$hasil_tanggal_pesan; ?></p>
<p class="mb-2"><b>Dibutuhkan:</b> <?=$hasil_tenggat; ?></p>
<?php

foreach ($bayar as $b) {
  $metode=($b['metode']=='tunai') ? "Tunai di toko" : "Transfer";
  echo"<p class='mb-1'><b>Pembayaran:</b> $metode ($b[status])</p>";
}

if($ps['status']=='menunggu_pembayaran'){
  echo"<a href='./?page=pembayaran' class='btn btn-primary btn-sm'>Bayar</a>
  <a href='javascript:konfirmasi($id)' class='btn btn-outline-danger btn-sm'>Batalkan</a>";
}

?>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Linimasa</h3>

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
    $keterangan = "";
  }else{
    $keterangan = "<div class='small mt-1'>".$h['keterangan']."</div>";
  }

  $tanggal = new DateTime($h['created_at']);
  $tanggal_riwayat = $tanggal->format('d/m/Y H:i');

  echo "<li class='list-group-item'><span class='badge text-bg-".$warnastatus[$h['status']]."'>".$namastatus[$h['status']]."</span><small class='text-secondary ms-2'>$tanggal_riwayat</small>$keterangan</li>";
}
?>

</ul>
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
