<?php
namespace App\Models;
use CodeIgniter\Model;

class ImageModel extends Model
{
    protected $table = 'images';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'file_name', 'file_type'];
    protected $useTimestamps = false;

    // Obtener imágenes de un usuario específico
    public function getByUser($userId)
    {
        return $this->where('user_id', $userId)->orderBy('id', 'DESC')->findAll();
    }
}
