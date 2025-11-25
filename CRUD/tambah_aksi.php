<?php 
// koneksi database
include 'koneksi.php';
 
// menangkap data yang di kirim dari form tabel barang
$ID_Barang = $_POST['ID_Barang'];
$Nama_Barang = $_POST['Nama_Barang'];
$Kategori_Barang = $_POST['Kategori_Barang'];
$Jumlah_stok = $_POST['Jumlah_stok'];
$Harga_Barang = $_POST['Harga_Barang'];
$Tanggal_Masuk = $_POST['Tanggal_Masuk'];
 
// menginput data ke database
mysqli_query($koneksi,"insert into tabel_barang values('$ID_Barang','$Nama_Barang','$Kategori_Barang','$Jumlah_stok','$Harga_Barang','$Tanggal_Masuk')");
 
// mengalihkan halaman kembali ke index.php
header("location:index.php");
 
?>