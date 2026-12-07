<?php

namespace App\Models;

use CodeIgniter\Model;

class AsignacionesModel extends Model
{
    protected $table      = 'asignaciones';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'participante_id',
        'destinatario_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $dateFormat    = 'datetime';
}
