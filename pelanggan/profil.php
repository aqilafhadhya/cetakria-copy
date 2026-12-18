<?php
if(isset($_POST['csimpan'])){
  $tnama=$_POST['tnama'];

  if($tnama==""){
    echo "<script>alert('Nama wajib diisi (maksimal 100 karakter)');</script>";
  }else{
    $db->save("users",['nama'=>$tnama],['id'=>$idu]);
    $_SESSION['nama']=$tnama;
    echo "<script>alert('Nama diperbarui');window.location.assign('./?page=profil');</script>";
  }
}

if(isset($_POST['cpass'])){
  $tlama=$_POST['tlama'];
  $tbaru=$_POST['tbaru'];

  if($db->countWhere("users",['id'=>$idu,'password'=>md5($tlama)])==0){
    $pesan="Password lama salah";
  }else{
    $db->save("users",['password'=>md5($tbaru)],['id'=>$idu]);
    $pesan="Password diganti";
  }
  echo "<script>alert('$pesan');window.location.assign('./?page=profil');</script>";
}

$u=$db->get("users",['id'=>$idu]);
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Profil</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil</li>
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
<div class="col-lg-6">
<!--begin::Card-->
<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title">Data diri</h3>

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
<form method="post" action="./?page=profil">
  <table>
    <tr><td>Username</td><td>
      <input type="text" class="form-control" value="<?=$u['username'];?>" disabled>
    </td></tr>
    <tr><td>Nama lengkap</td><td>
      <input type="text" name="tnama" class="form-control" maxlength="100" value="<?=$u['nama'];?>" required>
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
<div class="col-lg-6">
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
<form method="post" action="./?page=profil">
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
