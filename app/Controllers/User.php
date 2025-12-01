<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
// --- IMPORTANTE: Añadir estas líneas para que funcionen los reportes ---
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
// -----------------------------------------------------------------------

class User extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session(); // Inicializa la sesión
        helper(['form', 'url']); // Carga helpers de formulario y URL
    }

    // Muestra la lista de usuarios
    public function index()
    {
        // Redirigir si no ha iniciado sesión (protege el acceso a la lista de usuarios)
        // if (!$this->session->get('user_id')) {
        //     return redirect()->to(base_url('/'));
        // }

        $data = [
            'users' => $this->userModel->findAll(), // Obtiene todos los usuarios
            'title' => 'Lista de Usuarios'
        ];
        echo view('users/list', $data);
    }

    // Muestra el formulario para crear un nuevo usuario
    public function create()
    {
        // IMPORTANTE: NO debe haber verificación de sesión aquí,
        // porque es para usuarios nuevos que aún no han entrado.

        $data['title'] = 'Crear Nuevo Usuario';
        // Asegúrate de que cargue el header y footer también para que se vea bien
        echo view('header');
        echo view('users/create', $data);
        echo view('footer');
    }

    // Guarda un nuevo usuario en la base de datos
    public function store()
    {
        $rules = [
            'firstname' => 'required|min_length[3]|max_length[20]',
            'lastname'  => 'required|min_length[3]|max_length[20]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[6]|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Guardamos el usuario y asignamos el rol por defecto 'user'
        $this->userModel->save([
            'firstname' => $this->request->getPost('firstname'),
            'lastname'  => $this->request->getPost('lastname'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'role'      => 'user' // <-- IMPORTANTE: Asignar rol por defecto
        ]);

        // Asegura que no haya sesiones viejas interfiriendo
        session()->destroy();

        // Redirigir al login con mensaje de éxito
        return redirect()->to(base_url('/'))->with('success', 'Usuario creado correctamente. ¡Ahora puedes iniciar sesión!');
    }

    // Muestra el formulario para editar un usuario existente
    public function edit($id = null)
    {
        // Redirigir si no ha iniciado sesión
        if (!$this->session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('No se encontró el usuario con ID: ' . $id);
        }

        $data = [
            'user'  => $user,
            'title' => 'Editar Usuario'
        ];
        echo view('users/edit', $data);
    }

    // Actualiza un usuario en la base de datos
    public function update($id = null)
    {
        // Redirigir si no ha iniciado sesión
        if (!$this->session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $rules = [
            'firstname' => 'required|min_length[3]|max_length[20]',
            'lastname'  => 'required|min_length[3]|max_length[20]',
            'email'     => 'required|valid_email|is_unique[users.email,id,' . $id . ']',
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'required|min_length[6]|max_length[20]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id'        => $id,
            'firstname' => $this->request->getPost('firstname'),
            'lastname'  => $this->request->getPost('lastname'),
            'email'     => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        $this->userModel->save($data);

        return redirect()->to(base_url('user'))->with('success', 'Usuario actualizado correctamente.');
    }

    // Elimina un usuario de la base de datos
    public function delete($id = null)
    {
        // Redirigir si no ha iniciado sesión
        if (!$this->session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $this->userModel->delete($id);
        return redirect()->to(base_url('user'))->with('success', 'Usuario eliminado correctamente.');
    }

    /**
     * Procesa el formulario de login.
     */
    public function login()
    {
        $model = new UserModel();

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('/'))
                             ->withInput()
                             ->with('validation', $this->validator);
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->login($email, $password);

        if ($user) {
            session()->set([
                'user_id'   => $user['id'],
                'user_name' => $user['firstname'],
                'user_role' => $user['role'],
            ]);
            
            // Redirigir según el rol
            if ($user['role'] === 'admin') {
                return redirect()->to(base_url('/admin')); // Redirigir a un nuevo panel de admin
            } else {
                return redirect()->to(base_url('/dashboard')); // Usuarios normales a su dashboard
            }
        } else {
            // --- AÑADIDO: Manejo si el login falla ---
            session()->setFlashdata('login_error', 'Los datos ingresados no son correctos.');
            return redirect()->to(base_url('/'));
        }
    } // <--- ¡ESTA ERA LA LLAVE QUE FALTABA!

    /**
     * Cierra la sesión del usuario.
     */
    public function logout()
    {
        $this->session->destroy(); // Destruye todos los datos de la sesión
        return redirect()->to(base_url('/')); // Redirige a la home (login)
    }

    // Exportar a Excel
    public function exportExcel() {
        if (!session()->get('user_id')) return redirect()->to('/');
        
        $users = $this->userModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Encabezados
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nombre');
        $sheet->setCellValue('C1', 'Apellido');
        $sheet->setCellValue('D1', 'Email');

        // Datos
        $row = 2;
        foreach ($users as $user) {
            $sheet->setCellValue('A' . $row, $user['id']);
            $sheet->setCellValue('B' . $row, $user['firstname']);
            $sheet->setCellValue('C' . $row, $user['lastname']);
            $sheet->setCellValue('D' . $row, $user['email']);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="usuarios.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    // Exportar a PDF
    public function exportPdf() {
        if (!session()->get('user_id')) return redirect()->to('/');
        
        $data['users'] = $this->userModel->findAll();
        
        // Usamos una vista simple para el PDF (sin header/footer complejos)
        $html = view('users/pdf_list', $data);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("lista_usuarios.pdf", ["Attachment" => true]);
    }
}
