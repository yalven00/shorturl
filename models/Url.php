<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Url extends ActiveRecord
{
    public static function tableName()
    {
        return 'url';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['original_url', 'short_code'], 'required'],
            [['original_url'], 'string', 'max' => 2048],
            [['short_code'], 'string', 'max' => 50],
            [['short_code'], 'unique'],
        ];
    }


    public static function generateUniqueShortCode()
    {
        $length = 8;
        $characters = '0123456789abcdefghijkds89lmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[rand(0, $charactersLength - 1)];
            }
        } while (static::findOne(['short_code' => $code]));

        return $code;
    }

  
    public function getQrCode()
    {
        $url = \yii\helpers\Url::to(['redirect/go', 'code' => $this->short_code], true);
        $qrCode = new \Endroid\QrCode\QrCode($url);
        return $qrCode->writeString();
    }
}