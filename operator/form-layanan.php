<?php
$id = 0;
if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
}

$data = [
  'nama_layanan' => '',
  'jenis'        => '',
  'harga'        => ''
];

if (!empty($id)) {
  $data = $db->get("layanan", ['id_layanan' => $id]);
}

if(isset($_POST['csimpan'])){
  $tnama=trim($_POST['tnama']);
  $tjenis=$_POST['tjenis'];
  $tharga=(int)$_POST['tharga'];

  $error="";
  if($tnama=="" || $tharga<0 || $tharga>10000000){
    $error="Nama dan harga harus diisi dengan benar";
  }
  if(empty($id) && !in_array($tjenis,['cetak','jilid'])){
    $error="Jenis layanan tidak valid";
  }

  if($error==""){
    if(empty($id)){
      if($tjenis=='cetak'){
        $satuan='lembar';
      }else{
        $satuan='buku';
      }

      $db->insert("layanan",['nama_layanan'=>$tnama,'jenis'=>$tjenis,'harga'=>$tharga,'satuan'=>$satuan,'aktif'=>1]);
    }else{
      $db->save("layanan",[
        'nama_layanan'=>$tnama,
        'harga'=>$tharga
      ],['id_layanan'=>$id]);
    }
    echo "<script>window.location.assign('./?page=layanan');</script>";
  }else{
    echo "<script>alert('$error');</script>";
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
                <h1 class="mb-0 fs-3">Tambah Layanan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Layanan</li>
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
    <h3 class="card-title">Masukkan data dengan benar</h3>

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
<form method="post" action="#">
  <table>
    <tr><td>Nama Layanan</td><td>
      <input type="text" name="tnama" class="form-control" maxlength="100" value="<?=htmlspecialchars($data['nama_layanan']);?>" required>
    </td></tr>
    <tr><td>Jenis</td><td>
      <?php if(empty($id)){ ?>
      <select name="tjenis" class="form-control">
        <option value="cetak">Cetak (per lembar)</option>
        <option value="jilid">Jilid (per buku)</option>
      </select>
      <?php }else{ ?>
      <input type="text" class="form-control" value="<?=$data['jenis'];?>" disabled>
      <?php } ?>
    </td></tr>
    <tr><td>Harga (Rp)</td><td>
      <input type="number" name="tharga" class="form-control" min="0" value="<?=$data['harga'];?>" required>
    </td></tr>

    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
      <a href="./?page=layanan" class="btn btn-secondary">Batal</a>
    </td></tr>
  </table>
</form>
  </div>
  <!-- /.card-body -->
</div>
<!--end::Card-->

          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
