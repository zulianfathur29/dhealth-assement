<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "bookmark_likes".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string|null $source_id
 * @property string|null $source_name
 * @property string|null $author
 * @property string $title
 * @property string|null $description
 * @property string $url
 * @property string|null $url_to_image
 * @property string|null $published_at
 * @property string|null $content
 * @property integer|null $bookmark
 * @property integer|null $likes
 * @property integer $created_at
 * @property integer $updated_at
 */
class BookmarkLikes extends ActiveRecord
{
    public static function tableName()
    {
        return 'bookmark_likes';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => function () {
                    return time();
                },
            ],
        ];
    }

    public function rules()
    {
        return [
            [['user_id', 'title', 'url'], 'required'],
            [['user_id', 'bookmark', 'likes', 'created_at', 'updated_at'], 'integer'],
            [['source_id', 'source_name', 'author', 'title', 'description', 'url', 'url_to_image', 'published_at', 'content'], 'string'],
        ];
    }
}
