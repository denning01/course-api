<?php

namespace app\models;

use yii\db\ActiveRecord;

class Course extends ActiveRecord
{
    //here the table course is created
    public static function tableName()
    {
        return 'course';
    }
//the rules for the table is then created
    public function rules()
    {
        return [
            [['title'], 'required'], //title is required
            [['description'], 'string'],
            [['instructor'], 'string', 'max' => 255],
        ];
    }
}
