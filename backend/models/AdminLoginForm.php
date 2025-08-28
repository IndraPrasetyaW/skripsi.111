<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use backend\models\Admin; // AR untuk tabel admin

class AdminLoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_admin = false;

    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $admin = $this->getAdmin();
            if (!$admin || !Yii::$app->security->validatePassword($this->password, $admin->password_hash)) {
                $this->addError($attribute, 'Username atau password salah.');
            }
        }
    }

    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getAdmin(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }
        return false;
    }

    protected function getAdmin()
    {
        if ($this->_admin === false) {
            $this->_admin = Admin::findOne(['username' => $this->username]);
        }
        return $this->_admin;
    }
}
