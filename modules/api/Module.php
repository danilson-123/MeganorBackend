<?php

namespace app\modules\api;

use yii\base\Module as BaseModule;

class Module extends BaseModule
{
    public $controllerNamespace = 'app\modules\api\controllers';

    public function init()
    {
        parent::init();

        \Yii::$app->set('user', [
            'class' => \yii\web\User::class, // 👈 OBRIGATÓRIO!
            'identityClass' => 'app\modules\api\models\ApiCliente',
            'enableSession' => false,
            'loginUrl' => null,
        ]);
    }
}
