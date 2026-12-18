<?php
if (isset($_POST['tcari'])) {
  $tcari=$_POST['tcari'];
} else {
  $tcari='';
}

if (isset($_POST['ttanggal'])) {
  $ttanggal=$_POST['ttanggal'];
} else {
  $ttanggal='';
}

$kondisi="1";
if(!empty($tcari)){
  $cari=$tcari;
  $kondisi.=" and (u.nama like '%".$cari."%'  or p.kode_pesanan like '%".$cari."%'  or i.nama_asli like '%".$cari."%')";
}
if(!empty($ttanggal)){
  $kondisi.=" and date(p.created_at)='".$ttanggal."'";
}

$data=$db->sql("select i.id_item, i.nama_asli, i.nama_file, p.id_pesanan, p.kode_pesanan, p.status, p.created_at, u.nama
  from pesanan_item i
  join pesanan p on p.id_pesanan=i.id_pesanan
  join users u on u.id=p.id
  where $kondisi order by p.created_at desc, i.id_item limit 200");
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Arsip Dokumen</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Arsip Dokumen</li>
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
    <h3 class="card-title">Data Dokumen</h3>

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
<form method="post" action="./?page=arsip">
<table>
  <tr><td>
    <input type="text" name="tcari" class="form-control" placeholder="masukkan teks"
    value="<?=$tcari;?>">
  </td><td>
   <input type="date" name="ttanggal" class="form-control" value="<?=$ttanggal;?>">
  </td><td>
    <input type="submit" name="ccari" value="Cari" class="btn btn-success" style="background-color: #8c0f06; border-color: #8c0f06;">
  </td></tr>
</table>
</form>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Tanggal</th><th>Pesanan</th><th>Pelanggan</th><th>File</th><th>Status</th><th>Opsi</th></tr>

<?php

$a=0;
foreach ($data as $d) {
  $a++;
  if($d['nama_file']!=""){
    $opsi="<a href='../assets/uploads/dokumen/" . $d['nama_file'] . "' target='_blank' class='btn btn-outline-primary btn-sm'>Buka</a>
    <a href='../assets/uploads/dokumen/" . $d['nama_file'] . "' download='" . $d['nama_asli'] . "' class='btn btn-outline-secondary btn-sm'>Unduh</a>
    <a href='./?page=hapus-arsip&nama_file=".$d['nama_file']."' class='btn btn-outline-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus file ini?')\">Hapus</a>";
  }else{
    $opsi="<small class='text-secondary'>sudah dihapus</small>";
  }

$tanggal = new DateTime($d['created_at']);
$tanggal_pesanan = $tanggal->format('d/m/Y H:i');

echo "<tr><td>$a</td><td>$tanggal_pesanan</td><td><a href='./?page=detail-pesanan&id=$d[id_pesanan]'>$d[kode_pesanan]</a></td><td>$d[nama]</td><td>$d[nama_asli]</td><td><span class='badge text-bg-".$warnastatus[$d['status']]."'>".$namastatus[$d['status']]."</span></td><td>$opsi</td></tr>";;
}

if($a==0){
  echo"<tr><td colspan=7 align=center>
  Tidak ditemukan dokumen.</td></tr>";
}else{
  echo"<tr><td colspan=7 align=center>
  Ditemukan <font color=green>$a</font> data.</td></tr>";
}

?>
</table>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->
<!--begin::Card-->

<!--end::Card-->

          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
