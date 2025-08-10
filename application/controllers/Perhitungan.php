<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perhitungan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('pagination');
        $this->load->library('form_validation');
        $this->load->model('Perhitungan_model');
    }

    public function index()
    {
        if ($this->session->userdata('id_user_level') != "1") {
?>
            <script type="text/javascript">
                alert('Anda tidak berhak mengakses halaman ini!');
                window.location = '<?php echo base_url("Login/home"); ?>'
            </script>
<?php
        }

        $data = [
            'page' => "Perhitungan",
            'kriteria' => $this->Perhitungan_model->get_kriteria(),
            'alternatif' => $this->Perhitungan_model->get_alternatif()
        ];

        $this->load->view('Perhitungan/perhitungan', $data);
    }

    public function hasil()
    {
        $kriteria = $this->Perhitungan_model->get_kriteria();
        $alternatif = $this->Perhitungan_model->get_alternatif();

        // Hapus hasil lama
        $this->Perhitungan_model->hapus_hasil();

        // Hitung akar kuadrat untuk normalisasi
        $akar_kuadrat = [];
        foreach ($kriteria as $k) {
            $total = 0;
            foreach ($alternatif as $a) {
                $nilai = $this->Perhitungan_model->data_nilai($a->id_alternatif, $k->id_kriteria);
                $total += pow($nilai['nilai'], 2);
            }
            $akar_kuadrat[$k->id_kriteria] = sqrt($total);
        }

        // Hitung Yi untuk setiap alternatif
        foreach ($alternatif as $alt) {
            $benefit = 0;
            $cost = 0;

            foreach ($kriteria as $k) {
                $nilai = $this->Perhitungan_model->data_nilai($alt->id_alternatif, $k->id_kriteria);
                $akar = $akar_kuadrat[$k->id_kriteria] ?? 1;

                $normalisasi = ($nilai && $akar != 0) ? ($nilai['nilai'] / $akar) : 0;
                $nb = $normalisasi * $k->bobot;

                if ($k->jenis == 'benefit') {
                    $benefit += $nb;
                } else {
                    $cost += $nb;
                }
            }

            $yi = round($benefit - $cost, 4);

            $hasil = [
                'id_alternatif' => $alt->id_alternatif,
                'nilai' => $yi
            ];

            $this->Perhitungan_model->insert_nilai_hasil($hasil);
        }

        $data = [
            'page' => "Hasil",
            'hasil' => $this->Perhitungan_model->get_hasil()
        ];

        $this->load->view('Perhitungan/hasil', $data);
    }
}
