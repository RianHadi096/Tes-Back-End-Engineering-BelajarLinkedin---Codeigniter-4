<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddClassColumn extends Migration
{
    public function up()
    {
        //add column for day
        $this->forge->addColumn('classes', [
            'day' => [
                'type' => 'ENUM',
                'constraint' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
                'default' => 'Senin',
            ],
        ]);
    }

    public function down()
    {
        //drop column for day
        $this->forge->dropColumn('classes', 'day');
    }
}
