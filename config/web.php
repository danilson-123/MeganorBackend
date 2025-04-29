<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'authManager' => [
    'class' => 'yii\rbac\DbManager',
],
'rbacAccess' => [
        'class' => 'app\components\RbacAccessHelper',
    ],

        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'oZ5Cg0HQgav8nJUgYE8QCHepUpJq5geZ',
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
            'class' => yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => false, // Para enviar e-mails reais
            'transport' => [
                'dsn' => $_ENV['SMTP_DSN'],
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                    'categories' => ['auditoria'],
                    'logFile' => '@runtime/logs/auditoria.log',
                    'logVars' => [],
                ],
            ],
        ],
        'db' => $db,
        
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                'avaliacao' => 'avaliacao/index',
                'carrinho' => 'carrinho/index',
                'categoria' => 'categoria/index',
                'cliente' => 'cliente/index',
                'endereco' => 'endereco/index',
                'funcionario' => 'funcionario/index',
                'instalacao' => 'instalacao/index',
                'itemcarrinho' => 'itemcarrinho/index',
                'itempedido' => 'itempedido/index',
                'logalteracoes' => 'logalteracoes/index',
                'mensagem' => 'mensagem/index',
                'metodoenvio' => 'metodoenvio/index',
                'metodopagamento' => 'metodopagamento/index',
                'notificacao' => 'notificacao/index',
                'pedido' => 'pedido/index',
                'permissao' => 'permissao/index',
                'produto' => 'produto/index',
                'site' => 'site/index',
                'variacaoproduto' => 'variacaoproduto/index',               
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ]
            
        ],

        'formatter' => [
        'class' => 'yii\i18n\Formatter',
        'currencyCode' => 'EUR', // <- Isto força o uso do €
        'locale' => 'pt_PT', // ou 'pt_BR', 'en_US', etc, dependendo da formatação desejada
    ],
        
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
