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


    function ChapterBody($columns, $data)
    {
        $this->SetTextColor(0, 51, 102);
        $this->SetFont('Arial', 'B', 9);

        $col_width = $this->GetPageWidth() / (count($columns) + 1);

        // Print table headers
        foreach ($columns as $col) {
            $this->Cell(10 + $col_width, 10, ucfirst($col), 1, 0, 'C');
        }
        $this->Ln();

        // Print table rows
        $this->SetFont('Arial', '', 8);
        foreach ($data as $row) {
            foreach ($row as $cell) {
                $this->Cell(10 + $col_width, 10, $cell, 1, 0, 'C');
            }
            $this->Ln();
        }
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
}

class LaporanSubKriteria extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Perhitungan_model');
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

    public function cetak_laporan_subkriteria()
    {
        $hasil = $this->db->select('id_sub_kriteria, deskripsi, nilai')
            ->from('sub_kriteria')
            ->order_by('id_sub_kriteria', 'ASC')
            ->get()
            ->result();

        // Inisialisasi PDF
        $pdf = new PDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 12);

        // Header Laporan
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Laporan Sub Kriteria', 0, 1, 'C');
        $pdf->Ln(10);

        // Header Tabel
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(25, 10, 'ID', 1, 0, 'C');
        $pdf->Cell(80, 10, 'Deskripsi', 1, 0, 'C');
        $pdf->Cell(30, 10, 'Nilai', 1, 0, 'C');

        $maxRowsPerPage = 10; // Maksimal baris per halaman
        $rowCounter = 0;

        foreach ($hasil as $row) {
            if ($rowCounter == $maxRowsPerPage) {
                $pdf->AddPage(); // Tambahkan halaman baru jika mencapai batas
                $pdf->SetFont('Arial', 'B', 10);
                $pdf->Cell(25, 10, 'ID', 1, 0, 'C');
                $pdf->Cell(80, 10, 'Deskripsi', 1, 0, 'C');
                $pdf->Cell(30, 10, 'Nilai', 1, 0, 'C');
                $rowCounter = 0;
            }


            $pdf->ln();
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell(25, 10, $row->id_sub_kriteria, 1, 0, 'C');
            $pdf->Cell(80, 10, $row->deskripsi, 1, 0, 'L');
            $pdf->Cell(30, 10, $row->nilai, 1, 0, 'L');

            $rowCounter++;
        }

        // Output PDF
        $pdf->Output();
    }
}
