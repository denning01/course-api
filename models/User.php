<?php

namespace app\models;

use yii\db\ActiveRecord;
use Yii;

class User extends ActiveRecord
{
    //this code creates the table user
    public static function tableName()
    {
        return 'user';
    }

    //this here creates the rules for the table

    public function rules()
    {
        return [
            [['username', 'password_hash'], 'required'],//the password and username is required
            ['username', 'unique'],
        ];
    }

    //this then takes the password and hashes it for security purposes
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    //the password  is then validated

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }
}
