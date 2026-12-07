<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAsignaciones extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'participante_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'destinatario_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);

        // Cada participante solamente puede regalar una vez
        $this->forge->addUniqueKey('participante_id');

        // Cada persona solamente puede recibir un regalo
        $this->forge->addUniqueKey('destinatario_id');

        $this->forge->addForeignKey(
            'participante_id',
            'participantes',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'destinatario_id',
            'participantes',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('asignaciones', true);
    }

    public function down()
    {
        $this->forge->dropTable('asignaciones', true);
    }
}