<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeskripsiToMakananTable extends Migration
{
    public function up()
    {
        $fields = [
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'nama_makanan',
            ],
        ];

        $this->forge->addColumn('makanan', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('makanan', 'deskripsi');
    }
}
