<!DOCTYPE html>
<html>
<head>
	<title>CRUD PHP dan MySQLi</title>
</head>
<body>
 
	<h2>CRUD DATA belajar_crud</h2>
	<br/>
	<a href="tambah.php">+ TAMBAH BARANG</a>
	<br/>
	<br/>
	<table border="1">
		<tr>
			<th>ID_Barang</th>
			<th>Nama_Barang</th>
			<th>Kategori_Barang</th>
			<th>Jumlah_stok</th>
			<th>Harga_Barang</th>
			<th>Tanggal_Masuk</th>
			<th>OPSI</th>
		</tr>
		<?php 
		include 'koneksi.php';
		$no = 1;
		$data = mysqli_query($koneksi,"select * from tabel_barang");
		while($d = mysqli_fetch_array($data)){
			?>
			<tr>
				<td><?php echo $no++; ?></td>
				<td><?php echo $d['ID_Barang']; ?></td>
				<td><?php echo $d['Nama_Barang']; ?></td>
				<td><?php echo $d['Kategori_Barang']; ?></td>
				<td><?php echo $d['Jumlah_stok']; ?></td>
				<td><?php echo $d['Harga_Barang']; ?></td>
				<td><?php echo $d['Tanggal_Masuk']; ?></td>
				<td>
					<a href="edit.php?id=<?php echo $d['ID_Barang']; ?>">EDIT</a>
					<a href="hapus.php?id=<?php echo $d['ID_Barang']; ?>">HAPUS</a>
				</td>
			</tr>
			<?php 
		}
		?>
	</table>
</body>
</html>