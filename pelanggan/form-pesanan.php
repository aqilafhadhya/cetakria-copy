<?php
$toko=$db->get("pengaturan",['id_pengaturan'=>1]);
$cetak=$db->sql("select * from layanan where aktif=1 and jenis='cetak' order by harga");
$jilid=$db->sql("select * from layanan where aktif=1 and jenis='jilid' order by harga");

$cmap=[];
foreach ($cetak as $l) {
  $cmap[$l['id_layanan']]=$l;
}
$jmap=[];
foreach ($jilid as $l) {
  $jmap[$l['id_layanan']]=$l;
}

// jenis file yang boleh diunggah
$extboleh=['pdf','doc','docx','jpg','jpeg','png'];
$mimeboleh=['application/pdf','image/jpeg','image/png','application/msword','application/vnd.ms-office',
  'application/x-ole-storage','application/CDFV2','application/zip','application/octet-stream',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

if(isset($_POST['cpesan'])){
  $tmetode=$_POST['tmetode'];
  $ttenggat=$_POST['ttenggat'];
  
  if(isset($_FILES['tfile']['name'])) {
    $jmlfile = count($_FILES['tfile']['name']);
  }else{
    $jmlfile = 0;
  }

  $error="";
  $tersimpan=[];
  $rows=[];
  $total=0;
  $tenggat=null;

  if(!$toko['status_buka']){
    $error="Toko sedang tutup, pesanan baru belum bisa dibuat";
  }else if($jmlfile==0){
    $error="Pilih minimal satu file";
  }else if($jmlfile>10){
    $error="Maksimal 10 file dalam satu pesanan";
  }else if(!in_array($tmetode,['transfer','tunai'])){
    $error="Pilih metode pembayaran";
  }else if(!empty($ttenggat)){
    $t=strtotime(str_replace('T',' ',$ttenggat));
    if($t===false){
      $error="Tanggal tenggat tidak valid";
    }else{
      $tenggat=date('Y-m-d H:i:s',$t);
    }
  }

  for($i=0;$i<$jmlfile && $error=="";$i++){
    $namafile=basename($_FILES['tfile']['name'][$i]);
    $tmp=$_FILES['tfile']['tmp_name'][$i];
    $err=$_FILES['tfile']['error'][$i];
    $ukuran=$_FILES['tfile']['size'][$i]/1024; // KB
    $ext=strtolower(pathinfo($namafile,PATHINFO_EXTENSION));

    $tlayanan=(int)$_POST['tlayanan'][$i];
    $tsisi=($_POST['tsisi'][$i]=='2') ? '2' : '1';
    $thal=(int)$_POST['thalaman'][$i];
    $trgk=(int)$_POST['trangkap'][$i];
    $tjilid=(int)$_POST['tjilid'][$i];
    $tcatatan=substr(trim($_POST['tcatatan'][$i]),0,255);

    if($err!=0){
      $error="File belum dipilih atau gagal diunggah (maks. 20 MB)";
    }else if(!in_array($ext,$extboleh)){
      $error="Jenis file tidak diizinkan (pdf, doc, docx, jpg, png)";
    }else if($ukuran>20480){
      $error="Ukuran file maksimal 20 MB";
    }else if(!in_array(mime_content_type($tmp),$mimeboleh)){
      $error="Isi file tidak sesuai dengan ekstensinya";
    }else if(!isset($cmap[$tlayanan])){
      $error="Jenis cetak tidak valid";
    }else if($thal<1 || $thal>5000 || $trgk<1 || $trgk>500){
      $error="Jumlah halaman (1-5000) atau rangkap (1-500) tidak valid";
    }else if($tjilid>0 && !isset($jmap[$tjilid])){
      $error="Jenis jilid tidak valid";
    }else{
    $folder = __DIR__ . "/../assets/uploads/dokumen/";
        if (is_dir(__DIR__ . "/../assets/uploads")) {
          $folder = __DIR__ . "/../assets/uploads/dokumen/";
        } else {
          $folder = __DIR__ . "/../../assets/uploads/dokumen/";
        }

        if (!is_dir($folder)) {
          mkdir($folder, 0777, true);
        }

        $nama = bin2hex(random_bytes(16)) . "." . $ext;
        if (!move_uploaded_file($tmp, $folder . $nama)) {
          $error = "Gagal menyimpan file ke: " . $folder;
        }

      $hcetak=$cmap[$tlayanan]['harga']*$thal*$trgk;
      $hjilid=($tjilid>0) ? $jmap[$tjilid]['harga']*$trgk : 0;
      $total+=$hcetak+$hjilid;
      $rows[]=[
        'nama_asli'=>substr($namafile,0,255),
        'nama_file'=>$nama,
        'id_layanan'=>$tlayanan,
        'id_jilid'=>($tjilid>0) ? $tjilid : null,
        'sisi'=>$tsisi,
        'jumlah_halaman'=>$thal,
        'rangkap'=>$trgk,
        'harga_cetak'=>$hcetak,
        'harga_jilid'=>$hjilid,
        'subtotal'=>$hcetak+$hjilid,
        'catatan'=>$tcatatan
      ];
    }
  }

  if($error==""){
    do{
      $kode="CTK-".date('ymd')."-".rand(1000,9999);
    }while($db->countWhere("pesanan",['kode_pesanan'=>$kode])>0);

    $status=($tmetode=='tunai') ? 'antrean' : 'menunggu_pembayaran';
    $db->insert("pesanan",[
      'kode_pesanan'=>$kode,
      'id'=>$idu,
      'total_harga'=>$total,
      'status'=>$status,
      'tenggat'=>$tenggat
    ]);
    $ps=$db->get("pesanan",['kode_pesanan'=>$kode]);

    if(!$ps){
      $error="Pesanan gagal disimpan, coba lagi";
    }else{
      foreach ($rows as $row) {
        $row['id_pesanan']=$ps['id_pesanan'];
        $db->insert("pesanan_item",$row);
      }
      $db->insert("pembayaran",[
        'id_pesanan'=>$ps['id_pesanan'],
        'metode'=>$tmetode,
        'jumlah'=>$total,
        'status'=>'menunggu'
      ]);
      $db->insert("riwayat_status",['id_pesanan'=>$ps['id_pesanan'],'status'=>$status,'keterangan'=>'Pesanan dibuat']);

      if($tmetode=='tunai'){
        echo "<script>alert('Pesanan $kode dibuat. Bayar tunai saat mengambil pesanan.');window.location.assign('./?page=detail-pesanan&id=$ps[id_pesanan]');</script>";
      }else{
        echo "<script>alert('Pesanan $kode dibuat. Silakan bayar dan unggah bukti pembayaran.');window.location.assign('./?page=pembayaran');</script>";
      }
    }
  }

  if($error!=""){
    foreach ($tersimpan as $t) {
      unlink("../assets/uploads/dokumen/$t");
    }
    echo "<script>alert('$error');</script>";
  }
}


$awal=[];
if (isset($_GET['ulang'])) {
  $ulang = (int)$_GET['ulang'];
} else {
  $ulang = 0;
}

if($ulang>0){
  $lama=$db->sql("select i.* from pesanan_item i join pesanan p on p.id_pesanan=i.id_pesanan
    where p.id_pesanan=$ulang and p.id=$idu order by i.id_item");
  foreach ($lama as $x) {
    $awal[]=['layanan'=>$x['id_layanan'],'sisi'=>$x['sisi'],'halaman'=>$x['jumlah_halaman'],
      'rangkap'=>$x['rangkap'],'jilid'=>($x['id_jilid'] ? $x['id_jilid'] : 0),'catatan'=>$x['catatan']];
  }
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
                <h1 class="mb-0 fs-3">Buat Pesanan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buat Pesanan</li>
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

<?php if(!$toko['status_buka']){ ?>
<div class="alert alert-warning">Toko sedang tutup, pesanan baru belum bisa dibuat.</div>
<?php }else if(count($cetak)==0){ ?>
<div class="alert alert-warning">Belum ada layanan cetak yang tersedia.</div>
<?php }else{ ?>
<form method="post" action="./?page=buat-pesanan" enctype="multipart/form-data">
  <div id="daftarItem"></div>
  <button type="button" class="btn btn-outline-primary mb-3" id="tambahItem">+ Tambah file</button>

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
<table>
  <tr><td>Metode</td><td>
    <select name="tmetode" class="form-control">
      <option value="transfer">Transfer / e-wallet (unggah bukti)</option>
      <option value="tunai">Tunai saat mengambil</option>
    </select>
  </td></tr>
  <tr><td>Dibutuhkan paling lambat</td><td>
    <input type="datetime-local" name="ttenggat" class="form-control">
  </td></tr>
  <tr><td>Perkiraan total</td><td>
    <b class="fs-4" id="total">Rp 0</b>
  </td></tr>
  <tr><td></td><td>
    <input type="submit" name="cpesan" value="Kirim Pesanan" class="btn btn-primary" style="background-color: #8c0f06; border-color: #8c0f06;">
  </td></tr>
</table>
<p class="text-secondary small mt-3 mb-0">
  Harga akhir dihitung ulang oleh sistem. Pesanan diambil sendiri di toko.
  Pastikan jumlah halaman sesuai dengan file yang diunggah.
</p>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

</form>

<template id="tplItem">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title"><span class="judul">File</span> <button type="button" class="btn btn-outline-danger btn-sm ms-2 hapus">Hapus</button></h3>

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
<div class="item">
<table>
  <tr><td>File</td><td>
    <input type="file" name="tfile[]" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
    <small class="text-secondary">PDF, Word, JPG, PNG (maks. 20 MB). PDF paling aman, tata letak Word bisa bergeser.</small>
  </td></tr>
  <tr><td>Jenis cetak</td><td>
    <select name="tlayanan[]" class="form-control">
<?php
foreach ($cetak as $l) {
  echo "<option value='$l[id_layanan]' data-harga='$l[harga]'>".htmlspecialchars($l['nama_layanan'])." (Rp ".number_format($l['harga'],0,',','.')."/hlm)</option>";
}
?>
    </select>
  </td></tr>
  <tr><td>Sisi</td><td>
    <select name="tsisi[]" class="form-control">
      <option value="1">Satu sisi</option>
      <option value="2">Bolak-balik</option>
    </select>
  </td></tr>
  <tr><td>Jumlah halaman</td><td>
    <input type="number" name="thalaman[]" class="form-control" min="1" max="5000" value="1" required>
  </td></tr>
  <tr><td>Rangkap</td><td>
    <input type="number" name="trangkap[]" class="form-control" min="1" max="500" value="1" required>
  </td></tr>
  <tr><td>Jilid</td><td>
    <select name="tjilid[]" class="form-control">
      <option value="0" data-harga="0">Tanpa jilid</option>
<?php
foreach ($jilid as $l) {
  echo "<option value='$l[id_layanan]' data-harga='$l[harga]'>".htmlspecialchars($l['nama_layanan'])." (+Rp ".number_format($l['harga'],0,',','.')."/rangkap)</option>";
}
?>
    </select>
  </td></tr>
  <tr><td>Catatan</td><td>
    <input type="text" name="tcatatan[]" class="form-control" maxlength="255" placeholder="Opsional">
  </td></tr>
  <tr><td></td><td>Subtotal: <b class="sub">Rp 0</b></td></tr>
</table>
</div>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

</template>

<script>
  var daftar=document.getElementById('daftarItem');
  var tpl=document.getElementById('tplItem');
  var awal=<?=json_encode($awal,JSON_HEX_TAG|JSON_HEX_AMP);?>;

  function rp(n){
    return 'Rp '+n.toLocaleString('id-ID');
  }

  function hitung(){
    var total=0;
    daftar.querySelectorAll('.item').forEach(function(it,i){
      var card=it.closest('.card');
      card.querySelector('.judul').textContent='File '+(i+1);
      var l=it.querySelector('[name="tlayanan[]"]');
      var j=it.querySelector('[name="tjilid[]"]');
      var h=parseInt(it.querySelector('[name="thalaman[]"]').value)||0;
      var r=parseInt(it.querySelector('[name="trangkap[]"]').value)||0;
      var sub=(parseInt(l.selectedOptions[0].dataset.harga)||0)*h*r+(parseInt(j.selectedOptions[0].dataset.harga)||0)*r;
      it.querySelector('.sub').textContent=rp(sub);
      total+=sub;
    });
    document.getElementById('total').textContent=rp(total);
  }

  function tambah(v){
    var el=tpl.content.firstElementChild.cloneNode(true);
    if(v){
      el.querySelector('[name="tlayanan[]"]').value=v.layanan;
      el.querySelector('[name="tsisi[]"]').value=v.sisi;
      el.querySelector('[name="thalaman[]"]').value=v.halaman;
      el.querySelector('[name="trangkap[]"]').value=v.rangkap;
      el.querySelector('[name="tjilid[]"]').value=v.jilid;
      el.querySelector('[name="tcatatan[]"]').value=v.catatan||'';
    }
    daftar.appendChild(el);
    hitung();
  }

  document.getElementById('tambahItem').onclick=function(){
    if(daftar.children.length>=10){
      alert('Maksimal 10 file per pesanan');
      return;
    }
    tambah();
  };
  daftar.addEventListener('input',hitung);
  daftar.addEventListener('change',hitung);
  daftar.addEventListener('click',function(ev){
    if(ev.target.classList.contains('hapus')){
      if(daftar.children.length>1){
        ev.target.closest('.card').remove();
        hitung();
      }else{
        alert('Minimal satu file');
      }
    }
  });

  if(awal.length){
    awal.forEach(tambah);
  }else{
    tambah();
  }
</script>
<?php } ?>

          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
