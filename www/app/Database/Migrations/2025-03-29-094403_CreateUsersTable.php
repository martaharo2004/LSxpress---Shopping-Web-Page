<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'email'       => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null' => false,
            ],
            'password'    => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null' => false,
            ],
            'money'    => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'createdAt'  => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'updatedAt'  => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', false, [
            'ENGINE' => 'InnoDB',
            'DEFAULT CHARSET' => 'utf8',
            'COLLATE' => 'utf8_general_ci',
        ]);

    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
