<?php
$toko = $db->get("pengaturan", ['id_pengaturan' => 1]);
$id_user = (int)$_SESSION['id'];

if (isset($_POST['cbukti'])) {
  $idp = (int)$_POST['id_pembayaran'];
  $r = $db->sql("select pb.*, p.status as st from pembayaran pb
    join pesanan p on p.id_pesanan=pb.id_pesanan
    where pb.id_pembayaran=$idp and p.id=$id_user");

  $tfile = $_FILES['tbukti'];
  $namafile = basename($tfile['name']);
  $ext = strtolower(pathinfo($namafile, PATHINFO_EXTENSION));
  $ukuran = $tfile['size'] / 1024; // KB

  $error = "";
  if (!$r) {
    $error = "Pembayaran tidak ditemukan";
  } else if ($r[0]['metode'] == 'tunai' || $r[0]['st'] != 'menunggu_pembayaran' || !in_array($r[0]['status'], ['menunggu', 'ditolak'])) {
    $error = "Pembayaran ini tidak bisa diubah lagi";
  } else if ($tfile['error'] != 0) {
    $error = "File belum dipilih atau gagal diunggah";
  } else if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
    $error = "Bukti harus berupa file jpg, png, atau pdf";
  } else if ($ukuran > 5120) {
    $error = "Ukuran file maksimal 5 MB";
  } else if (!in_array(mime_content_type($tfile['tmp_name']), ['image/jpeg', 'image/png', 'application/pdf'])) {
    $error = "Isi file tidak sesuai dengan ekstensinya";
  }

  if ($error == "") {
    $nama = bin2hex(random_bytes(16)) . "." . $ext;
    move_uploaded_file($tfile['tmp_name'], "../assets/uploads/bukti_bayar/$nama");

    // hapus bukti lama
    if ($r[0]['bukti_bayar'] != "") {
      $lama = "../assets/uploads/bukti_bayar/" . basename($r[0]['bukti_bayar']);
      if (is_file($lama)) {
        unlink($lama);
      }
    }
    $db->save("pembayaran", ['bukti_bayar' => $nama, 'status' => 'menunggu'], ['id_pembayaran' => $idp]);
    $db->insert("riwayat_status", ['id_pesanan' => $r[0]['id_pesanan'], 'status' => 'bukti_diunggah']);
    echo "<script>alert('Bukti pembayaran terkirim. Menunggu verifikasi toko');window.location.assign('./?page=pembayaran');</script>";
  } else {
    echo "<script>alert('$error');window.location.assign('./?page=pembayaran');</script>";
  }
}

$data = $db->sql("select pb.*, p.kode_pesanan, p.status as st, p.created_at as tgl_pesanan 
  from pembayaran pb join pesanan p on p.id_pesanan=pb.id_pesanan
  where p.id=$id_user and p.status<>'dibatalkan' order by pb.id_pembayaran desc limit 50");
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
    <h3 class="card-title">Tujuan pembayaran</h3>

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
<p class="fs-5 mb-1"><?php
if($toko['rekening']!=""){
  echo htmlspecialchars($toko['rekening']);
}else{
  echo "Hubungi toko untuk info rekening.";
}
?></p>
<p class="text-secondary mb-0">Transfer sesuai total pesanan, lalu unggah foto atau screenshot bukti transfer di bawah ini (JPG, PNG, atau PDF, maks. 5 MB).</p>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Daftar pembayaran</h3>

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
  <tr><th>No</th><th>Pesanan</th><th>Jumlah</th><th>Status</th><th>Bukti</th></tr>
<?php

$a=0;
foreach ($data as $d) {
  $a++;
  $adabukti=($d['bukti_bayar']!="");
  $bisa=($d['metode']!='tunai' && $d['st']=='menunggu_pembayaran' && in_array($d['status'],['menunggu','ditolak']));

  if($d['status']=='diterima'){
    $status="<span class='badge text-bg-success'>Lunas</span>";
  }else if($d['status']=='ditolak'){
    $status="<span class='badge text-bg-danger'>Ditolak, unggah ulang</span>";
  }else if($d['metode']=='tunai'){
    $status="<span class='badge text-bg-secondary'>Bayar di tempat</span>";
  }else if($adabukti){
    $status="<span class='badge text-bg-warning'>Menunggu verifikasi</span>";
  }else{
    $status="<span class='badge text-bg-secondary'>Belum dibayar</span>";
  }

  $bukti="";
  if($adabukti){
    $bukti="<a href='../assets/uploads/bukti_bayar/" . $d['bukti_bayar'] . "' target='_blank'>Lihat bukti</a>";
  }
  if($bisa){
    $tombol=($adabukti) ? "Ganti" : "Kirim";
    $bukti.="<form method='post' action='./?page=pembayaran' enctype='multipart/form-data' class='d-flex gap-1 mt-1'>
    <input type='hidden' name='id_pembayaran' value='$d[id_pembayaran]'>
    <input type='file' name='tbukti' class='form-control form-control-sm' accept='.jpg,.jpeg,.png,.pdf' required>
    <input type='submit' name='cbukti' value='$tombol' class='btn btn-primary btn-sm'></form>";
  }

  $tanggal = new DateTime($d['tgl_pesanan']);
  $tanggal_pesanan = $tanggal->format('d/m/Y H:i');

  echo "<tr><td>$a</td><td><a href='./?page=detail-pesanan&id={$d['id_pesanan']}'>{$d['kode_pesanan']}</a><br>
  <small class='text-secondary'>$tanggal_pesanan</small></td>
  <td>Rp " . number_format($d['jumlah'], 0, ',', '.') . "</td><td>$status</td><td>$bukti</td></tr>";
}

if($a==0){
  echo"<tr><td colspan=5 align=center>Belum ada pembayaran.</td></tr>";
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
