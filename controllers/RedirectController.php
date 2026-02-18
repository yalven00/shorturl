<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Url;
use app\models\UrlLog;

class RedirectController extends Controller
{
    public function actionGo($code)
    {
        $url = Url::findOne(['short_code' => $code]);
        if (!$url) {
            throw new NotFoundHttpException('Ссылка не найдена');
        }

        $log = new UrlLog();
        $log->url_id = $url->id;
        $log->ip_address = Yii::$app->request->userIP;
        $log->save();

        $url->updateCounters(['hits' => 1]);
        return $this->redirect($url->original_url);
    }
}