<?php

namespace App\Models;

use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table            = 'activity_logs';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['user_id', 'username', 'action', 'description'];

    // Secara otomatis akan mengisi kolom 'created_at' saat ada data baru
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; // Kita tidak menggunakan updated_at untuk log
}

