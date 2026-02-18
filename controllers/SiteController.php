<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\UrlForm;
use app\models\Url;

class SiteController extends Controller
{
    public function actionIndex()
    {
        $model = new UrlForm();
        return $this->render('index', ['model' => $model]);
    }

 
    public function actionCreate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = new UrlForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $url = Url::findOne(['original_url' => $model->url]);
            if (!$url) {
                $url = new Url();
                $url->original_url = $model->url;
                $url->short_code = Url::generateUniqueShortCode();
                $url->save();
            }
            
            $qrData = $url->getQrCode();
            $qrBase64 = base64_encode($qrData);

            $shortUrl = Yii::$app->urlManager->createAbsoluteUrl(['redirect/go', 'code' => $url->short_code]);

            return [
                'success' => true,
                'qr' => $qrBase64,
                'short_url' => $shortUrl,
            ];
        } else {
            return [
                'success' => false,
                'errors' => $model->getErrors(),
            ];
        }
    }
}