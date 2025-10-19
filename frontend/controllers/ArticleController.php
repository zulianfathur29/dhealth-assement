<?php

namespace frontend\controllers;


use Yii;
use yii\web\Controller;
use yii\httpclient\Client;

/**
 * Article controller
 */
class ArticleController extends Controller
{
    /**
     * Displays categorypage.
     *
     * @return mixed
     */
    public function actionIndex($category)
    {
        $search = Yii::$app->request->get('search');

        $apiKey = Yii::$app->params['newsApiKey'] ?? null;
        if (!$apiKey) {
            Yii::error('Missing NewsAPI key in params.php', __METHOD__);
            return [
                'status' => 'error',
                'message' => 'API key not configured',
                'data' => [],
            ];
        }

        $client = new Client();

        $response = $client->createRequest()
            ->setMethod('GET')
            ->setUrl('https://newsapi.org/v2/top-headlines')
            ->addHeaders([
                'User-Agent' => 'dHealth-Assessment',
            ])
            ->setData([
                'q' => $search,
                'category' => $category,
                'sortBy' => 'publishedAt',
                'apiKey' => $apiKey,
            ])
            ->send();

        $articles = [];
        if ($response->isOk) {
            $data = $response->data; 
            $articles = $data['articles'] ?? []; 
        }

        return $this->render('index', [
            'category' => $category,
            'articles' => $articles,
        ]);
    }
}
