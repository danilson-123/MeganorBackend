<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\PedidoRedefinirSenhaForm;
use app\models\RedefinirSenhaForm;


class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
{
    if (!Yii::$app->user->isGuest) {
        return $this->goHome();
    }

    $model = new LoginForm();
    if ($model->load(Yii::$app->request->post()) && $model->login()) {
        // Atribui papel com base no tipo
        $auth = Yii::$app->authManager;
        $userId = Yii::$app->user->id;
        $user = Yii::$app->user->identity;

        $auth->revokeAll($userId); // Remove roles anteriores

        $roleName = $user->getTipo(); // cliente, secretario, gerente
        if ($roleName) {
            $role = $auth->getRole($roleName);
            if ($role) {
                $auth->assign($role, $userId);
            }
        }
           $perfil = $user->perfil ?? null;
            if (in_array($perfil, ['gerente', 'secretario'])) {
                return $this->redirect(['/gerente/dashboard']);
            }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('login', ['model' => $model]);
        }
        

        return $this->goBack();
    }

    $model->password = '';
    return $this->render('login', [
        'model' => $model,
    ]);
}


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
    
        Yii::$app->user->logout();
    
        return $this->goHome();
    }

    public function actionPedirRedefinicao()
{
    //blockear funcionarios garantindo segurança
    $perfil = Yii::$app->user->identity->perfil ?? null;
    if (in_array($perfil, ['gerente', 'secretario'])) {
        throw new \yii\web\ForbiddenHttpException('Funcionários não têm permissão para redefinir a palavra-passe.');
    }
    $modelo = new PedidoRedefinirSenhaForm();

    if ($modelo->load(Yii::$app->request->post()) && $modelo->enviarEmail()) {
        Yii::$app->session->setFlash('success', 'Verifique o seu e-mail para redefinir a palavra-passe.');
        return $this->goHome();
    }

    return $this->render('pedir-redefinicao', ['modelo' => $modelo]);
}

public function actionRedefinirSenha($token)
{
    //blockear funcionarios
     $perfil = Yii::$app->user->identity->perfil ?? null;
    if (in_array($perfil, ['gerente', 'secretario'])) {
        throw new \yii\web\ForbiddenHttpException('Funcionários não têm permissão para redefinir a palavra-passe.');
    }
    try {
        $modelo = new RedefinirSenhaForm($token);
    } catch (\yii\web\BadRequestHttpException $e) {
        throw $e;
    }

    if ($modelo->load(Yii::$app->request->post()) && $modelo->guardarNovaSenha()) {
        Yii::$app->session->setFlash('success', 'Nova palavra-passe definida com sucesso. Faça login novamente.');
        return $this->redirect(['site/login']); // ✅ Redireciona para o login
    }
    

    return $this->render('redefinir-senha', ['modelo' => $modelo]);
}

    

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
