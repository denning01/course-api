<?php

namespace app\models;

use yii\db\ActiveRecord;

class Job extends ActiveRecord
{
    public static function tableName()
    {
        return 'job';
    }

    public function rules()
    {
        return [
            [['name', 'link', 'description'], 'required'],
            ['link', 'url'], // validates that it's a valid URL
            [['name', 'description'], 'string', 'max' => 255],
        ];
    }
}
