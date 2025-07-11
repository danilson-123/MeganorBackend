<?php
use yii\filters\Cors;

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'timeZone' => 'Europe/Lisbon',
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

   'jwt' => function () {
        return new \app\components\JwtService($_ENV['JWT_SECRET_KEY']);
    },

        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'oZ5Cg0HQgav8nJUgYE8QCHepUpJq5geZ',
              'parsers' => [
        'application/json' => 'yii\web\JsonParser',
    ]       ,
        ],
         'response' => [
    'format' => yii\web\Response::FORMAT_HTML, // padrão HTML; JSON configurado automaticamente no controller API
    'charset' => 'UTF-8',
   ],


        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
             'on afterLogin' => function ($event) {
        $user = $event->identity;

        // Ação apenas para clientes
      if (in_array($user->perfil, ['cliente', 'cliente_profissional'])) {
            $cliente = \app\models\Cliente::findOne(['id_cliente' => $user->id]);

            if ($cliente) {
                // Desativar se último acesso foi há mais de 3 meses
                if ($cliente->ultimo_acesso && strtotime($cliente->ultimo_acesso) < strtotime('-3 months')) {
                    $cliente->ativo = 0;
                }

                // Atualiza o último acesso para agora
                $cliente->ultimo_acesso = date('Y-m-d H:i:s');
                $cliente->save(false); // salvar sem validação
               }
            }
            },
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
        // Log geral (inclui info, GET, POST etc)
        [
            'class' => 'yii\log\FileTarget',
            'levels' => ['error', 'warning', 'info'],
            'logFile' => '@app/runtime/logs/app.log',
            'logVars' => ['_GET', '_POST', '_SERVER'],
        ],
        // Log de auditoria (separado)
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
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/avaliacao', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/carrinho', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/itemcarrinho', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => ['api/auth'], 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/endereco', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule','controller' => 'api/cliente', 'pluralize' => false],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/categoria', 'pluralize' => false],
                 ['class' => 'yii\rest\UrlRule', 'controller' => 'api/mensagem', 'pluralize' => false],
                 ['class' => 'yii\rest\UrlRule', 'controller' => 'api/banner', 'pluralize' => false],
               [
                 'class' => 'yii\rest\UrlRule',
                 'controller' => 'api/notificacao',
                 'pluralize' => false,
                 'extraPatterns' => [
                 'POST ocultar-varias' => 'ocultar-varias',
                  ],
                ],

                [
                 'class' => 'yii\rest\UrlRule',
                   'controller' => 'api/pedido',
                 'pluralize' => false,
                 'extraPatterns' => [
                    'PUT confirmar-pagamento/<id:\d+>' => 'confirmar-pagamento',
                   ],
                ],

                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/produto', 'pluralize' => false,
                 'extraPatterns' => [
                 'GET view/<id:\d+>' => 'view',
                 'POST adicionar-ao-carrinho/<id:\d+>' => 'adicionar-ao-carrinho',
                 'GET relacionados' => 'relacionados',
                 'GET promocoes' => 'promocoes',
                 'GET marcas' => 'marcas',
                 'GET por-marca/<nome>' => 'por-marca',
                 'OPTIONS <action:.*>' => 'options', // Adicionado para tratar requisições OPTIONS
                  ]
                ],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/pedido','pluralize' => false],
                'avaliacao' => 'avaliacao/index',
                'avaliacao/<id:\d+>' => 'avaliacao/view',
                'avaliacao/atualizar/<id:\d+>' => 'avaliacao/update',
                'avaliacao/remover/<id:\d+>' => 'avaliacao/delete',
                'carrinho' => 'carrinho/index',
                'carrinho/criar' => 'carrinho/create',
                'carrinho/<id:\d+>' => 'carrinho/view',
                'carrinho/atualizar/<id:\d+>' => 'carrinho/update',
                'categoria' => 'categoria/index',
                'categoria/criar' => 'categoria/create',
                'categoria/<id:\d+>' => 'categoria/view',
                'categoria/atualizar/<id:\d+>' => 'categoria/update',
                'categoria/eliminar/<id:\d+>' => 'categoria/delete',
                'cliente' => 'cliente/index',
                'cliente/criar' => 'cliente/create',
                'cliente/<id:\d+>' => 'cliente/view',
                'cliente/atualizar/<id:\d+>' => 'cliente/update',
                'cliente/remover/<id:\d+>' => 'cliente/delete',
                'endereco' => 'endereco/index',
                'endereco/criar' => 'endereco/create',
                'endereco/<id:\d+>' => 'endereco/view',
                'endereco/atualizar/<id:\d+>' => 'endereco/update',
                'endereco/remover/<id:\d+>' => 'endereco/delete',
                'funcionario' => 'funcionario/index',
                'funcionario/criar' => 'funcionario/create',
                'funcionario/<id:\d+>' => 'funcionario/view',
                'funcionario/atualizar/<id:\d+>' => 'funcionario/update',
                'funcionario/remover/<id:\d+>' => 'funcionario/delete',
                'instalacao' => 'instalacao/index',
                'instalacao/criar' => 'instalacao/create',
                'instalacao/<id:\d+>' => 'instalacao/view',
                'instalacao/atualizar/<id:\d+>' => 'instalacao/update',
                'instalacao/remover/<id:\d+>' => 'instalacao/delete',
                'itemcarrinho' => 'itemcarrinho/index',
                'itemcarrinho/criar' => 'itemcarrinho/create',
                'itemcarrinho/<id:\d+>' => 'itemcarrinho/view',
                'itemcarrinho/atualizar/<id:\d+>' => 'itemcarrinho/update',
                'itemcarrinho/remover/<id:\d+>' => 'itemcarrinho/delete',
                'itempedido' => 'itempedido/index',
                'itempedido/criar' => 'itempedido/create',
                'itempedido/<id:\d+>' => 'itempedido/view',
                'itempedido/atualizar/<id:\d+>' => 'itempedido/update',
                'itempedido/remover/<id:\d+>' => 'itempedido/delete',
                'logalteracoes' => 'logalteracoes/index',
                'logalteracoes/criar' => 'logalteracoes/create',
                'logalteracoes/<id:\d+>' => 'logalteracoes/view',
                'logalteracoes/atualizar/<id:\d+>' => 'logalteracoes/update',
                'logalteracoes/remover/<id:\d+>' => 'logalteracoes/delete',
                'mensagem' => 'mensagem/index',
                'mensagem/criar' => 'mensagem/create',
                'mensagem/<id:\d+>' => 'mensagem/view',
                'mensagem/atualizar/<id:\d+>' => 'mensagem/update',
                'mensagem/remover/<id:\d+>' => 'mensagem/delete',
                'mensagem/responder/<id:\d+>' => 'mensagem/responder',
                'metodoenvio' => 'metodoenvio/index',
                'metodoenvio/criar' => 'metodoenvio/create',
                'metodoenvio/<id:\d+>' => 'metodoenvio/view',
                'metodoenvio/atualizar/<id:\d+>' => 'metodoenvio/update',
                'metodoenvio/remover/<id:\d+>' => 'metodoenvio/delete',
                'metodopagamento' => 'metodopagamento/index',
                'metodopagamento/criar' => 'metodopagamento/create',
                'metodopagamento/<id:\d+>' => 'metodopagamento/view',
                'metodopagamento/atualizar/<id:\d+>' => 'metodopagamento/update',
                'metodopagamento/remover/<id:\d+>' => 'metodopagamento/delete',
                'notificacao' => 'notificacao/index',
                'notificacao/criar' => 'notificacao/create',
                'notificacao/atualizar/<id:\d+>' => 'notificacao/update',
                'notificacao/remover/<id:\d+>' => 'notificacao/delete',
                'notificacao/<id:\d+>' => 'notificacao/view',
                'pedido' => 'pedido/index',
                'pedido/criar' => 'pedido/create',
                'pedido/<id:\d+>' => 'pedido/view',
                'pedido/atualizar/<id:\d+>' => 'pedido/update',
                'pedido/remover/<id:\d+>' => 'pedido/delete',
                'permissao' => 'permissao/index',
                'permissao/criar' => 'permissao/create',
                'permissao/<id:\d+>' => 'permissao/view',
                'permissao/atualizar/<id:\d+>' => 'permissao/update',
                'permissao/remover/<id:\d+>' => 'permissao/delete',
                'produto' => 'produto/index',
                'produto/criar' => 'produto/create',
                'produto/<id:\d+>' => 'produto/view',
                'produto/atualizar/<id:\d+>' => 'produto/update',
                'produto/remover/<id:\d+>' => 'produto/delete',
                'produto/adicionar-ao-carrinho/<id:\d+>' => 'produto/adicionar-ao-carrinho', 
                'site' => 'site/index',
                'variacaoproduto' => 'variacaoproduto/index', 
                'variacaoproduto/criar' => 'variacaoproduto/create',
                'variacaoproduto/<id:\d+>' => 'variacaoproduto/view',
                'variacaoproduto/atualizar/<id:\d+>' => 'variacaoproduto/update',
                'variacaoproduto/remover/<id:\d+>' => 'variacaoproduto/delete',              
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

    'session' => [
    'class' => 'yii\web\Session',
    'cookieParams' => [
        'httponly' => true,
        'secure' => true, // Usa true somente se o site estiver em HTTPS
        'sameSite' => 'Lax', // ou 'Strict' para segurança máxima
    ],
    'timeout' => 3600, // 1 hora de sessão
    'useCookies' => true,
],

        
    ],
     'modules' => [
       'api' => [
    'class' => 'app\modules\api\Module',
],

    ],

    'as corsFilter' => [
  'class' => Cors::class,
  'cors' => [
    'Origin' => ['http://localhost:3000'],
    'Access-Control-Allow-Credentials' => true,
    'Access-Control-Max-Age' => 3600,
    'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
    'Access-Control-Allow-Headers' => [
      'Authorization',
      'Content-Type',
      'X-Requested-With',
      'X-TEMP-ID',
    ],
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
