<?php

// app/Helpers/log_helper.php

if (!function_exists('log_activity')) {
    /**
     * Mencatat aktivitas pengguna ke database.
     *
     * @param string $action      Aksi yang dilakukan (CREATE, UPDATE, DELETE, etc.)
     * @param string $description Deskripsi detail dari aksi tersebut.
     */
    function log_activity(string $action, string $description)
    {
        // Fungsi ini akan membutuhkan LogModel, yang akan kita buat nanti.
        $logModel = new \App\Models\LogModel();

        // Mengambil data pengguna dari sesi yang sedang login
        $logData = [
            'user_id'     => session()->get('user_id'),
            'username'    => session()->get('username'),
            'action'      => strtoupper($action),
            'description' => $description,
        ];

        // Memasukkan data log ke dalam tabel 'activity_logs'
        $logModel->insert($logData);
    }
}

