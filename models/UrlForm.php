<?php
namespace app\models;

use yii\base\Model;

class UrlForm extends Model
{
    public $url;

    public function rules()
    {
        return [
            ['url', 'required'],
            ['url', 'url', 'defaultScheme' => 'http', 'message' => 'Неверный формат URL'],
            ['url', 'validateUrlAccessible'],
        ];
    }

    public function validateUrlAccessible($attribute, $params)
    {
        $ch = curl_init($this->url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 0 || $httpCode >= 400) {
            $this->addError($attribute, 'Данный URL не доступен');
        }
    }
}