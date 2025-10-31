<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],

    'components' => [
        // ✅ Handles incoming requests
        'request' => [
            'cookieValidationKey' => 'EuhBeR-FfS7KAYQsD1Rl7LIdplraH8jo',

            // ✅ Automatically parse JSON request bodies
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],

        // ✅ Force all responses to be in JSON format
        'response' => [
            'format' => yii\web\Response::FORMAT_JSON,
        ],

        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],

        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => true,
        ],

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],

        'db' => $db,

        // ✅ Pretty URLs and API routes
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                // Authentication routes
                'POST auth/register' => 'auth/register',
                'POST auth/login' => 'auth/login',

                // Course routes (CRUD)
                'GET courses' => 'course/index',
                'GET courses/<id:\d+>' => 'course/view',
                'POST courses' => 'course/create',
                'PUT courses/<id:\d+>' => 'course/update',
                'DELETE courses/<id:\d+>' => 'course/delete',

                //job section
                ['class' => 'yii\rest\UrlRule', 'controller' => ['job']],
            ],
        ],
    ],

    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
