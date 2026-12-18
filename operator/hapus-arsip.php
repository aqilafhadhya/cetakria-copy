<?php
if(isset($_GET['nama_file'])){
  $nama_file = basename($_GET['nama_file']);
    $data_file = $db->getWhere("pesanan_item", ['nama_file'=>$nama_file]);

  if(!empty($data_file)){
    $lokasi_file = "../assets/uploads/dokumen/".$nama_file;
    if(is_file($lokasi_file)){
      unlink($lokasi_file);
    }
    $db->save("pesanan_item", ['nama_file'=>''], ['nama_file'=>$nama_file]);
  }
  echo "<script>alert('File berhasil dihapus');window.location.assign('./?page=arsip');</script>";
}
