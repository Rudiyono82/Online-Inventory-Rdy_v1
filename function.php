<?php
session_start();

//membuat koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "stockbarang");

if(isset($_POST['btnSimpanBarang'])){
    $namabarang=$_POST['namabarang'];
    $deskripsi=$_POST['deskripsi'];
    $stock=$_POST['stock'];

    $msgSuksesSimpan = "Simpan Barang sukses";
    $msgGagalSimpan = "Simpan Barang gagal";
    $sukses=mysqli_query($conn,"INSERT INTO stock(namabarang,deskripsi,stock) VALUES ('$namabarang','$deskripsi','$stock')");
    if($sukses){
        echo "<script type='text/javascript'>";
        echo "alert('$msgSuksesSimpan');";
        echo "</script>";
    }else{
        echo "<script type='text/javascript'>";
        echo "alert('$msgGagalSimpan');";
        echo "</script>";
    }
}

if(isset($_POST['btnSimpanBarangMasuk'])){
    $selectidbarang=$_POST['selectnamabarang'];
    $penerima=$_POST['penerima'];

    $msgSuksesSimpan = "Simpan Barang Masuk sukses";
    $msgGagalSimpan = "Simpan Barang Masuk gagal";
    $sukses=mysqli_query($conn,"INSERT INTO masuk(idbarang,keterangan) VALUES ('$selectidbarang','$penerima')");
    if($sukses){
        echo "<script type='text/javascript'>";
        echo "alert('$msgSuksesSimpan');";
        echo "</script>";
    }else{
        echo "<script type='text/javascript'>";
        echo "alert('$msgGagalSimpan');";
        echo "</script>";
    }
}
?>