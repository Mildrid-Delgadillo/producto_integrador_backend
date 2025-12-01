<?php

namespace App\Controllers;

use App\Models\ImageModel; // <--- Asegúrate de que esta línea esté aquí

class Home extends BaseController
{
    public function index()
    {
        if (session()->get('user_id')) {
            return redirect()->to(base_url('/dashboard'));
        } else {
            echo view('header');
            echo view('home');
            echo view('footer');
        }
    }

    // --- ¡¡SOLO DEBE HABER UNA VERSIÓN DE ESTA FUNCIÓN!! ---
    public function dashboard()
    {
        if (!session()->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $imageModel = new ImageModel();
        $data['images'] = $imageModel->getByUser(session()->get('user_id'));

        echo view('header');
        echo view('dashboard', $data);
        echo view('footer');
    }
    // --- FIN DE LA ÚNICA VERSIÓN DE LA FUNCIÓN ---
}
