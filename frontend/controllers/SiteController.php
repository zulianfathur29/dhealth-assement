<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\SignupForm;
use yii\httpclient\Client;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $search = Yii::$app->request->get('search', '');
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
                'country' => 'us',
                'pageSize' => '11',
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
            'articles' => $articles,
        ]);
    }

    /**
     * Displays categorypage.
     *
     * @return mixed
     */
    public function actionCategory($category)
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

        return $this->render('articles', [
            'category' => $category,
            'articles' => $articles,
        ]);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post())) {
            $email = $model->email;

            $cacheKey = 'login_attempts_' . md5($email);
            $attemptData = Yii::$app->cache->get($cacheKey);

            if ($attemptData && isset($attemptData['blocked_until']) && time() < $attemptData['blocked_until']) {
                $remaining = ceil(($attemptData['blocked_until'] - time()) / 60);
                Yii::$app->session->setFlash('error', "Akun Anda diblokir sementara. Coba lagi dalam {$remaining} menit.");
                return $this->render('login', ['model' => $model]);
            }

            if ($model->login()) {
                Yii::$app->cache->delete($cacheKey); // reset percobaan
                return $this->goBack();
            }

            if (!$attemptData) {
                $attemptData = [
                    'count' => 1,
                    'first_attempt' => time(),
                    'blocked_until' => null,
                ];
            } else {
                $attemptData['count']++;
            }

            if ($attemptData['count'] >= 3 && (time() - $attemptData['first_attempt']) <= 300) {
                $attemptData['blocked_until'] = time() + 300; 
                Yii::$app->session->setFlash('error', 'Akun Anda diblokir selama 5 menit karena terlalu banyak percobaan gagal.');
            } else {
                Yii::$app->session->setFlash('error', 'Email atau password salah.');
            }

            Yii::$app->cache->set($cacheKey, $attemptData, 300);
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignup()
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->setFlash('success', 'Thank you for registration. Please check your inbox for verification email.');
            return $this->goHome();
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }
}
