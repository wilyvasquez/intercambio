<?php

namespace App\Models;

use CodeIgniter\Model;

class ParticipantesModel extends Model
{
    protected $table            = 'participantes';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';

    protected $allowedFields = [
        'nombre',
        'token'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
}