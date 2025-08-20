<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddClass extends Migration
{
    public function up()
    {
        //add class table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'class_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            //enum jadwal
            'schedule' => [
                'type' => 'ENUM',
                'constraint' => ['Pagi', 'Siang', 'Sore'],
                'default' => 'Pagi',
            ],
            //enum pukul
            'time' => [
                'type' => 'ENUM',
                'constraint' => ['08:00', '10:00', '13:00','15:00','20:00'],
                'default' => '08:00',
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('classes');
    }

    public function down()
    {
        //drop the classes table
        $this->forge->dropTable('classes', true);
    }
}
