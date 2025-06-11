<?php

namespace app\controllers;

use Yii;
use app\models\Mensagem;
use app\models\Notificacao;
use app\models\Funcionario;
use app\models\MensagemVisualizada;
use app\models\search\MensagemSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class MensagemController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create'],
                        'roles' => ['cliente', 'cliente_profissional'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'update', 'delete'],
                        'roles' => ['secretario'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'update', 'delete'],
                        'roles' => ['gerente'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new MensagemSearch();

       if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            $searchModel->id_cliente = Yii::$app->user->identity->id;
        }

        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with('cliente');

        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionView($id)
{
    $model = $this->findModel($id);
    $usuario = Yii::$app->user->identity;
    $idFuncionario = is_numeric($usuario->id) ? $usuario->id : null;

    //REGISTRA VISUALIZAÇÃO SE FOR FUNCIONÁRIO
    if ($idFuncionario && in_array($usuario->perfil, ['gerente', 'secretario'])) {
        $jaVisualizada = \app\models\MensagemVisualizada::find()
            ->where(['id_mensagem' => $model->id_mensagem, 'id_funcionario' => $idFuncionario])
            ->exists();

        if (!$jaVisualizada) {
            $registro = new \app\models\MensagemVisualizada([
                'id_mensagem' => $model->id_mensagem,
                'id_funcionario' => $idFuncionario,
            ]);
            $registro->save(false);
        }
    }

    // CLIENTE SÓ VÊ SUA PRÓPRIA MENSAGEM
    if (in_array($usuario->perfil, ['cliente', 'cliente_profissional']) &&
    $model->id_cliente !== $usuario->id) {
        throw new \yii\web\ForbiddenHttpException('Você não tem permissão para visualizar esta mensagem.');
    }

    return $this->render('view', compact('model'));
}


    public function actionCreate()
    {
        $model = new Mensagem();
    
        // Garante que apenas clientes podem enviar mensagens
        if (Yii::$app->user->identity->perfil !== 'cliente') {
            throw new ForbiddenHttpException('Apenas clientes podem enviar mensagens.');
        }
    
        // Preenche campos automáticos
        $model->id_cliente = Yii::$app->user->identity->id;
        $model->data_envio = date('Y-m-d');
        $model->respondido = 0;
    
        if ($model->load($this->request->post())) {
            // Carrega o ficheiro enviado (se existir)
            $model->uploadFicheiro = \yii\web\UploadedFile::getInstance($model, 'uploadFicheiro');
    
            // Se for Pedido de Apoio ao Cliente, o ficheiro é obrigatório
            if ($model->assunto === 'Pedido de Apoio ao Cliente' && !$model->uploadFicheiro) {
                $model->addError('uploadFicheiro', 'É necessário enviar uma imagem para pedidos de apoio.');
            }
    
            // Se houver ficheiro e for válido, converte e guarda
            if ($model->uploadFicheiro && $model->validate()) {
                $webpPath = $model->saveWebpImage($model->uploadFicheiro);
                if ($webpPath) {
                    $model->imagem = $webpPath;
                }
            }
    
            if ($model->validate() && $model->save(false)) {
                // ✅ Busca o cliente pelo ID correto da tabela
                $userId = Yii::$app->user->id;
    
                if (is_string($userId) && str_starts_with($userId, 'cliente_')) {
                    $userId = (int) str_replace('cliente_', '', $userId);
                }
    
                $cliente = \app\models\Cliente::findOne(['id_cliente' => $userId]);
    
                if ($cliente === null) {
                    throw new \yii\web\ServerErrorHttpException('Cliente não encontrado na base de dados.');
                }
    
                // 📬 Busca e-mails de secretários e gerente
                $destinatarios = \app\models\Funcionario::find()
                    ->where(['perfil' => ['secretario', 'gerente']])
                    ->select('email')
                    ->column();
    
                // 📤 Envia o e-mail com os dados corretos
                Yii::$app->mailer->compose('mensagem-cliente', [
                    'nome' => $cliente->nome,
                    'assunto' => $model->assunto,
                    'conteudo' => $model->conteudo,
                ])
                ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                ->setTo($destinatarios)
                ->setSubject('Mensagem de cliente: ' . $model->assunto)
                ->send();
    
                // 🔒 Auditoria opcional
                \app\components\Auditoria::registrar('Envio de mensagem', 'ID Cliente: ' . $cliente->id_cliente . ' | Assunto: ' . $model->assunto);
    
                if (Yii::$app->request->isPjax) {
                    return $this->renderPartial('_form', ['model' => $model]);
                }
    
                return $this->redirect(['view', 'id' => $model->id_mensagem]);
            }
        }
    
        return $this->render('create', compact('model'));
    }
    
    

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->identity->perfil === 'cliente') {
            throw new ForbiddenHttpException('Clientes não podem atualizar mensagens.');
        }

        if ($model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_mensagem]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }


        return $this->render('update', compact('model'));
    }

    public function actionDelete($id)
    {
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Você não tem permissão para excluir esta mensagem.');
        }
    
        $model = $this->findModel($id);
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        }
    
        return $this->redirect(['index']);
    }

    public function actionResponder($id)
{
    $mensagem = $this->findModel($id);

    // Somente secretário ou gerente podem responder
    if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
        throw new ForbiddenHttpException('Apenas funcionários podem responder mensagens.');
    }

    if ($mensagem->respondido) {
        Yii::$app->session->setFlash('warning', 'Esta mensagem já foi respondida.');
        return $this->redirect(['view', 'id' => $mensagem->id_mensagem]);
    }

    if ($mensagem->load(Yii::$app->request->post()) && $mensagem->validate()) {
        $mensagem->respondido = 1;
        $mensagem->data_resposta = date('Y-m-d');
        $mensagem->id_funcionario_respondeu = Yii::$app->user->identity->id;

        if ($mensagem->save(false)) {
            // Envia e-mail de resposta ao cliente
            Yii::$app->mailer->compose()
                ->setFrom(['estagiomeganor@gmail.com' => 'Meganor - Atendimento'])
                ->setTo($mensagem->cliente->email)
                ->setSubject('Resposta: ' . $mensagem->assunto)
                ->setTextBody("Olá {$mensagem->cliente->nome},\n\n{$mensagem->resposta}")
                ->send();

                $notificacao = new Notificacao();
$notificacao->id_cliente = $mensagem->id_cliente;
$notificacao->titulo = 'Mensagem Respondida';
$notificacao->mensagem = "Sua mensagem \"{$mensagem->assunto}\" foi respondida. Clique para ver o conteúdo.";
$notificacao->tipo = 'mensagem';
$notificacao->data_envio = date('Y-m-d H:i:s');
$notificacao->lida = 0;
$notificacao->id_referencia = $mensagem->id_mensagem;
$notificacao->save();

            Yii::$app->session->setFlash('success', 'Mensagem respondida e enviada com sucesso!');
            return $this->redirect(['index']);
        }
    }

    return $this->render('responder', [
        'model' => $mensagem,
    ]);
}


    protected function findModel($id)
    {
        $model = Mensagem::find()
        ->with('cliente') //otimização
        ->where(['id_mensagem' => $id])
        ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('A mensagem não foi encontrada.');
        }
    
        // Restrição para clientes: só acessam suas próprias mensagens
        if (Yii::$app->user->identity->perfil === 'cliente' &&
            $model->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar esta mensagem.');
        }
    
        return $model;
    }
    
}
