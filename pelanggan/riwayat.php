<?php
$data=$db->sql("select * from pesanan where id=$idu order by created_at desc limit 100");
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Riwayat Pesanan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Riwayat Pesanan</li>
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
    <h3 class="card-title">Riwayat Pesanan</h3>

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
  <tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Opsi</th></tr>
<?php

$a=0;
foreach ($data as $d) {
  $a++;
  $tanggal = new DateTime($d['created_at']);
  $tanggal_pesanan = $tanggal->format('d/m/Y H:i');
  echo"<tr><td>$a</td><td>$d[kode_pesanan]</td><td>$tanggal_pesanan</td><td>Rp ".number_format($d['total_harga'],0,',','.')."</td><td><span class='badge text-bg-".$warnastatus[$d['status']]."'>".$namastatus[$d['status']]."</span></td><td><a href='./?page=detail-pesanan&id=$d[id_pesanan]' class='btn btn-primary btn-sm' style='background-color: #8c0f06; border-color: #8c0f06;'>Detail</a><a href='./?page=buat-pesanan&ulang=$d[id_pesanan]' class='btn btn-secondary btn-sm'>Pesan lagi</a></td></tr>";
}

if($a==0){
  echo"<tr><td colspan=6 align=center>Belum ada pesanan.</td></tr>";
}else{
  echo"<tr><td colspan=6 align=center>Ditemukan <font color=green>$a</font> data.</td></tr>";
}

?>
</table>
  </div>
  <!-- /.card-body -->
  <div class="card-footer">"Pesan lagi" mengisi ulang pengaturan cetak. File tetap harus diunggah lagi.</div>
  <!-- /.card-footer -->
</div>
<!--end::Card-->

          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
