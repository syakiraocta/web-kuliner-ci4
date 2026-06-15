<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedAtToTables extends Migration
{
public function up()
{
    $fields = [
        'deleted_at' => [
            'type' => 'DATETIME',
            'null' => true,
            'after' => 'updated_at',
        ],
    ];

    foreach (['user', 'product', 'transaction', 'transaction_detail'] as $table) {
        if ($this->db->tableExists($table) && ! $this->db->fieldExists('deleted_at', $table)) {
            $this->forge->addColumn($table, $fields);
        }
    }
}

public function down()
{
    foreach (['user', 'product', 'transaction', 'transaction_detail'] as $table) {
        if ($this->db->tableExists($table) && $this->db->fieldExists('deleted_at', $table)) {
            $this->forge->dropColumn($table, 'deleted_at');
        }
    }
}
}