<?php $this->load->view('layouts/header_admin'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-calculator"></i> Data Perhitungan (MOORA)</h1>
</div>

<!-- Matriks Keputusan -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-success"><i class="fa fa-table"></i> Matriks Keputusan X</h6>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white" align="center">
					<tr>
						<th>No</th>
						<th>Alternatif</th>
						<?php foreach ($kriteria as $key): ?>
							<th><?= $key->kode_kriteria ?></th>
						<?php endforeach ?>
					</tr>
				</thead>
				<tbody>
					<?php $no = 1; foreach ($alternatif as $alt): ?>
						<tr align="center">
							<td><?= $no++ ?></td>
							<td align="left"><?= $alt->nama ?></td>
							<?php foreach ($kriteria as $key): ?>
								<td>
									<?php
									$data = $this->Perhitungan_model->data_nilai($alt->id_alternatif, $key->id_kriteria);
									echo $data['nilai'];
									?>
								</td>
							<?php endforeach ?>
						</tr>
					<?php endforeach ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Normalisasi -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-success"><i class="fa fa-table"></i> Normalisasi Matriks X (MOORA)</h6>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white" align="center">
					<tr>
						<th>No</th>
						<th>Nama Alternatif</th>
						<?php foreach ($kriteria as $key): ?>
							<th><?= $key->kode_kriteria ?></th>
						<?php endforeach ?>
					</tr>
				</thead>
				<tbody>
					<?php
					$akar_kuadrat = [];
					foreach ($kriteria as $k) {
						$total = 0;
						foreach ($alternatif as $a) {
							$nilai = $this->Perhitungan_model->data_nilai($a->id_alternatif, $k->id_kriteria);
							$total += pow($nilai['nilai'], 2);
						}
						$akar_kuadrat[$k->id_kriteria] = sqrt($total);
					}
					?>
					<?php $no = 1; foreach ($alternatif as $alt): ?>
						<tr align="center">
							<td><?= $no++ ?></td>
							<td align="left"><?= $alt->nama ?></td>
							<?php foreach ($kriteria as $key): ?>
								<td>
									<?php
									$data = $this->Perhitungan_model->data_nilai($alt->id_alternatif, $key->id_kriteria);
									$akar = $akar_kuadrat[$key->id_kriteria] ?? 1;
									$hasil = ($data && $akar != 0) ? round($data['nilai'] / $akar, 4) : 0;
									echo $hasil;
									?>
								</td>
							<?php endforeach ?>
						</tr>
					<?php endforeach ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Bobot Kriteria -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-success"><i class="fa fa-table"></i> Bobot Kriteria</h6>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white" align="center">
					<tr>
						<?php foreach ($kriteria as $key): ?>
							<th><?= $key->keterangan ?></th>
						<?php endforeach ?>
					</tr>
				</thead>
				<tbody align="center">
					<tr>
						<?php foreach ($kriteria as $key): ?>
							<td><?= $key->bobot ?></td>
						<?php endforeach ?>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Normalisasi * Bobot -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-success"><i class="fa fa-table"></i> Normalisasi * Bobot</h6>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white" align="center">
					<tr>
						<td>Alternatif</td>
						<?php foreach ($kriteria as $key): ?>
							<th><?= $key->keterangan ?></th>
						<?php endforeach ?>
					</tr>
				</thead>
				<tbody align="center">
					<?php
					$bobot = [];
					$jenis = [];
					foreach ($kriteria as $k) {
						$bobot[$k->id_kriteria] = $k->bobot;
						$jenis[$k->id_kriteria] = $k->jenis; // 'benefit' atau 'cost'
					}

					$normalisasi_bobot = [];

					foreach ($alternatif as $alt): ?>
						<tr>
							<td align="left"><?= $alt->nama ?></td>
							<?php
							$normalisasi_bobot[$alt->id_alternatif] = ['benefit' => 0, 'cost' => 0];
							foreach ($kriteria as $key):
								$data = $this->Perhitungan_model->data_nilai($alt->id_alternatif, $key->id_kriteria);
								$akar = $akar_kuadrat[$key->id_kriteria] ?? 1;
								$norm = ($data && $akar != 0) ? ($data['nilai'] / $akar) : 0;
								$nb = round($norm * $bobot[$key->id_kriteria], 4);

								if ($jenis[$key->id_kriteria] == 'benefit') {
									$normalisasi_bobot[$alt->id_alternatif]['benefit'] += $nb;
								} else {
									$normalisasi_bobot[$alt->id_alternatif]['cost'] += $nb;
								}

								echo "<td>$nb</td>";
							endforeach;
							?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Nilai Yi dan Ranking -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-success"><i class="fa fa-trophy"></i> Hasil Perhitungan Yi & Ranking</h6>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white" align="center">
					<tr>
						<th>No</th>
						<th>Nama Alternatif</th>
						<th>Benefit</th>
						<th>Cost</th>
						<th>Yi = Benefit - Cost</th>
						<th>Ranking</th>
					</tr>
				</thead>
				<tbody align="center">
					<?php
					$ranking = [];
					foreach ($alternatif as $alt) {
						$b = $normalisasi_bobot[$alt->id_alternatif]['benefit'];
						$c = $normalisasi_bobot[$alt->id_alternatif]['cost'];
						$yi = round($b - $c, 4);
						$ranking[] = [
							'nama' => $alt->nama,
							'benefit' => $b,
							'cost' => $c,
							'yi' => $yi
						];
					}

					usort($ranking, fn($a, $b) => $b['yi'] <=> $a['yi']);
					$no = 1;
					foreach ($ranking as $r): ?>
						<tr>
							<td><?= $no ?></td>
							<td align="left"><?= $r['nama'] ?></td>
							<td><?= $r['benefit'] ?></td>
							<td><?= $r['cost'] ?></td>
							<td><?= $r['yi'] ?></td>
							<td><?= $no++ ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view('layouts/footer_admin'); ?>
