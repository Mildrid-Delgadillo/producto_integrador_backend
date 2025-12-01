<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false; // No usamos borrado suave

    protected $allowedFields = ['firstname', 'lastname', 'email', 'password', 'role'];

    // --- ¡¡VERIFICA ESTAS LÍNEAS!! ---
    // Aquí es donde se engancha el callback hashPassword
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];
    // --- FIN VERIFICACIÓN ---

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    // --- ¡¡VERIFICA ESTA FUNCIÓN!! ---
    // Esta es la función que hashea la contraseña
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
    // --- FIN VERIFICACIÓN ---

    /**
     * Verifica el email y la contraseña del usuario.
     * Esta es la versión SEGURA de login.
     */
    public function login($email, $password)
    {
        $user = $this->where('email', $email)->first();

        if ($user === null) {
            return false; // Usuario no encontrado
        }

        if (password_verify($password, $user['password'])) {
            return $user; // Éxito
        }

        return false; // Contraseña incorrecta
    }
}