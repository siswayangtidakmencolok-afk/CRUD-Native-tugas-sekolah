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
	<h3>TAMBAH DATA belajar_crud</h3>
	<form method="post" action="tambah_aksi.php">
		<table>
			<tr>			
				<td>ID_Barang</td>
				<td><input type="int" name="ID_Barang"></td>
			</tr>
			<tr>			
				<td>Nama_Barang</td>
				<td><input type="text" name="Nama_Barang"></td>
			</tr>
			<tr>			
				<td>Kategori_Barang</td>
				<td><input type="text" name="Kategori_Barang"></td>
			</tr>
			<tr>
				<td>Jumlah_stok</td>
				<td><input type="text" name="Jumlah_stok"></td>
			</tr>
			<tr>
				<td>Harga_Barang</td>
				<td><input type="text" name="Harga_Barang"></td>
			</tr>
			<tr>
				<td>Tanggal_Masuk</td>
				<td><input type="date" name="Tanggal_Masuk"></td>
			</tr>
			<tr>
				<td></td>
				<td><input type="submit" value="SIMPAN"></td>
			</tr>		
		</table>
	</form>
</body>
</html>