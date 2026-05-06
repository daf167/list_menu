<?php

namespace App\Models;

use CodeIgniter\Model;

class MakananModel extends Model
{
    protected $table            = 'makanan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_makanan', 'deskripsi', 'kategori', 'harga', 'foto'];
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $validationRules = [
        'nama_makanan' => 'required',
        'deskripsi'    => 'permit_empty|max_length[1000]',
        'kategori'     => 'required|in_list[Makanan,Minuman,Camilan]',
        'harga'        => 'required|numeric',
    ];

    protected $validationMessages = [
        'nama_makanan' => [
            'required' => 'Nama makanan wajib diisi.',
        ],
        'deskripsi' => [
            'max_length' => 'Deskripsi maksimal 1000 karakter.',
        ],
        'kategori' => [
            'required' => 'Kategori wajib dipilih.',
            'in_list'  => 'Kategori yang dipilih tidak valid.',
        ],
        'harga' => [
            'required' => 'Harga wajib diisi.',
            'numeric'  => 'Harga harus berupa angka.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
