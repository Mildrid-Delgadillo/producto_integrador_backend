<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Verificar si el usuario ha iniciado sesión
        if (!session()->get('user_id')) {
            return redirect()->to('/');
        }

        // 2. Verificar si el rol NO es 'admin'
        if (session()->get('user_role') !== 'admin') {
            // Si no es admin, lo redirigimos a su dashboard normal con un error
            return redirect()->to('/dashboard')->with('error', 'Acceso denegado: Se requieren privilegios de administrador.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacer nada después
    }
}
