<!DOCTYPE html>
<html>
<head>
	<title>Sistem Pendukung Keputusan Metode MAUT</title>
</head>
<style>
    table {
        border-collapse: collapse;
    }
    /* table, th, td {
        border: 1px solid black;
    } */
	.line-title {
		border: 0;
		border-style: inset;
		border-top: 1px solid #000;
		margin-top: 15px;
	}
</style>
<body>
	<img src="assets/img/suckit.png" alt="Logo Sifasuckit" style="position: absolute; width: 70px; height: 65px;">
	<table style="width: 100%;">
	<tr>
		<td align="center">
			<span style="line-height: 1.7; font-weight: bold;">
		Suckit Coffee & Eatery
		<br>DEPOK, INDONESIA
			</span>
		</td>
	</tr>
</table>

<hr class="line-title">
<p align="center">
	LAPORAN Data Makanan <br>
</p>

<table border="1" width="100%">
	<thead>
		<tr align="center">
			<th>Alternatif / Nama Karyawan</th>
			<th>Nilai Preferensi</th>
			<th width="15%">Ranking</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$no=1;
			foreach ($hasil as $keys): ?>
		<tr align="center">
	

			<td align="left" style="padding-left: 5px;">
				<?php
				$nama_alternatif = $this->Perhitungan_model->get_hasil_alternatif($keys->id_alternatif);
				echo $nama_alternatif['nama'];
				?>
				</td>

	
			<td><?= $keys->nilai ?></td>
			<td><?= $no; ?></td>
		</tr>
		<?php
			$no++;
			endforeach ?>
	</tbody>
</table>
</body>
</html>