<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCouponsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'Coupon_ID' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'Coupon_Code' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'Coupon_Type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'Coupon_Worth' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => '0.00',
                'null'       => false,
            ],
            'Coupon_Personal' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'Coupon_Validity' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'Coupon_Count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'null'       => false,
            ],
        ]);

        $this->forge->addKey('Coupon_ID', true);
        $this->forge->addUniqueKey('Coupon_Code');
        $this->forge->createTable('coupons_table', true);
    }

    public function down()
    {
        $this->forge->dropTable('coupons_table', true);
    }
}
