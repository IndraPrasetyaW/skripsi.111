<?php

namespace frontend\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "booking".
 *
 * @property int $id
 * @property string|null $order_id
 * @property int $lapangan_id
 * @property string $nama_lapangan
 * @property string $tanggal
 * @property string $jam
 * @property string|null $start_time
 * @property string|null $end_time
 * @property string $status
 * @property string|null $reserved_until
 * @property string|null $paid_at
 * @property string|null $created_at
 */
class Booking extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'booking';
    }

    public function behaviors()
    {
        return [
            // Kita tidak mengisi paid_at otomatis — hanya created_at.
            // Jika DB sudah pakai DEFAULT CURRENT_TIMESTAMP, behavior ini opsional.
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['lapangan_id', 'nama_lapangan', 'tanggal', 'jam', 'status'], 'required'],
            [['lapangan_id'], 'integer'],
            [['tanggal', 'start_time', 'end_time', 'reserved_until', 'paid_at', 'created_at'], 'safe'],
            [['nama_lapangan', 'jam', 'status', 'order_id'], 'string', 'max' => 255],
            [['order_id'], 'unique', 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order ID',
            'lapangan_id' => 'Lapangan ID',
            'nama_lapangan' => 'Nama Lapangan',
            'tanggal' => 'Tanggal',
            'jam' => 'Jam',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'status' => 'Status',
            'reserved_until' => 'Reserved Until',
            'paid_at' => 'Paid At',
            'created_at' => 'Created At',
        ];
    }

    public function getLapangan()
    {
        return $this->hasOne(Lapangan::className(), ['id' => 'lapangan_id']);
    }
}
