<?php
if(isset($_POST['csimpan'])){
  $tnama=$_POST['tnama'];
  $talamat=$_POST['talamat'];
  $tbuka=$_POST['tbuka'];
  $ttutup=$_POST['ttutup'];
  $trekening=$_POST['trekening'];
  if($_POST['tstatus']=='0') {
    $tstatus=0;
  }else{
    $tstatus=1;
  }

  $error="";
  if($tnama=="" || $tbuka=="" || $ttutup==""){
    $error="Nama toko dan jam operasional wajib diisi";
  }

  if($error==""){
    $db->save("pengaturan",['nama_toko'=>$tnama,'alamat'=>$talamat,'jam_buka'=>$tbuka,'jam_tutup'=>$ttutup,'rekening'=>$trekening,'status_buka'=>$tstatus],['id_pengaturan'=>1]);
    echo "<script>alert('Pengaturan toko disimpan');window.location.assign('./?page=pengaturan');</script>";
  }else{
    echo "<script>alert('$error');</script>";
  }
}

if(isset($_POST['cpass'])){
  $idu=(int)$_SESSION['id'];
  $tlama=$_POST['tlama'];
  $tbaru=$_POST['tbaru'];

  if($db->countWhere("users",['id'=>$idu,'password'=>md5($tlama)])==0){
    $pesan="Password lama salah";
  }else{
    $db->save("users",['password'=>md5($tbaru)],['id'=>$idu]);
    $pesan="Password diganti";
  }
  echo "<script>alert('$pesan');window.location.assign('./?page=pengaturan');</script>";
}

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
                <h1 class="mb-0 fs-3">Pengaturan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaturan</li>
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
<div class="col-lg-7">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Pengaturan toko</h3>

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
<form method="post" action="./?page=pengaturan">
  <table>
    <tr><td>Nama toko</td><td>
      <input type="text" name="tnama" class="form-control" maxlength="100" value="<?=$toko['nama_toko'];?>" required>
    </td></tr>
    <tr><td>Alamat</td><td>
      <textarea name="talamat" class="form-control" rows="2"><?=$toko['alamat'];?></textarea>
    </td></tr>
    <tr><td>Jam buka</td><td>
      <input type="time" name="tbuka" class="form-control" value="<?=$toko['jam_buka'];?>" required>
    </td></tr>
    <tr><td>Jam tutup</td><td>
      <input type="time" name="ttutup" class="form-control" value="<?=$toko['jam_tutup'];?>" required>
    </td></tr>
    <tr><td>Rekening / e-wallet</td><td>
      <input type="text" name="trekening" class="form-control" maxlength="100" placeholder="Contoh: BCA 1234567890 a.n. Nama" value="<?=$toko['rekening'];?>">
    </td></tr>
    <tr><td>Status toko</td><td>
      <select name="tstatus" class="form-control">
        <option value="1" 
        <?php if($toko['status_buka']) echo "selected"; ?>>Buka (menerima pesanan)</option>
        <option value="0" <?php if(!$toko['status_buka']) echo "selected"; ?>>Tutup</option>
      </select>
    </td></tr>

    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary" style="background-color: #8c0f06; border-color: #8c0f06;">
    </td></tr>
  </table>
</form>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->
</div>
<div class="col-lg-5">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Ganti password</h3>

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
<form method="post" action="./?page=pengaturan">
  <table>
    <tr><td>Password lama</td><td>
      <input type="password" name="tlama" class="form-control" required>
    </td></tr>
    <tr><td>Password baru</td><td>
      <input type="password" name="tbaru" class="form-control" minlength="6" required>
    </td></tr>

    <tr><td></td><td>
      <input type="submit" name="cpass" value="Ganti" class="btn btn-primary" style="background-color: #8c0f06; border-color: #8c0f06;">
    </td></tr>
  </table>
</form>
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
