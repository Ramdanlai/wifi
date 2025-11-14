<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika session 'isLoggedIn' tidak ada, paksa kembali ke halaman login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // Pengecekan role
        if ($arguments) {
            $userRole = session()->get('role');
            // Jika role user tidak ada di dalam daftar role yang diizinkan ($arguments)
            if (!in_array($userRole, $arguments)) {
                // Redirect ke halaman sebelumnya atau halaman error
                return redirect()->back()->with('error', 'Anda tidak memiliki hak akses ke halaman ini.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}