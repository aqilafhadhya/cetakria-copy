<?php
if(!isset($db)){
  header("location: index.php");
}

$baru=$db->countWhere("pesanan",['status'=>'antrean']);
$diproses=$db->countWhere("pesanan",['status'=>'diproses']);
$selesai=$db->countWhere("pesanan",['status'=>'selesai']);

$uang=$db->sql("SELECT SUM(jumlah) AS total FROM pembayaran WHERE status='diterima' AND DATE(created_at)=DATE(NOW())");
if(isset($uang[0]['total'])){
  $pendapatan=$uang[0]['total'];
}else{
  $pendapatan=0;
}

$verif=$db->sql("SELECT COUNT(pb.id_pembayaran) AS n FROM pembayaran pb JOIN pesanan p ON p.id_pesanan=pb.id_pesanan WHERE pb.status='menunggu' AND p.status NOT IN ('dibatalkan','selesai') AND (pb.metode='tunai' OR pb.bukti_bayar != '')");
$perluverif=$verif[0]['n'];

$antrean=$db->sql("SELECT p.id_pesanan, p.kode_pesanan, p.total_harga, p.status, p.tenggat, p.created_at, u.nama FROM pesanan p JOIN users u ON u.id=p.id WHERE p.status  IN ('antrean','diproses') ORDER BY p.tenggat IS NULL, p.tenggat, p.created_at");
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <?php 
            if($perluverif>0){
            ?>
            <script>
              if(confirm("Ada pembayaran yang menunggu verifikasi. Periksa sekarang?")){
                window.location.href="./?page=pembayaran";
              }
            </script>
            <?php
            }
            ?>

            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard Operator</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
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
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box shadow-sm" style="background-color: #560D07; color: #fdf6ea;" >
                  <div class="inner">
                    <h3>
                      <?php 
                      echo $baru;
                      ?>
                    </h3>

                    <p>Pesanan Baru</p>
                  </div>
                  <div class="small-box-icon">
                    <i class="bi bi-file-earmark-plus"></i>
                  </div>
                  <a
                    href="./?page=antrean&status=antrean"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 2-->
                <div class="small-box shadow-sm" style="background-color: #7c9cbe; color: #ffffff;">
                  <div class="inner">
                    <h3>
                      <?php 
                      echo $selesai;
                      ?>
                    </h3>

                    <p>Selesai</p>
                  </div>
                  <div class="small-box-icon">
                    <i class="bi bi-check2-circle"></i>
                  </div>
                  <a
                    href="./?page=antrean&status=selesai"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 2-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 3-->
                <div class="small-box shadow-sm bg-white border" style="border-color: #7c9cbe !important; color: #560D07;">
                  <div class="inner">
                    <h3>
                      <?php 
                      echo $diproses;
                      ?>
                    </h3>

                    <p>Diproses</p>
                  </div>
                  <div class="small-box-icon">
                    <i class="bi bi-hourglass-split"></i>
                  </div>
                  <a
                    href="./?page=antrean&status=diproses"
                    class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 3-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 4-->
                <div class="small-box shadow-sm" style="background-color: #8c0f06; color: #fdf6ea;">
                  <div class="inner">
                    <h3>
                      Rp <?php echo number_format($pendapatan,0,',','.');
                      ?>
                    </h3>

                    <p>Pendapatan hari ini</p>
                  </div>
                  <div class="small-box-icon">
                    <i class="bi bi-cash-coin"></i>
                  </div>
                  <a
                    href="./?page=laporan"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 4-->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
            <div class="card mb-4">
              <div class="card-body table-responsive p-0">
                <table class="table table-striped mb-0">
                  <thead>
                    <tr><th>Kode</th><th>Pelanggan</th><th>Tenggat</th><th>Total</th><th>Status</th><th></th></tr>
                  </thead>
                  <tbody>
                    <?php
                    foreach($antrean as $a){
                    ?>
                    <tr>
                      <td>
                        <?php
                        echo $a['kode_pesanan'];
                        ?>
                      </td>
                      <td>
                        <?php
                        echo $a['nama'];
                        ?>
                      </td>
                      <td>
                        <?php
                        if($a['tenggat']){
                          $tanggal=new DateTime($a['tenggat']);
                          echo $tanggal->format('d/m/Y H:i');
                        }else{
                          echo '-';
                        }
                        ?>
                      </td>
                      <td>Rp <?php echo number_format($a['total_harga'],0,',','.');?></td>
                      <td>
                        <span class="badge text-bg-<?php echo $warnastatus[$a['status']];?>">
                          <?php echo $namastatus[$a['status']];?>
                        </span>
                      </td>
                      <td>
                        <a href="./?page=detail-pesanan&id=<?php echo $a['id_pesanan']; ?>" class="btn btn-sm btn-primary">Detail</a>
                      </td>
                    </tr>
                    <?php 
                    } 
                    ?>

                    <?php 
                    if(empty($antrean)) { 
                    ?>
                    <tr>
                      <td colspan="6" class="text-center">Belum ada pesanan.</td>
                    </tr>
                    <?php 
                    } 
                    ?>
                  </tbody>
                </table>
              </div>
              <!-- /.Start col -->
            </div>
            <!-- /.row (main row) -->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>