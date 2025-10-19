<?php

use yii\db\Migration;

class m181025_202524_bookmark_likes extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // https://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('bookmark_likes', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'source_id' => $this->string(),
            'source_name' => $this->string(),
            'author' => $this->string(),
            'title' => $this->string(),
            'description' => $this->text(),
            'url' => $this->string(),
            'url_to_image' => $this->string(),
            'published_at' => $this->string(),
            'content' => $this->text(),
            'bookmark' => $this->integer(),
            'likes' => $this->integer(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);
    }

    public function down()
    {
        $this->dropTable('bookmark_likes');
    }
}
