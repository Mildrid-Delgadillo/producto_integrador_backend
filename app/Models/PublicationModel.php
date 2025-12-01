<?php 

namespace App\Models;

use CodeIgniter\Model;

class PublicationModel extends Model
{
    // ¡¡AÑADE ESTA LÍNEA!! Define la tabla principal para este modelo.
    protected $table      = 'publication';

    // ¡¡AÑADE ESTA LÍNEA!! Define los campos que permitimos que se modifiquen en la base de datos.
    protected $allowedFields = ['content', 'user']; // Estas son las columnas de tu tabla 'publication'

    /**
     * Función para obtener publicaciones.
     * Si no se pasa ID, las obtiene todas.
     * Si se pasa un ID, obtiene solo esa.
     */
    public function get($id = false)
    {
        if ($id === false) {
            return $this->findAll(); // Corresponde a SELECT * FROM publication
        }

        return $this->asArray()
                    ->where(['id' => $id]) // Corresponde a WHERE id = $id
                    ->first(); //
    }

    /**
     * Obtiene todas las publicaciones y las une con la tabla 'users'
     * para obtener el nombre del autor.
     * [cite_start](Basado en el tutorial [cite: 481-498], pero corregido para usar 'publication' y 'users')
     */
    public function show()
    {
        $db = \Config\Database::connect();

        // Usar la tabla 'publication' (no 'post')
        $builder = $db->table('publication'); 

        // Unir con la tabla 'users' (plural, como la creamos)
        // y seleccionar 'firstname' (como existe en nuestra tabla 'users')
        $builder->select('publication.*, users.firstname as name'); 

        // Unir 'users.id' con 'publication.user' (como los creamos)
        $builder->join('users', 'users.id = publication.user'); 

        $builder->orderBy('publication.id', 'DESC');
        return $builder->get()->getResultArray();
    }
}