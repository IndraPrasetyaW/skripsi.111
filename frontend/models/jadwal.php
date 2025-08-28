<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;

class Jadwal extends ActiveRecord
{
    public static function tableName()
    {
        return 'jadwal'; // Ganti dengan nama tabel di database kamu
    }

    public function rules()
    {
        return [
            [['jam_mulai', 'jam_selesai'], 'required'],
            [['jam_mulai', 'jam_selesai'], 'string', 'max' => 8],
            [['status'], 'string'],
        ];
    }
}
