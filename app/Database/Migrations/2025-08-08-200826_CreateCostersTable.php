<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateCoastersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nazwa' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'liczba_personelu' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'liczba_klientow' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'dl_trasy' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            // DODAJ PRĘDKOŚĆ DO KOLEJKI
            'predkosc' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'comment' => 'Prędkość kolejki w m/s - wspólna dla wszystkich wagonów'
            ],
            'godziny_od' => [
                'type' => 'TIME',
            ],
            'godziny_do' => [
                'type' => 'TIME',
            ],
            'aktywna' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('coasters');
    }

    public function down()
    {
        $this->forge->dropTable('coasters');
    }
}
