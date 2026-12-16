<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJobsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'JOB_ID' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'JOB_TITLE' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'JOB_SKILL' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'JOB_QUAL' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'JOB_ROLES' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'G_FORM_LINK_INT' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
            ],
            'G_FORM_LINK_JOB' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
            ],
            'OPENING_COUNT' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'null'       => false,
            ],
        ]);

        $this->forge->addKey('JOB_ID', true);
        $this->forge->createTable('jobs_table', true);
    }

    public function down()
    {
        $this->forge->dropTable('jobs_table', true);
    }
}
