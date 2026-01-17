<?php
namespace app\controllers;

use yii\web\Controller;

class FormController extends Controller
{
    public function actionFormMagang()
    {
        return $this->render('form-magang');
    }
    public function actionFormKatalog()
    {
        return $this->render('form-katalog');
    }
    public function actionFormDemoProject()
    {
        return $this->render('form-demo-project');
    }
    public function actionFormKunjunganKantor()
    {
        return $this->render('form-kunjungan-kantor');
    }
}
