<?php

namespace App\Models;

use CodeIgniter\Model;

class Model_cari extends Model

{
    
    public function searchFiles($query)
    {
        return $this->db->table('tbl_file')
            ->select('tbl_file.*, tbl_dep.nama_dep, tbl_user.nama_user, tbl_kategori.nama_kategori')
            ->join('tbl_dep', 'tbl_dep.id_dep = tbl_file.id_dep', 'left')
            ->join('tbl_user', 'tbl_user.id_user = tbl_file.id_user', 'left')
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_file.id_kategori', 'left')
            ->groupStart()
                ->like('nama_file', $query)
                ->orLike('no_surat', $query)
                ->orLike('deskripsi', $query)
            ->groupEnd()
            ->orderBy('id_file', 'DESC')
            ->get()
            ->getResultArray();
    }
}
