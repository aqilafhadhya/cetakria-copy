<script>
  function konfirmasi(id) {

    if(confirm("Nonaktifkan layanan ini?")==true){
      window.location.assign("./?page=aktif-layanan&id="+id);
    }
  }
</script>

<?php
$data=$db->sql("select * from layanan order by jenis, harga");
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Layanan &amp; Harga</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Layanan &amp; Harga</li>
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
    <h3 class="card-title fw-bold mb-0" style="color: #560D07;">
      <i class="bi bi-tags-fill me-2" style="color: #8c0f06;"></i>Daftar Layanan & Harga
    </h3>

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
<a href="./?page=tambah-layanan" class="btn text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah" style="background-color: #8c0f06; border-color: #8c0f06;">Tambah</a>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Nama Layanan</th><th>Jenis</th><th>Harga</th><th>Status</th><th>Opsi</th></tr>
<?php
$a=0;
foreach($data as $d) {
  $a++;

  if($d['jenis'] == 'cetak') {
    $jenis = "Cetak / halaman";
  }else{
    $jenis = "Jilid / buku";
  }
  if($d['aktif']){
    $status="<span class='badge text-bg-success'>Aktif</span>";
    $tombol="<a href='javascript:konfirmasi($d[id_layanan])' class='btn btn-secondary btn-sm'>Nonaktifkan</a>";
  }else{
    $status="<span class='badge text-bg-secondary'>Nonaktif</span>";
    $tombol="<a href='./?page=aktif-layanan&id=$d[id_layanan]' class='btn btn-success btn-sm'>Aktifkan</a>";
  }

  echo"<tr><td>$a</td><td>$d[nama_layanan]</td><td>$jenis</td><td>Rp ".number_format($d['harga'],0,',','.')."</td><td>$status</td><td><a href='./?page=tambah-layanan&id=$d[id_layanan]' class='btn btn-sm btn-outline-danger' style='border-color: #8c0f06; color: #8c0f06;'>Edit</a>$tombol</td></tr>";
}

?>
</table>
  </div>
  <!-- /.card-body -->
  
  <!-- /.card-footer -->
</div>
<!--end::Card-->

          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
