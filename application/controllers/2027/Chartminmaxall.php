<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chartminmaxall extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2027/Chartminmaxall_model');
    }

    public function index()
    {
        $data['kategori'] = $this->Chartminmaxall_model->get_all_categories();
        $data['items'] = $this->Chartminmaxall_model->get_items_by_category('tenaga'); // default
        $data['provinsi'] = $this->Chartminmaxall_model->get_provinsi_by_category('tenaga'); // default
        $data['default_kategori'] = 'tenaga';
        $data['default_item'] = 'Pekerja';
        $this->load->view('2027/chartminmaxall_view', $data);
    }

    public function get_items()
    {
        $kategori = $this->input->post('kategori');
        $items = $this->Chartminmaxall_model->get_items_by_category($kategori);
        echo json_encode($items);
    }

    public function get_provinsi()
    {
        $kategori = $this->input->post('kategori');
        $provinsi = $this->Chartminmaxall_model->get_provinsi_by_category($kategori);
        echo json_encode($provinsi);
    }

    public function get_chart_data()
    {
        $kategori = $this->input->post('kategori');
        $item = $this->input->post('item');
        $provinsi = $this->input->post('provinsi');
        $data = $this->Chartminmaxall_model->get_data_harga($kategori, $item, $provinsi);

        $chart = [
            'periode1' => [],
            'periode2' => [],
            'periode3' => [],
            'periode4' => [],
        ];

        $minmax = [
            'periode1' => ['min' => INF, 'max' => 0, 'min_kota' => '', 'max_kota' => ''],
            'periode2' => ['min' => INF, 'max' => 0, 'min_kota' => '', 'max_kota' => ''],
            'periode3' => ['min' => INF, 'max' => 0, 'min_kota' => '', 'max_kota' => ''],
            'periode4' => ['min' => INF, 'max' => 0, 'min_kota' => '', 'max_kota' => ''],
        ];

        $total = ['periode1' => 0, 'periode2' => 0, 'periode3' => 0, 'periode4' => 0];
        $count = count($data);

        foreach ($data as $d) {
            $chart['periode1'][] = $d->harga;
            $chart['periode2'][] = $d->harga2;
            $chart['periode3'][] = $d->harga3;
            $chart['periode4'][] = $d->harga4;

            if ($d->harga < $minmax['periode1']['min']) {
                $minmax['periode1']['min'] = $d->harga;
                $minmax['periode1']['min_kota'] = $d->kota;
            }
            if ($d->harga > $minmax['periode1']['max']) {
                $minmax['periode1']['max'] = $d->harga;
                $minmax['periode1']['max_kota'] = $d->kota;
            }
            if ($d->harga2 < $minmax['periode2']['min']) {
                $minmax['periode2']['min'] = $d->harga2;
                $minmax['periode2']['min_kota'] = $d->kota;
            }
            if ($d->harga2 > $minmax['periode2']['max']) {
                $minmax['periode2']['max'] = $d->harga2;
                $minmax['periode2']['max_kota'] = $d->kota;
            }
            if ($d->harga3 < $minmax['periode3']['min']) {
                $minmax['periode3']['min'] = $d->harga3;
                $minmax['periode3']['min_kota'] = $d->kota;
            }
            if ($d->harga3 > $minmax['periode3']['max']) {
                $minmax['periode3']['max'] = $d->harga3;
                $minmax['periode3']['max_kota'] = $d->kota;
            }
            if ($d->harga4 < $minmax['periode4']['min']) {
                $minmax['periode4']['min'] = $d->harga4;
                $minmax['periode4']['min_kota'] = $d->kota;
            }
            if ($d->harga4 > $minmax['periode4']['max']) {
                $minmax['periode4']['max'] = $d->harga4;
                $minmax['periode4']['max_kota'] = $d->kota;
            }

            $total['periode1'] += $d->harga;
            $total['periode2'] += $d->harga2;
            $total['periode3'] += $d->harga3;
            $total['periode4'] += $d->harga4;
        }

        $average = [
            'periode1' => $count > 0 ? $total['periode1'] / $count : 0,
            'periode2' => $count > 0 ? $total['periode2'] / $count : 0,
            'periode3' => $count > 0 ? $total['periode3'] / $count : 0,
            'periode4' => $count > 0 ? $total['periode4'] / $count : 0,
        ];

        echo json_encode([
            'minmax' => $minmax,
            'average' => $average
        ]);
    }
}
