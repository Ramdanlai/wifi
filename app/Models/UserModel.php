<?php 

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_lengkap', 'username', 'password', 'role'];

    // Aturan validasi untuk form
    protected $validationRules = [
        'nama_lengkap' => 'required',
        'username'     => 'required|is_unique[users.username,id,{id}]', // Cek keunikan, abaikan id saat ini
        'role'         => 'required|in_list[admin,petugas]',
        'password'     => 'permit_empty|min_length[6]', // Boleh kosong, tapi jika diisi min 6 karakter
    ];

    protected $validationMessages = [
        'username' => [
            'is_unique' => 'Username ini sudah digunakan. Silakan pilih yang lain.'
        ],
        'password' => [
            'min_length' => 'Password minimal harus 6 karakter.'
        ]
    ];

    // Hashing password otomatis sebelum insert atau update data
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        // Hanya hash password jika ada di dalam data (tidak kosong)
        if (!isset($data['data']['password'])) {
            return $data;
        }

        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        return $data;
    }
}
