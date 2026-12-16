<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePackagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'PACKAGE_ID' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'HIDDEN' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'null'       => false,
            ],
            'SLUG' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'LOCATION' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
            ],
            'STATE' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'COUNTRY' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'PICKNDROP' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'WHATSAPP_LINK' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'HOTEL_IMG_LINK' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'PACKAGE_DAYS' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'STAY' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'DURATION' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'PACKAGE_TYPE' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'AGE_LIMIT' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'CATEGORY' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'TAGS' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'BADGE' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'FAVORITE_COUNT' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'null'       => false,
            ],
            'VISIT_COUNT' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'null'       => false,
            ],
            'PACKAGE_PDF' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'WEEKEND' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'UPCOMING' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'null'       => false,
            ],
            'INCLUSION' => [
                'type' => 'LONGTEXT',
                'null' => false,
            ],
            'EXCLUSION' => [
                'type' => 'LONGTEXT',
                'null' => false,
            ],
            'PACK_IT' => [
                'type' => 'LONGTEXT',
                'null' => false,
            ],
            'PACKAGE_NAME' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'PACKAGE_IMAGE' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'PACKAGE_THUMBNAIL' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'SPACIAL_OFFER' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'BOOKING_AMOUNT' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'REQUEST_PRICE' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'null'       => false,
            ],
            'PRICE_1' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'PRICE_2' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'PRICE_3' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'PRICE_4' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'PRICE_5' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'S_PRICE_1' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'S_PRICE_2' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'S_PRICE_3' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'S_PRICE_4' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'S_PRICE_5' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT_PRICE_1' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT_PRICE_2' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT_PRICE_3' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT_PRICE_4' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT_PRICE_5' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT2_PRICE_1' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT2_PRICE_2' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT2_PRICE_3' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT2_PRICE_4' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'WT2_PRICE_5' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'INFO_P1' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'INFO_P2' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'INFO_P3' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'INFO_P4' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'INFO_P5' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'HEAD_PRICE' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'HEAD_WTPRICE' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'HEAD_WT2PRICE' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'TRIP_HIGHLIGHT' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'META_DESC' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'CUSTOM_TRIP' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'null'       => false,
            ],
            'DATES' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'MEDIA' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'IMAGE_1' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'IMAGE_2' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'IMAGE_3' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'IMAGE_4' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'PACKAGE_MISC' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'PACKAGE_TNC' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'PACKAGE_FAQ' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('PACKAGE_ID', true);
        $this->forge->addUniqueKey('SLUG');
        $this->forge->createTable('packages', true);
    }

    public function down()
    {
        $this->forge->dropTable('packages', true);
    }
}
