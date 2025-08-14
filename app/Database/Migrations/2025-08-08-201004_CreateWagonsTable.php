<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWagonsTable extends Migration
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
            'coaster_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'nazwa' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'ilosc_miejsc' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            // USUŃ predkosc_wagonu - prędkość jest teraz na poziomie kolejki
            'aktywny' => [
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
        $this->forge->addForeignKey('coaster_id', 'coasters', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('wagons');
    }

    public function down()
    {
        $this->forge->dropTable('wagons');
    }
}
