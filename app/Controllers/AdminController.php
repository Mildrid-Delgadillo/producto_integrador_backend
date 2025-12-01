<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ImageModel;

class AdminController extends BaseController
{
    // Aplicamos el filtro 'admin' a todo el controlador
    protected $filters = ['admin'];

    public function index()
    {
        $userModel = new UserModel();
        // Obtener todos los usuarios excepto el administrador actual
        // (para evitar que se borre a sí mismo por accidente)
        $data['users'] = $userModel->where('id !=', session()->get('user_id'))->findAll();
        $data['title'] = 'Panel de Administración';

        echo view('header');
        echo view('admin/dashboard', $data);
        echo view('footer');
    }

    // Función para eliminar un usuario y todas sus imágenes
    public function deleteUser($userId)
    {
        $userModel = new UserModel();
        $imageModel = new ImageModel();

        // 1. Obtener todas las imágenes del usuario
        $userImages = $imageModel->getByUser($userId);

        // 2. Borrar los archivos físicos de las imágenes
        foreach ($userImages as $img) {
            $filePath = ROOTPATH . 'public/uploads/' . $img['file_name'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // 3. Borrar los registros de las imágenes en la BD
        foreach ($userImages as $img) {
            $imageModel->delete($img['id']);
        }

        // 4. Borrar el usuario
        $userModel->delete($userId);

        return redirect()->to('/admin')->with('success', 'Usuario y todos sus datos eliminados correctamente.');
    }
}
