<?php

namespace frontend\controllers;


use Yii;
use yii\web\Controller;
use yii\httpclient\Client;
use yii\web\Response;
use yii\web\BadRequestHttpException;

/**
 * Bookmark controller
 */
class BookmarkController extends Controller
{
    /**
     * Displays categorypage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index', [
            'bookmarks' => \common\models\BookmarkLikes::find()->where(['bookmark' => 1, 'user_id' => Yii::$app->user->id])->all(),
            'likes' => \common\models\BookmarkLikes::find()->where(['likes' => 1, 'user_id' => Yii::$app->user->id])->all(),
            'dislikes' => \common\models\BookmarkLikes::find()->where(['likes' => 2, 'user_id' => Yii::$app->user->id])->all(),
        ]);
    }

    public function actionSave()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            throw new BadRequestHttpException('Invalid request');
        }

        $article = Yii::$app->request->post('article');
        $type = Yii::$app->request->post('type');
        $userId = Yii::$app->user->id;
        
        $sourceId = $article['source']['id'] ?? null;
        $sourceName = $article['source']['name'] ?? null;
        $author = $article['author'] ?? null;
        $title = $article['title'] ?? null;
        $description = $article['description'] ?? null;
        $url = $article['url'] ?? null;
        $urlToImage = $article['urlToImage'] ?? null;
        $publishedAt = $article['publishedAt'] ?? null;
        $content = $article['content'] ?? null;

        $existing = \common\models\BookmarkLikes::find()
            ->where(['title' => $title, 'user_id' => Yii::$app->user->id])
            ->one();

        if ($existing !== null) {
            if ($type == 'bookmark')
                $existing->bookmark = $existing->bookmark == 1 ? 0 : 1;
        if ($type == 'like')
                $existing->likes = $existing->likes == 1 ? 0 : 1;
        if ($type == 'dislike')
                $existing->likes = $existing->likes == 2 ? 0 : 2;

            $existing->save();
            return ['success' => true, 'message' => $type.' updated!'];
        }

        $model = new \common\models\BookmarkLikes();
        $model->user_id = $userId;
        $model->source_id = $sourceId;
        $model->source_name = $sourceName;
        $model->title = $title;
        $model->description = $description;
        $model->url = $url;
        $model->url_to_image = $urlToImage;
        $model->published_at = $publishedAt;
        $model->content = $content;
        if ($type == 'bookmark')
            $model->bookmark = 1;
        if ($type == 'like')
            $model->likes = 1;
        if ($type == 'dislike')
            $model->likes = 2;

        if ($model->save()) {
            return ['success' => true, 'message' => $type.' dibookmark'];
        } else {
            return ['success' => false, 'message' => 'Gagal menyimpan', 'errors' => $model->errors];
        }
    }

    public function actionCheck()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            throw new BadRequestHttpException('Invalid request');
        }

        $iArticle = Yii::$app->request->post('article');
        $article = json_decode($iArticle);
        $title = $article->title ?? null;

        $data = \common\models\BookmarkLikes::find()->where(['title' => $title, 'user_id' => Yii::$app->user->id])->one();

        return [
            'status' => 'success',
            'data' => $data,
        ];
    }
}
