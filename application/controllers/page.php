<?php
defined('BASEPATH') OR exit();

/**
 * @property My_model $m
 * @property CI_Input $input
 */

class Page extends CI_Controller {

    function __construct(){
        parent::__construct();

        $this->load->model('My_model', 'm');
        $this->load->helper('form');
        $this->load->helper('url');
    }

    function index(){
        $data['title'] = "CRUD CI-AJAX | idrcorner";
        $this->load->view('home', $data);
    }

    function ambilData(){
        $dataBarang = $this->m->ambilData('tb_barang')->result();
        echo json_encode($dataBarang);
    }

    function tambahdata(){
        $kode_barang = $this->input->post('kode_barang');
        $nama_barang = $this->input->post('nama_barang');
        $harga       = $this->input->post('harga');
        $stok        = $this->input->post('stok');
    
        if($kode_barang == ''){
            $result = ['status' => 'error', 'pesan' => 'Kode barang harus diisi'];
        } elseif($nama_barang == ''){
            $result = ['status' => 'error', 'pesan' => 'Nama barang harus diisi'];
        } elseif($harga == ''){
            $result = ['status' => 'error', 'pesan' => 'Harga harus diisi'];
        } elseif($stok == ''){
            $result = ['status' => 'error', 'pesan' => 'Stok harus diisi'];
        } else {
            $data = [
                'kode_barang' => $kode_barang,
                'nama_barang' => $nama_barang,
                'harga'       => $harga,
                'stok'        => $stok
            ];
    
            $this->m->tambahdata($data, 'tb_barang');
            $result = ['status' => 'success'];
        }
    
        echo json_encode($result);
    }
    
    function ambilId(){
        $id = $this->input->post('id');
        $where = array('id' => $id);
        $databarang = $this->m->ambilId('tb_barang', $where)->result();
    
        echo json_encode($databarang);
    }    

    function ubahdata(){
        $id = $this->input->post('id');
        $kode_barang = $this->input->post('kode_barang');
        $nama_barang = $this->input->post('nama_barang');
        $harga       = $this->input->post('harga');
        $stok        = $this->input->post('stok');
    
        if($kode_barang == ''){
            $result = ['status' => 'error', 'pesan' => 'Kode barang harus diisi'];
        } elseif($nama_barang == ''){
            $result = ['status' => 'error', 'pesan' => 'Nama barang harus diisi'];
        } elseif($harga == ''){
            $result = ['status' => 'error', 'pesan' => 'Harga harus diisi'];
        } elseif($stok == ''){
            $result = ['status' => 'error', 'pesan' => 'Stok harus diisi'];
        } else {
            $where=array('id'=>$id);

            $data = [
                'kode_barang' => $kode_barang,
                'nama_barang' => $nama_barang,
                'harga'       => $harga,
                'stok'        => $stok
            ];
    
            $this->m->updatedata($where, $data, 'tb_barang');
            $result = ['status' => 'success'];
        }
    
        echo json_encode($result);
    }

    function hapusdata(){
        $id=$this->input->post('id');
        $where=array('id'=>$id);
        $this->m->hapusdata($where, 'tb_barang'); 
    }
}
?>