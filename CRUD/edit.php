<!DOCTYPE html>
<html>
<head>
	<title>CRUD PHP dan MySQLi</title>
</head>
<body>
 
	<h2>CRUD DATA belajar_crud</h2>
	<br/>
	<a href="index.php">KEMBALI</a>
	<br/>
	<br/>
	<h3>EDIT DATA belajar_crud</h3>
 
	<?php
	include 'koneksi.php';
	$ID_Barang = $_GET['id'];
	$data = mysqli_query($koneksi,"select * from tabel_barang where ID_Barang='$ID_Barang'");
	while($d = mysqli_fetch_array($data)){
		?>
		<form method="post" action="update.php">
			<table>
				<tr>			
					<td>ID_Barang</td>
					<td>
                        <input type="hidden" name="ID_Barang" value="<?php echo $d['ID_Barang']; ?>">
						<input type="int" name="ID_Barang" value="<?php echo $d['ID_Barang']; ?>">
					</td>
				</tr>
				<tr>
					<td>Nama_Barang</td>
					<td><input type="text" name="Nama_Barang" value="<?php echo $d['Nama_Barang']; ?>"></td>
				</tr>
				<tr>
					<td>Kategori_Barang</td>
					<td><input type="text" name="Kategori_Barang" value="<?php echo $d['Kategori_Barang']; ?>"></td>
				</tr>
				<tr>
					<td>Jumlah_stok</td>
					<td><input type="text" name="Jumlah_stok" value="<?php echo $d['Jumlah_stok']; ?>"></td>
				</tr>
				<tr>
					<td>Harga_Barang</td>
					<td><input type="text" name="Harga_Barang" value="<?php echo $d['Harga_Barang']; ?>"></td>
				</tr>
				<tr>
					<td>Tanggal_Masuk</td>
					<td><input type="date" name="Tanggal_Masuk" value="<?php echo $d['Tanggal_Masuk']; ?>"></td>
				</tr>
				<tr>
					<td></td>
					<td><input type="submit" value="SIMPAN"></td>
				</tr>		
			</table>
		</form>
		<?php 
	}
	?>
 
</body>
</html>