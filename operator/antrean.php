<?php
if (isset($_POST['tcari'])) {
  $tcari =$_POST['tcari'];
} else {
  $tcari = '';
}

if (isset($_GET['status'])) {
  $status =$_GET['status'];
} else {
  $status = 'aktif';
}

$pesanan=[
  'aktif'=>'Perlu Dikerjakan',
  'semua'=>'Semua',
  'menunggu_pembayaran'=>'Menunggu Pembayaran',
  'antrean'=>'Antrean',
  'diproses'=>'Diproses',
  'siap'=>'Siap Diambil',
  'selesai'=>'Selesai',
  'dibatalkan'=>'Dibatalkan'
];

if(!isset($pesanan[$status])){
  $status='aktif';
}

if($status=='aktif'){
  $kondisi="p.status in ('antrean','diproses')";
  $urut="isnull(p.tenggat) ASC , p.tenggat ASC, p.created_at ASC";
}else if($status=='semua'){
  $kondisi="1";
  $urut="p.created_at desc";
}else{
  $kondisi="p.status='$status'";
  $urut="p.created_at desc";
}

if(!empty($tcari)){
  $kondisi.=" and (p.kode_pesanan like '%".$tcari."%' or u.nama like '%".$tcari."%')";
}

$data=$db->sql("select p.*, u.nama,
  (select count(*) from pesanan_item i where i.id_pesanan=p.id_pesanan) as jml
  from pesanan p join users u on u.id=p.id
  where $kondisi order by $urut limit 200");
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Antrean Pesanan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Antrean Pesanan</li>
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
    <h3 class="card-title">Data Pesanan</h3>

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
<ul class="nav nav-pills mb-3">
<?php
foreach ($pesanan as $k=>$v) {
  if($status==$k){
    $style = "background-color: #8c0f06; color: #fdf6ea; font-weight: 600;";
    $aktif="active";
  }else{
    $style = "color: #560D07; font-weight: 500;";
    $aktif="";
  }

  echo "<li class='nav-item'><a class='nav-link py-1 $aktif' style='$style' href='./?page=antrean&status=$k'>$v</a></li>";
}
?>
</ul>
<form method="post" action="./?page=antrean&status=<?=$status;?>">
<table>
  <tr><td>
    <input type="text" name="tcari" class="form-control" placeholder="masukkan teks"
    value="<?=$tcari;?>">
  </td><td>
    <input type="submit" name="ccari" value="Cari" class="btn text-white" style="background-color: #8c0f06; border-color: #8c0f06;">
  </td></tr>
</table>
</form>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Kode</th><th>Pelanggan</th><th>File</th><th>Tenggat</th><th>Total</th><th>Status</th><th>Opsi</th></tr>
<?php

$a=0;
foreach($data as $d) {
    $a++;

    $telat= "";
    if(!empty($d['tenggat']) && in_array($d['status'], ['antrean', 'diproses'])) {
      $tanggal_tenggat= new DateTime($d['tenggat']);
      $tanggal_sekarang= new DateTime();

      if($tanggal_tenggat < $tanggal_sekarang) {
        $telat= "class='text-danger fw-bold'";
      }
    }

    if(empty($d['tenggat'])) {
      $tenggat= "-";
    }else{
      $tanggal= new DateTime($d['tenggat']);
      $tenggat= $tanggal->format('d/m/Y H:i');
    }

    echo "<tr>
            <td>$a</td>
            <td>$d[kode_pesanan]</td>
            <td>$d[nama]</td>
            <td>$d[jml]</td>
            <td $telat>$tenggat</td>
            <td>Rp ".number_format($d['total_harga'], 0, ',', '.')."</td>
            <td>
              <span class='badge text-bg-".$warnastatus[$d['status']]."'> ".$namastatus[$d['status']]."
              </span>
            </td>
            <td>
              <a href='./?page=detail-pesanan&id=$d[id_pesanan]'class='btn btn-primary btn-sm'>Detail</a>
            </td>
          </tr>";
}

if($a==0){
  echo"<tr><td colspan=8 align=center>
  Tidak ada pesanan.</td></tr>";
}else{
  echo"<tr><td colspan=8 align=center>
  Ditemukan <font color=green>$a</font> data.</td></tr>";
}

?>
</table>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
