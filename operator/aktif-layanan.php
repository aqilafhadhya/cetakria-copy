<?php

$id=(int)$_GET['id'];
if(!empty($id)){
	$d=$db->get("layanan",['id_layanan'=>$id]);
	if(!$d){
		echo "<script>alert('Layanan tidak ditemukan');window.location.assign('./?page=layanan');</script>";
		exit;
	}
	if($d['aktif']==1){
		$aktif=0;
	}else{
		$aktif=1;
	}

	$db->save("layanan",['aktif'=>$aktif], ['id_layanan'=>$id]);
	echo "<script>window.location.assign('./?page=layanan');</script>";
}