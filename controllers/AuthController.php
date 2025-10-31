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

    /**
     * Registers a new user
     */
    public function actionRegister()
    {
        // Read raw JSON from the request body
        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        if (!$data || !isset($data['username'], $data['password'])) {
            return ['error' => 'Invalid JSON or missing username/password'];
        }

        $user = new User();
        $user->username = $data['username'];
        $user->password = $data['password']; // ✅ password will be hashed automatically in beforeSave()

        if ($user->save()) {
            return [
                'status' => 'success',
                'message' => 'User registered successfully',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                ],
            ];
        }

        return ['status' => 'error', 'errors' => $user->errors];
    }

    /**
     * Logs in a user and returns a JWT token
     */
    public function actionLogin()
    {
        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        if (!$data || !isset($data['username'], $data['password'])) {
            return ['error' => 'Invalid JSON or missing username/password'];
        }

        $user = User::findOne(['username' => $data['username']]);

        if ($user && $user->validatePassword($data['password'])) {
            $token = JwtHelper::encode([
                'id' => $user->id,
                'username' => $user->username,
                'exp' => time() + 3600, // Token expires in 1 hour
            ]);

            return [
                'status' => 'success',
                'token' => $token,
            ];
        }

        return ['status' => 'error', 'message' => 'Invalid username or password'];
    }
}
