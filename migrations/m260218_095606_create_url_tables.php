<?php

use yii\db\Migration;

class m260218_095606_create_url_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('url', [
            'id' => $this->primaryKey(),
            'original_url' => $this->string(2048)->notNull(),
            'short_code' => $this->string(50)->notNull()->unique(),
            'hits' => $this->integer()->defaultValue(0),
            'created_at' => $this->dateTime(),
            'updated_at' => $this->dateTime(),
        ]);

        $this->createTable('url_log', [
            'id' => $this->primaryKey(),
            'url_id' => $this->integer()->notNull(),
            'ip_address' => $this->string(45),
            'created_at' => $this->dateTime(),
        ]);

        $this->addForeignKey('fk_url_log_url', 'url_log', 'url_id', 'url', 'id', 'CASCADE', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_url_log_url', 'url_log');
        $this->dropTable('url_log');
        $this->dropTable('url');
    }
}
