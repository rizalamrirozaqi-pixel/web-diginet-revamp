<?php
namespace app\controllers;

use yii\web\Controller;

class DetailsController extends Controller
{
    public function actionWebDesainDetail()
    {
        return $this->render('web-desain-detail');
    }

    public function actionSystemIntegrationDetail()
    {
        return $this->render('system-integration-detail');
    }

    public function actionNetworkingDetail()
    {
        return $this->render('networking-detail');
    }

    public function actionMobileAppDetail()
    {
        return $this->render('mobile-app-detail');
    }

    public function actionEgovDetail()
    {
        return $this->render('egov-detail');
    }

    public function actionCorporateDetail()
    {
        return $this->render('corporate-detail');
    }
}
