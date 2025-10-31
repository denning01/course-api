<?php

namespace app\models;

use yii\db\ActiveRecord;
use Yii;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    // Temporary attribute for receiving plain password
    public $password;

    // Table name
    public static function tableName()
    {
        return 'user';
    }

    // Validation rules
    public function rules()
    {
        return [
            [['username', 'password'], 'required'], // user provides plain password
            ['username', 'unique'],
        ];
    }

    /**
     * Automatically hash password before saving to DB
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (!empty($this->password)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            }
            return true;
        }
        return false;
    }

    /**
     * Validate given password against stored hash
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    // ======================
    // IdentityInterface methods (for Yii & JWT)
    // ======================

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }
}
