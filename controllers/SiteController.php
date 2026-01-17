<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use yii\httpclient\Client;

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
                'only' => ['logout'],
                'rules' => [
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
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */




    public function actionIndex()
    {
        $page = Yii::$app->request->get('page', 1); 
        $perPage = 9;
        $skip = ($page - 1) * $perPage;
        // $newsApiUrl = 'https://dummyjson.com/posts?limit=10';
        $newsApiUrl = "https://dummyjson.com/posts?limit={$perPage}&skip={$skip}"; 
        $newsJsonData = @file_get_contents($newsApiUrl);
        $newsData = json_decode($newsJsonData);
        $newsPosts = $newsData->posts ?? [];
        $totalPosts = $newsData->total ?? 0;
        $totalPages = ceil($totalPosts / $perPage);



        $path = Yii::getAlias('@webroot/assets/img/klien');
        $urlPath = Yii::getAlias('@web/assets/img/klien');
    
        $clients = [];
        foreach (glob($path . '/*.png') as $file) {
            $filename = basename($file);
    
            $namePart = preg_replace('/^[0-9a-f]+_logo_/i', '', $filename);
            $namePart = preg_replace('/\..+$/', '', $namePart);
            $namePart = str_replace(['_kab', '_kota', '_prov'], '', $namePart);
            $namePart = ucwords(str_replace('_', ' ', $namePart));
    
            $clients[] = [
                'logo' => $urlPath . '/' . $filename,
                'nama' => $namePart,
                'sosmed' => [
                    'facebook' => '#',
                    'instagram' => '#',
                    'twitter' => '#',
                ],
            ];
        }

        $services = [
            [
                'title' => 'Web Design',
                'description' => 'Kami menghadirkan layanan desain website profesional untuk berbagai kebutuhan, mulai dari Pemerintah Daerah, Kota, Provinsi, OPD, hingga institusi dan perusahaan. Setiap website dirancang modern, responsif, dan mudah digunakan, sehingga mampu memperkuat citra sekaligus mempermudah interaksi dengan masyarakat maupun pelanggan.',
                'image' => '/assets/img/services/bg-web-design.webp',
            ],
            [
                'title' => 'Networking',
                'description' => 'Kami menyediakan solusi jaringan lengkap meliputi layanan domain, hosting, hingga VPS. Dengan infrastruktur yang handal, bisnis maupun instansi Anda akan selalu terkoneksi secara aman, cepat, dan stabil, mendukung kebutuhan digital tanpa hambatan.',
                'image' => '/assets/img/services/bg-networking.webp',
            ],
            [
                'title' => 'Corporate',
                'description' => 'Kami mengembangkan sistem e-BC (Beauty Contest) yang membantu pengelolaan dana investasi mitra bank dengan lebih transparan, efisien, dan profesional. Solusi ini dirancang untuk meningkatkan kepercayaan serta memperkuat tata kelola perusahaan Anda.',
                'image' => '/assets/img/services/bg-corporate.webp',
            ],
            [
                'title' => 'E-Government',
                'description' => 'Kami menghadirkan berbagai aplikasi pemerintahan digital, seperti e-MONEV, e-SAKIP, SIMPEG, e-Kinerja, dan lainnya. Semua sistem dirancang untuk mendukung transparansi, akuntabilitas, serta peningkatan kinerja aparatur pemerintahan di era digital.',
                'image' => '/assets/img/services/bg-e-government.webp',
            ],
            [
                'title' => 'System Integration',
                'description' => 'Kami menawarkan layanan integrasi sistem untuk menghubungkan berbagai aplikasi penting, seperti Presensi Mobile, e-Kinerja-TPP, SIMPEG-SIASN, hingga SIMPUS-SATU SEHAT. Dengan integrasi ini, data dapat mengalir lebih efektif dan mendukung pengambilan keputusan yang lebih cepat.',
                'image' => '/assets/img/services/bg-system-integration.webp',
            ],
            [
                'title' => 'Mobile Application',
                'description' => 'Kami mengembangkan aplikasi mobile inovatif yang dirancang sesuai kebutuhan, mulai dari e-Presensi, e-Kinerja, e-Irigasi, hingga SIAGA BENCANA BPBD. Setiap aplikasi dibuat agar mudah digunakan, praktis, serta membantu mempercepat akses informasi kapan pun dan di mana pun.',
                'image' => '/assets/img/services/bg-mobile-application.webp',
            ],
        ];

        return $this->render('index', [
            'newsPosts' => $newsPosts,
            'clients'   => $clients,
            'services' => $services,
            'totalPages'  => $totalPages,
            'currentPage' => $page,
        ]);




    }

        public function actionBeritaDetail($id)
    {
        // Ambil data berita dari API dummyjson
        $newsApiUrl = "https://dummyjson.com/posts/{$id}";
        $newsJsonData = @file_get_contents($newsApiUrl);
        $newsPost = json_decode($newsJsonData);

        if (!$newsPost) {
            throw new \yii\web\NotFoundHttpException("Berita tidak ditemukan.");
        }

        return $this->render('berita-detail', [
            'newsPost' => $newsPost,
        ]);
    }

    // public function actionKabupaten()
    // {

    //     return $this->render('index', [
    //         'kabupaten' => $kabupaten,
    //     ]);
    // }



    

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionHero() {
    $url = "https://boringapi.com/api/v1/photos/";

    $client = new \yii\httpclient\Client();
    $response = $client->get($url)->send();

    $data = [];
    if ($response->isOk) {
        $data = $response->data; // hasil JSON array
    }

    return $this->render('hero', [
        'data' => $data,
    ]);
}


}