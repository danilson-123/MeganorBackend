<?php

namespace app\controllers;

use Yii;
use app\models\Cliente;
use app\models\search\ClienteSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;
use app\models\ClienteVisualizado;

class ClienteController extends Controller
{
    public function behaviors()
    {
        return [
           'access' => [
    'class' => AccessControl::class,
    'only' => ['index', 'view', 'create', 'update', 'delete'],
    'rules' => [
        // Gerente tem acesso total
        [
            'allow' => true,
            'roles' => ['gerente'],
        ],
        // Secretário pode ver lista e detalhes
        [
            'allow' => true,
            'actions' => ['index', 'view'],
            'roles' => ['secretario'],
        ],
        // Apenas visitantes podem acessar a criação de conta
        [
            'allow' => true,
            'actions' => ['create'],
            'roles' => ['?'], // convidados
        ],
        // Cliente pode atualizar o próprio perfil
        [
            'allow' => true,
            'actions' => ['update'],
            'roles' => ['@'], // autenticados, checado no actionUpdate
        ],
    ],
    'denyCallback' => function ($rule, $action) {
        throw new ForbiddenHttpException('Você não tem permissão para acessar esta funcionalidade.');
    },
],

            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
{
   if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
    throw new ForbiddenHttpException('Você não tem permissão para visualizar a lista de clientes.');
}

    $searchModel = new ClienteSearch();
    $dataProvider = $searchModel->search($this->request->queryParams);
    $dataProvider->query->with([
        'avaliacaos',
        'carrinhos',
        'enderecos',
        'mensagems',
        'notificacaos',
        'pedidos'
    ]);

    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
    ]);
}


   public function actionView($id)
{
    $model = $this->findModel($id);

    if (in_array(Yii::$app->user->identity->perfil, ['gerente', 'secretario'])) {
        $funcionarioId = explode('_', Yii::$app->user->id)[1] ?? null;

        if ($funcionarioId !== null) {
            $jaVisualizou = \app\models\ClienteVisualizado::find()
                ->where(['cliente_id' => $id, 'funcionario_id' => $funcionarioId])
                ->exists();

            if (!$jaVisualizou) {
                $registro = new \app\models\ClienteVisualizado([
                    'cliente_id' => $id,
                    'funcionario_id' => $funcionarioId,
                ]);
                $registro->save(false);
            }
        }
    }

    return $this->render('view', ['model' => $model]);
}


  public function actionCreate()
{
    if (!Yii::$app->user->isGuest) {
        throw new ForbiddenHttpException('Apenas utilizadores não autenticados podem criar uma conta.');
    }

    $model = new Cliente();

    if ($model->load(Yii::$app->request->post())) {
        $model->setPassword($model->senha); // gera hash da senha

        // Preenchimento automático de campos do sistema
        $model->data_registo = date('Y-m-d');        // data atual no formato Y-m-d
        $model->ativo = 1;                            // cliente começa ativo
        $model->ultimo_acesso = null;                // último acesso só será definido no login

        if ($model->save()) {
            {
              Yii::$app->mailer->compose('bemvindo_cliente', [
             'nome' => $model->nome,
              'profissional' => (bool) $model->solicita_perfil_profissional, 
               ])
               ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
               ->setTo($model->email)
              ->setSubject('Bem-vindo à Meganor!')
              ->send();
 $jaExisteCarrinho = \app\models\Carrinho::find()
        ->where(['id_cliente' => $model->id_cliente])
        ->exists();

    if (!$jaExisteCarrinho) {
        $carrinho = new \app\models\Carrinho();
        $carrinho->id_cliente = $model->id_cliente;
        $carrinho->created_at = date('Y-m-d H:i:s');
        $carrinho->updated_at = date('Y-m-d H:i:s');
        $carrinho->save(false);
    }

               Yii::$app->session->setFlash('success', 'Conta criada com sucesso! Faça login para continuar.');
                return $this->redirect(['site/login']);
            }
            Yii::$app->session->setFlash('success', 'Conta criada com sucesso! Faça login para continuar.');
            return $this->redirect(['site/login']); 
        }
    }

    return $this->render('create', [
        'model' => $model,
    ]);
}
public function actionPendentesProfissionais()
{
    if (!in_array(Yii::$app->user->identity->perfil, ['gerente', 'secretario'])) {
        throw new \yii\web\ForbiddenHttpException('Acesso negado.');
    }

    $clientes = Cliente::find()
        ->where(['perfil' => 'cliente', 'solicita_perfil_profissional' => true])
        ->all();

    return $this->render('pendentes-profissionais', [
        'clientes' => $clientes,
    ]);
}

public function actionAprovarProfissional($id)
{
    $cliente = $this->findModel($id);
    $cliente->perfil = 'cliente_profissional';
    $cliente->solicita_perfil_profissional = false;

    if ($cliente->save(false)) {
        Yii::$app->mailer->compose('aprovado_profissional', [
            'nome' => $cliente->nome,
        ])
        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
        ->setTo($cliente->email)
        ->setSubject('Meganor - Conta Profissional Aprovada')
        ->send();

        Yii::$app->session->setFlash('success', 'Cliente aprovado como profissional.');
    } else {
        Yii::$app->session->setFlash('error', 'Erro ao aprovar cliente.');
    }

    return $this->redirect(['pendentes-profissionais']);
}

public function actionRejeitarProfissional($id)
{
    $cliente = $this->findModel($id);
    $cliente->solicita_perfil_profissional = false;

    if ($cliente->save(false)) {
        Yii::$app->mailer->compose('rejeitado_profissional', [
            'nome' => $cliente->nome,
        ])
        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
        ->setTo($cliente->email)
        ->setSubject('Meganor - Solicitação de Conta Profissional Rejeitada')
        ->send();

        Yii::$app->session->setFlash('success', 'Solicitação rejeitada.');
    } else {
        Yii::$app->session->setFlash('error', 'Erro ao rejeitar solicitação.');
    }

    return $this->redirect(['pendentes-profissionais']);
}


public function actionProfissionais()
{
    $clientes = Cliente::find()
        ->where(['perfil' => 'cliente_profissional'])
        ->all();

    return $this->render('profissionais', ['clientes' => $clientes]);
}


public function actionDesconto($id)
{
    $cliente = $this->findModel($id);

    if ($cliente->perfil !== 'cliente_profissional') {
        throw new ForbiddenHttpException('Apenas clientes profissionais podem receber desconto.');
    }

    if ($this->request->isPost && $cliente->load($this->request->post()) && $cliente->save()) {
        Yii::$app->session->setFlash('success', "Desconto atribuído a {$cliente->nome} com sucesso.");
        return $this->redirect(['profissionais']);
    }

    return $this->render('atribuir-desconto', [
        'model' => $cliente,
    ]);
}
    
public function actionUpdate($id)
{
    $perfil = Yii::$app->user->identity->perfil ?? null;
    $userId = Yii::$app->user->identity->id ?? null;

    // Permitir se for cliente autenticado editando o próprio perfil
    if (in_array($perfil, ['cliente', 'cliente_profissional']) && $userId == $id) {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Atualização do cliente', 'ID: ' . $model->id_cliente);
            return $this->redirect(['view', 'id' => $model->id_cliente]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    // Caso contrário, negar acesso
    throw new ForbiddenHttpException('Você não tem permissão para editar este cliente.');
}


    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas o gerente pode apagar clientes.');
        }
    
        $model = $this->findModel($id);
        
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        } else {
            Auditoria::registrar('Remoção do cliente', 'ID: ' . $model->id_cliente);
        }
    
        return $this->redirect(['index']);
    }
    
    /**
    * Finds the Cliente model based on its primary key value.
    *
    * @param int $id Id Cliente
    * @return Cliente the loaded model
    * @throws NotFoundHttpException if the model cannot be found
    */
    protected function findModel($id)
    {
          /** @var Cliente|null $model */
    $model = Cliente::find()
    ->with([
        'avaliacaos',
        'carrinhos',
        'enderecos',
        'mensagems',
        'notificacaos',
        'pedidos'
    ]) // Carrega todas as relações principais
    ->where(['id_cliente' => $id])
    ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('O cliente solicitado não foi encontrado.');
        }
    
        // Restrição para clientes: só acessam o próprio perfil
        if (Yii::$app->user->identity->perfil === 'cliente' &&
            $model->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar este cliente.');
        }
    
        return $model;
    }
    
}
