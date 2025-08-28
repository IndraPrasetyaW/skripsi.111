<?php

namespace common\models;

use Yii;
use yii\base\Model;
use common\models\User;

class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;

    public function rules()
    {
        return [
            [['username', 'email', 'password'], 'required'],
            ['email', 'email'],
            [['username', 'email'], 'string', 'max' => 255],
            ['username', 'unique', 'targetClass' => User::class, 'message' => 'Username sudah digunakan.'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Email sudah digunakan.'],
            ['password', 'string', 'min' => 6],
        ];
    }

    public function signup()
    {
        if (!$this->validate()) return null;

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->status = 10; // ✅ Tambahkan ini agar user aktif

        return $user->save() ? $user : null;
    }
}
