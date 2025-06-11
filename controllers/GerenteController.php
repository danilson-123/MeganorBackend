<?php
namespace app\controllers;

use yii\web\Controller;
use yii\filters\AccessControl;

class GerenteController extends Controller
{
     public $layout = 'gerente';
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['dashboard'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return in_array(\Yii::$app->user->identity->perfil, ['gerente', 'secretario']);
                        }
                    ]
                ]
            ]
        ];
    }

    public function actionDashboard()
    {
        return $this->render('dashboard');
    }
}
