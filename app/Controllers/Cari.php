<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\Model_cari;

class Cari extends BaseController
{

    public function __construct()
    {
        $this->Model_cari = new Model_cari();
        helper('form');

    }
    public function index()
    {
        $data = array(
            'title'=>'Pencarian',
            'isi' => 'cari/v_cari.php'
        );
        return view('layout/v_wrapper', $data);
    }

    public function hasil()
    {
        $q = $this->request->getPost('cari');
        $file = $this->Model_cari->searchFiles($q);

        $data = array(
            'title' => 'Hasil',
            'hasilCari' => $file,
            'isi' => 'cari/v_hasil.php'
        );
        
        return view('layout/v_wrapper', $data);
    }

    public function cariData(){

    }
}
