<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LogModel;

class Log extends BaseController
{
    public function index()
    {
        $logModel = new LogModel();

        $data = [
            'title'   => 'Log Aktivitas Admin',
            'sidebar' => 'layout/admin_sidebar',
            'logs'    => $logModel->orderBy('created_at', 'DESC')->paginate(25, 'logs'),
            'pager'   => $logModel->pager,
        ];

        return view('admin/log/index', $data);
    }
}

