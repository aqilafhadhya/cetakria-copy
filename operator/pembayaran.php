<?php
if(isset($_POST['cterima']) || isset($_POST['ctolak'])){
  $id_pembayaran=(int)$_POST['id_pembayaran'];
  $r=$db->sql("select pb.*, p.status as st from pembayaran pb
    join pesanan p on p.id_pesanan=pb.id_pesanan where pb.id_pembayaran=$id_pembayaran");

  if($r && $r[0]['status']=='menunggu'){
    $r=$r[0];
    if(isset($_POST['cterima'])){
      $db->save("pembayaran",['status'=>'diterima'],['id_pembayaran'=>$id_pembayaran]);
      $db->insert("riwayat_status",['id_pesanan'=>$r['id_pesanan'],'status'=>'pembayaran_diterima']);
      if($r['st']=='menunggu_pembayaran'){
        $db->save("pesanan",['status'=>'antrean'],['id_pesanan'=>$r['id_pesanan']]);
        $db->insert("riwayat_status",['id_pesanan'=>$r['id_pesanan'],'status'=>'antrean','keterangan'=>'Pembayaran diterima, masuk antrean']);
      }
      $pesan="Pembayaran diterima";
    }else{
      $talasan=trim($_POST['talasan']);
      if($talasan==""){
        $talasan="Bukti pembayaran tidak sesuai";
      }
      $db->save("pembayaran",['status'=>'ditolak'],['id_pembayaran'=>$id_pembayaran]);
      $db->insert("riwayat_status",['id_pesanan'=>$r['id_pesanan'],'status'=>'pembayaran_ditolak','keterangan'=>$talasan]);
      $pesan="Pembayaran ditolak, pelanggan diminta mengunggah ulang";
    }
  }else{
    $pesan="Pembayaran tidak ditemukan atau sudah diproses";
  }
  echo "<script>alert('$pesan');window.location.assign('./?page=pembayaran');</script>";
}

$tunggu=$db->sql("select pb.*, p.kode_pesanan, u.nama from pembayaran pb join pesanan p on p.id_pesanan=pb.id_pesanan join users u on u.id=p.id where pb.status='menunggu' and p.status not in ('dibatalkan','selesai') and (pb.metode='tunai' or pb.bukti_bayar<>'') order by pb.created_at");
$lalu=$db->sql("select pb.*, p.kode_pesanan, u.nama from pembayaran pb join pesanan p on p.id_pesanan=pb.id_pesanan
  join users u on u.id=p.id order by pb.id_pembayaran desc limit 30");
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pembayaran</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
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
    <h3 class="card-title">Perlu diverifikasi</h3>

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
  <tr><th>No</th><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Jumlah</th><th>Bukti</th><th>Opsi</th></tr>

<?php
$a=0;
foreach ($tunggu as $t) {
  $a++;
  if($t['metode'] == 'tunai') {
   $metode = "Tunai";
  }else{
   $metode = "Transfer / e-wallet";
  }

  if($t['bukti_bayar']!=""){
    $bukti="<a href='../assets/uploads/bukti_bayar/" . $t['bukti_bayar'] . "' target='_blank'>Lihat bukti</a>";
  }else{
    $bukti="-";
  }

  if($t['metode']=='tunai'){
    $opsi="<input type='submit' name='cterima' value='Uang diterima' class='btn btn-success btn-sm'>";
  }else{
    $opsi="<input type='submit' name='cterima' value='Terima' class='btn btn-success btn-sm'>
    <input type='text' name='talasan' class='form-control form-control-sm w-auto d-inline-block' placeholder='alasan tolak' maxlength='200'>
    <input type='submit' name='ctolak' value='Tolak' class='btn btn-outline-danger btn-sm'>";
  }

  echo"<tr><td>$a</td><td><a href='./?page=detail-pesanan&id=$t[id_pesanan]'>$t[kode_pesanan]</a></td>
  <td>$t[nama]</td><td>$metode</td>
  <td>Rp ".number_format($t['jumlah'],0,',','.')."</td><td>$bukti</td>
  <td><form method='post' action='./?page=pembayaran' class='d-flex gap-1 flex-wrap'>
  <input type='hidden' name='id_pembayaran' value='$t[id_pembayaran]'>$opsi</form></td></tr>";
}

if($a==0){
  echo"<tr><td colspan=7 align=center>Tidak ada pembayaran yang menunggu.</td></tr>";
}else{
  echo"<tr><td colspan=7 align=center>Ada <font color=green>$a</font> pembayaran yang perlu diverifikasi.</td></tr>";
}

?>
</table>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">30 pembayaran terakhir</h3>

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
  <tr><th>Tanggal</th><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Jumlah</th><th>Bukti</th><th>Status</th></tr>

<?php
foreach($lalu as $t) {
  if($t['metode'] == 'tunai') {
    $metode = "Tunai";
  }else{
    $metode = "Transfer / e-wallet";
  }
  if($t['bukti_bayar']!=""){
    $bukti="<a href='../assets/uploads/bukti_bayar/" . $t['bukti_bayar'] . "' target='_blank'>Lihat bukti</a>";
  }else{
    $bukti="-";
  }

  $tanggal = new DateTime($t['created_at']);
  $tanggal_pembayaran = $tanggal->format('d/m/Y H:i');

  echo "<tr><td>$tanggal_pembayaran</td><td><a href='./?page=detail-pesanan&id=$t[id_pesanan]'>$t[kode_pesanan]</a></td><td>$t[nama]</td><td>$metode</td><td>Rp ".number_format($t['jumlah'], 0, ',', '.')."</td><td>$bukti</td><td>$t[status]</td></tr>";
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
