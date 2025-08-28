<?php

namespace frontend\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "lapangan".
 *
 * @property int $id
 * @property string $nama_lapangan
 * @property string $lokasi
 * @property string $keterangan
 * @property string $fasilitas
 * @property int $harga
 * @property string|null $gambar
 */
class Lapangan extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'lapangan';
    }

    public function rules()
    {
        return [
            [['nama_lapangan', 'lokasi', 'keterangan', 'fasilitas', 'harga'], 'required'],
            [['harga'], 'integer'],
            [['nama_lapangan', 'lokasi', 'keterangan', 'fasilitas', 'gambar',], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama_lapangan' => 'Nama Lapangan',
            'lokasi' => 'Lokasi',
            'keterangan' => 'Keterangan',
            'fasilitas' => 'Fasilitas',
            'harga' => 'Harga',
            'gambar' => 'Gambar',
        ];
    }

    /**
     * Upload gambar lapangan
     */
    public function uploadGambar()
    {
        $uploadedImage = UploadedFile::getInstance($this, 'gambar');
        if ($uploadedImage) {
            $fileName = uniqid() . '.' . $uploadedImage->extension;
            $uploadPath = Yii::getAlias('@webroot/uploads/' . $fileName);

            if ($uploadedImage->saveAs($uploadPath)) {
                $this->gambar = $fileName;
                return true;
            }
        }
        return false;
    }

    /**
     * Get URL gambar
     */
    public function getGambarUrl()
    {
        if ($this->gambar && file_exists(Yii::getAlias('@webroot/uploads/' . $this->gambar))) {
            return Yii::getAlias('@web/uploads/' . $this->gambar);
        }
        return null;
    }
}
