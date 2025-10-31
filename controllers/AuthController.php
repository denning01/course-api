<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use app\models\User;
use app\components\JwtHelper;
use yii\web\Response;

class AuthController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    public function actionRegister()
{
    // read raw JSON from the request body
    $rawBody = Yii::$app->request->getRawBody();
    $data = json_decode($rawBody, true);

    if (!$data || !isset($data['username'], $data['password'])) {
        return ['error' => 'Invalid JSON or missing username/password'];
    }

    $user = new User();
    $user->username = $data['username'];
    $user->setPassword($data['password']);

    if ($user->save()) {
        return ['message' => 'User registered successfully'];
    }

    return ['errors' => $user->errors];
}


    public function actionLogin()
{
    $rawBody = Yii::$app->request->getRawBody();
    $data = json_decode($rawBody, true);

    if (!$data || !isset($data['username'], $data['password'])) {
        return ['error' => 'Invalid JSON or missing username/password'];
    }

    $user = User::findOne(['username' => $data['username']]);

    if ($user && $user->validatePassword($data['password'])) {
        $token = \app\components\JwtHelper::encode([
            'id' => $user->id,
            'username' => $user->username
        ]);
        return ['token' => $token];
    }

    return ['error' => 'Invalid username or password'];
}

}
