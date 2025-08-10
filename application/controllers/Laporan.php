<?php

defined('BASEPATH') or exit('No direct script access allowed');
require(APPPATH . 'libraries/fpdf/fpdf.php');

class PDF extends FPDF
{
    function Header()
    {
        // Logo
        $this->Image('assets/img/logo_up.jpeg', 15, 8, 25);

        // Judul perusahaan
        $this->SetFont('Arial', 'B', 18);
        $this->SetTextColor(231, 74, 59);
        $this->Cell(0, 8, 'PT. Usaha Pribumi', 0, 1, 'C');

        // Alamat
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 5, 'Jl. Pekapuran No.5 RT.01/07 Cimanggis, Depok, Jawa Barat', 0, 1, 'C');
        $this->Cell(0, 5, 'Telp. 021-8740535', 0, 1, 'C');

        // Garis pemisah
        $this->Ln(5);
        $this->SetDrawColor(0, 0, 0);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(5);
    }

    function Footer()
    {
        // Posisi 5 cm dari bawah
        $this->SetY(-100);

        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 0, 0);

        // Format tanggal Indonesia
        $current_day = strtolower(date('l'));
        $englishMonth = date('F');
        $indonesianDay = self::convertToIndonesianDay($current_day);
        $indonesianMonth = self::convertToIndonesianMonth($englishMonth);
        $current_date = date('d') . ' ' . $indonesianMonth . ' ' . date('Y');

        // Tempat & tanggal
        $this->Cell(0, 6, 'Jakarta, ' . $indonesianDay . ', ' . $current_date, 0, 1, 'R');
        $this->Ln(4);
        $this->Cell(0, 6, 'Mengetahui,', 0, 1, 'R');
        $this->Cell(0, 6, 'Direktur', 0, 1, 'R');
        $this->Ln(15); // Jarak untuk tanda tangan
        $this->Cell(0, 6, 'Edi Sudirman', 0, 1, 'R');
    }

    public static function convertToIndonesianDay($englishDay)
    {
        $days = [
            'monday'    => 'Senin',
            'tuesday'   => 'Selasa',
            'wednesday' => 'Rabu',
            'thursday'  => 'Kamis',
            'friday'    => 'Jumat',
            'saturday'  => 'Sabtu',
            'sunday'    => 'Minggu'
        ];
        return $days[$englishDay] ?? ucfirst($englishDay);
    }

    public static function convertToIndonesianMonth($englishMonth)
    {
        $months = [
            'January'   => 'Januari',
            'February'  => 'Februari',
            'March'     => 'Maret',
            'April'     => 'April',
            'May'       => 'Mei',
            'June'      => 'Juni',
            'July'      => 'Juli',
            'August'    => 'Agustus',
            'September' => 'September',
            'October'   => 'Oktober',
            'November'  => 'November',
            'December'  => 'Desember'
        ];
        return $months[$englishMonth] ?? $englishMonth;
    }

    function ChapterBody($columns, $data)
    {
        $this->SetTextColor(0, 51, 102);
        $this->SetFont('Arial', 'B', 9);

        $col_width = $this->GetPageWidth() / (count($columns) + 1);

        foreach ($columns as $col) {
            $this->Cell(10 + $col_width, 10, ucfirst($col), 1, 0, 'C');
        }
        $this->Ln();

        $this->SetFont('Arial', '', 8);
        foreach ($data as $row) {
            foreach ($row as $cell) {
                $this->Cell(10 + $col_width, 10, $cell, 1, 0, 'C');
            }
            $this->Ln();
        }
    }
}

class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Perhitungan_model');
    }

    public function cetak_laporan_hasil()
    {
        $kriteria = $this->Perhitungan_model->get_kriteria();
        $alternatif = $this->Perhitungan_model->get_alternatif();

        $this->Perhitungan_model->hapus_hasil();

        // Hitung akar kuadrat tiap kriteria
        $akar_kuadrat = [];
        foreach ($kriteria as $k) {
            $total = 0;
            foreach ($alternatif as $a) {
                $nilai = $this->Perhitungan_model->data_nilai($a->id_alternatif, $k->id_kriteria);
                $total += pow($nilai['nilai'], 2);
            }
            $akar_kuadrat[$k->id_kriteria] = sqrt($total);
        }

        // Hitung nilai Yi (MOORA) dan simpan ke DB
        foreach ($alternatif as $alt) {
            $benefit = 0;
            $cost = 0;

            foreach ($kriteria as $k) {
                $nilai = $this->Perhitungan_model->data_nilai($alt->id_alternatif, $k->id_kriteria);
                $akar = $akar_kuadrat[$k->id_kriteria] ?? 1;
                $normalisasi = ($akar != 0 && $nilai) ? $nilai['nilai'] / $akar : 0;
                $bobot_normal = $normalisasi * $k->bobot;

                if ($k->jenis == 'benefit') {
                    $benefit += $bobot_normal;
                } else {
                    $cost += $bobot_normal;
                }
            }

            $yi = round($benefit - $cost, 4);

            $this->Perhitungan_model->insert_nilai_hasil([
                'id_alternatif' => $alt->id_alternatif,
                'nilai' => $yi
            ]);
        }

        // Ambil hasil akhir untuk cetak
        $hasil = $this->db->select('hasil.id_alternatif, alternatif.nama, hasil.nilai')
            ->from('hasil')
            ->join('alternatif', 'alternatif.id_alternatif = hasil.id_alternatif', 'left')
            ->order_by('hasil.nilai', 'DESC')
            ->get()
            ->result();

        // PDF
        $pdf = new PDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Laporan Hasil Perhitungan (Metode MOORA)', 0, 1, 'C');
        $pdf->Ln(10);

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50, 10, 'ID Alternatif', 1, 0, 'C');
        $pdf->Cell(70, 10, 'Nama Alternatif', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Nilai Yi', 1, 0, 'C');
        $pdf->Cell(20, 10, 'Rangking', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 10);
        $rangking = 1;
        foreach ($hasil as $row) {
            $pdf->Cell(50, 10, $row->id_alternatif, 1, 0, 'C');
            $pdf->Cell(70, 10, $row->nama, 1, 0, 'C');
            $pdf->Cell(40, 10, number_format($row->nilai, 4), 1, 0, 'C');
            $pdf->Cell(20, 10, $rangking, 1, 1, 'C');
            $rangking++;
        }

        $pdf->Output('I', 'laporan_hasil_moora.pdf');
    }
}
