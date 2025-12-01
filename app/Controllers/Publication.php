<?php

namespace App\Controllers;

use App\Models\PublicationModel;

class Publication extends BaseController
{
    protected $publicationModel;
    protected $session;

    public function __construct()
    {
        $this->publicationModel = new PublicationModel();
        $this->session = session(); // Inicializar la sesión
        helper(['form', 'url']);
    }

    // Función INDEX actualizada
    public function index()
    {
        // Redirigir si no ha iniciado sesión
        if (!$this->session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $model = new PublicationModel();

        // Usamos el nuevo método show() para obtener los nombres
        $data['posts'] = $model->show();

        echo view('header');
        echo view('publication/all', $data);
    echo view('footer');
}

public function add()
{
    // 1. Redirigir si no ha iniciado sesión
    if (!$this->session->get('user_id')) {
        return redirect()->to(base_url('/'));
    }

    // 2. Definir las reglas de validación
    $rules = ['content' => 'required'];

    // 3. Ejecutar la validación
    if (!$this->validate($rules)) {

        // 4. Si la validación falla (ej. campo vacío), redirige
        //    DE VUELTA y lleva los errores.
        return redirect()->to(base_url('/publication'))
                         ->withInput() // Mantiene los datos antiguos (si los hubiera)
                         ->with('validation', $this->validator); // Pasa el objeto validador con los errores
    }

    // 5. Si la validación PASA, guarda los datos
    $model = new PublicationModel();
    $model->save([
        'content' => $this->request->getPost('content'),
        'user'    => $this->session->get('user_id')
    ]);

    // 6. Redirige a la lista (¡con éxito!)
    return redirect()->to(base_url('/publication'));
}

// Función EDIT del tutorial
    public function edit($id)
    {
        // Redirigir si no ha iniciado sesión
        if (!$this->session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $model = new PublicationModel();
        $data['post'] = $model->get($id);

        // Verificar que el usuario sea el dueño del post
        if ($data['post']['user'] != $this->session->get('user_id')) {
            return redirect()->to(base_url('/publication'))->with('error', 'No tienes permiso para editar este post.');
        }

        if ($this->request->getMethod() === 'post' && $this->validate(['content' => 'required'])) {
            $model->save([
                'id'      => $id,
                'content' => $this->request->getPost('content')
            ]);
            return redirect()->to(base_url('/publication'));
        }

        echo view('header');
        echo view('publication/edit', $data); // Necesitaríamos crear esta vista
        echo view('footer');
    }

    // Función DELETE del tutorial
    public function delete($id)
    {
        // Redirigir si no ha iniciado sesión
        if (!$this->session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $model = new PublicationModel();
        $post = $model->get($id);

        // Verificar que el usuario sea el dueño del post
        if ($post && $post['user'] == $this->session->get('user_id')) {
            $model->delete($id);
        }

        return redirect()->to(base_url('/publication'));
    }
}
