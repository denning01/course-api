<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use app\models\Job;
use yii\web\Response;

class JobController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    // List all jobs
    public function actionIndex()
    {
        return Job::find()->all();
    }

    // View one job
    public function actionView($id)
    {
        $job = Job::findOne($id);
        return $job ?: ['error' => 'Job not found'];
    }

    // Create a new job
  public function actionCreate()
{
    Yii::$app->response->format = Response::FORMAT_JSON;
    $data = json_decode(Yii::$app->request->getRawBody(), true);

    if (empty($data)) {
        return ['error' => 'No data received', 'raw' => Yii::$app->request->getRawBody()];
    }

    $job = new Job();
    $job->attributes = $data;

    if ($job->save()) {
        return ['status' => 'success', 'job' => $job];
    }

    return ['status' => 'error', 'errors' => $job->errors];
}



    // Update a job
    public function actionUpdate($id)
    {
        $job = Job::findOne($id);
        if (!$job) return ['error' => 'Job not found'];

        $data = json_decode(Yii::$app->request->getRawBody(), true);
        $job->load($data, '');

        if ($job->save()) {
            return ['status' => 'success', 'job' => $job];
        }

        return ['status' => 'error', 'errors' => $job->errors];
    }

    // Delete a job
    public function actionDelete($id)
    {
        $job = Job::findOne($id);
        if (!$job) return ['error' => 'Job not found'];

        $job->delete();
        return ['message' => 'Job deleted'];
    }
}
