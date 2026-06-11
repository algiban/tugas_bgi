<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdiModel extends Model
{
    protected $table = 'prodi';
    protected $primaryKey = 'kd_prodi';
    protected $allowedFields = [
        'kd_prodi',
        'nama_prodi'
    ];
}