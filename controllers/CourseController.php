<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use app\models\Course;
use app\components\JwtHelper;
use yii\web\Response;

class CourseController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    private function getUserId()
    {
        $authHeader = Yii::$app->request->headers->get('Authorization');
        if (!$authHeader) return null;

        list(, $token) = explode(' ', $authHeader);
        $decoded = JwtHelper::decode($token);
        return $decoded->id ?? null;
    }

    public function actionIndex()
    {
        return Course::find()->all();
    }

    public function actionView($id)
    {
        return Course::findOne($id);
    }

    public function actionCreate()
    {
        $userId = $this->getUserId();
        if (!$userId) return ['error' => 'Unauthorized'];

        $data = Yii::$app->request->post();
        $course = new Course();
        $course->attributes = $data;
        $course->created_by = $userId;
        if ($course->save()) return $course;

        return ['errors' => $course->errors];
    }

   public function actionUpdate($id)
{
    $userId = $this->getUserId();
    if (!$userId) return ['error' => 'Unauthorized'];

    $course = Course::findOne($id);
    if (!$course) {
        return ['error' => 'Course not found'];
    }

    // Optional: restrict users to only edit their own courses
    if ($course->created_by != $userId) {
        return ['error' => 'You do not have permission to edit this course'];
    }

    // Decode JSON data from Postman
    $data = json_decode(Yii::$app->request->getRawBody(), true);

    // Load data into model
    $course->load($data, '');

    if ($course->save()) {
        return $course;
    }

    return ['errors' => $course->errors];
}


    public function actionDelete($id)
    {
        $userId = $this->getUserId();
        if (!$userId) return ['error' => 'Unauthorized'];

        $course = Course::findOne($id);
        if (!$course) return ['error' => 'Course not found'];

        $course->delete();
        return ['message' => 'Course deleted'];
    }
}
