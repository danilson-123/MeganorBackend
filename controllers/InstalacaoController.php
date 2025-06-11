<?php

namespace app\controllers;

use Yii;
use app\components\Auditoria;
use app\models\Instalacao;
use app\models\search\InstalacaoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter; 
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class InstalacaoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // CLIENTE: pode ver e listar as próprias instalações
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente', 'cliente_profissional'],
                    ],
                    // SECRETÁRIO: pode gerir (exceto deletar)
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update'],
                        'roles' => ['secretario'],
                    ],
                    // GERENTE: pode tudo
                    [
                        'allow' => true,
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
        $searchModel = new InstalacaoSearch();
    
        $params = $this->request->queryParams;
    
        // Se for cliente, força filtro pelo id_cliente via join com pedido
       if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
       $params['cliente_id'] = Yii::$app->user->identity->id;
      }
    
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->with(['pedido.cliente']);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    

    public function actionView($id)
    {
        $model = $this->findModel($id);

        // Cliente só pode ver a própria instalação
       if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']) &&
       $model->pedido->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para ver esta instalação.');
        }

        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        // Apenas secretário ou gerente
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Acesso negado.');
        }

        $model = new Instalacao();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) { 
            Auditoria::registrar('Criação de instalaçãp', 'ID: ' . $model->id_instalacao);
            return $this->redirect(['view', 'id' => $model->id_instalacao]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $perfil = Yii::$app->user->identity->perfil;
    
        if (!in_array($perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Acesso negado.');
        }
    
         if (strtolower($model->status) === 'concluida') {
        throw new ForbiddenHttpException('Instalações concluídas não podem ser alteradas.');
        }
        $statusAnterior = strtolower($model->status);
    
        if ($model->load(Yii::$app->request->post())) {
            $statusAtual = strtolower($model->status);
            $statusTodos = ['pendente', 'agendada', 'concluida', 'cancelada'];
            $idxAnterior = array_search($statusAnterior, $statusTodos);
            $idxAtual = array_search($statusAtual, $statusTodos);
    
            // Bloqueia alteração se já estiver concluída
            if ($statusAnterior === 'concluida' && $statusAtual !== 'concluida') {
                Yii::$app->session->setFlash('error', 'Instalações concluídas não podem ser modificadas.');
                return $this->redirect(['update', 'id' => $model->id_instalacao]);
            }
    
            // Impede voltar de 'agendada' para 'pendente'
            if ($statusAnterior === 'agendada' && $statusAtual === 'pendente') {
                Yii::$app->session->setFlash('error', 'Não é permitido voltar de "Agendada" para "Pendente".');
                return $this->redirect(['update', 'id' => $model->id_instalacao]);
            }
    
            // Validação obrigatória de data se for agendada
            if ($statusAtual === 'agendada' && empty($model->data_agendada)) {
                Yii::$app->session->setFlash('error', 'A data de instalação é obrigatória ao agendar.');
                return $this->redirect(['update', 'id' => $model->id_instalacao]);
            }
    
            // Define se a transição é válida
            $transicaoValida = false;
            if ($statusAtual === 'cancelada') {
                $transicaoValida = true;
            } elseif ($statusAnterior === 'cancelada' && $statusAtual === 'pendente') {
                $transicaoValida = true;
            } elseif ($idxAtual >= $idxAnterior && ($idxAtual - $idxAnterior <= 1)) {
                $transicaoValida = true;
            }
    
            if (!$transicaoValida) {
                Yii::$app->session->setFlash('error', 'Transição de status inválida.');
                return $this->redirect(['update', 'id' => $model->id_instalacao]);
            }
    
            // Atualiza campo concluida baseado no status
            $model->concluida = $statusAtual === 'concluida' ? 1 : 0;
    
            // UPLOAD DE IMAGEM APENAS QUANDO FOR CONCLUÍDA
            $model->uploadFicheiro = \yii\web\UploadedFile::getInstance($model, 'uploadFicheiro');
            if ($model->uploadFicheiro && $statusAtual === 'concluida' && $model->validate()) {
                // Remove imagem anterior se existir
                if ($model->imagem && file_exists(Yii::getAlias('@webroot/' . $model->imagem))) {
                    unlink(Yii::getAlias('@webroot/' . $model->imagem));
                }
    
                $webpPath = $model->saveWebpImage($model->uploadFicheiro);
                if ($webpPath) {
                    $model->imagem = $webpPath;
                    \app\components\Auditoria::registrar('Upload de imagem da instalação', 'Instalação ID: ' . $model->id_instalacao . ' | Ficheiro: ' . $model->imagem);
                }
            }
    
            if ($model->save()) {
                // Enviar notificação e e-mail se status mudou
                if ($statusAtual !== $statusAnterior) {
                    $cliente = $model->pedido->cliente ?? null;
    
                    if ($cliente) {
                        // Criar notificação no sistema
                        $notificacao = new \app\models\Notificacao();
                        $notificacao->titulo = 'Atualização da Instalação';
                        $notificacao->mensagem = "Sua instalação foi marcada como '{$statusAtual}'.";
                        $notificacao->tipo = 'instalacao';
                        $notificacao->data_envio = date('Y-m-d H:i:s');
                        $notificacao->id_cliente = $cliente->id_cliente;
                        $notificacao->id_funcionario = Yii::$app->user->identity->id_funcionario ?? null;
                        $notificacao->id_referencia = $model->id_instalacao;
                        $notificacao->save(false);
    
                        // Enviar e-mail ao cliente
                        try {
                            $body = "Olá {$cliente->nome},\n\n";
    
                            switch ($statusAtual) {
                                case 'pendente':
                                    $body .= "Sua instalação está pendente. Em breve será agendada.";
                                    break;
                                case 'agendada':
                                    $body .= "Sua instalação foi agendada para o dia {$model->data_agendada} às {$model->hora}.";
                                    break;
                                case 'concluida':
                                    $body .= "Sua instalação foi concluída com sucesso. Obrigado por confiar na Meganor!";
                                    break;
                                case 'cancelada':
                                    $body .= "Sua instalação foi cancelada. Se tiver dúvidas, entre em contato.";
                                    break;
                                default:
                                    $body .= "O status da sua instalação foi atualizado para: {$statusAtual}.";
                            }
    
                            $body .= "\n\nAtenciosamente,\nMeganor";
    
                            $mail = Yii::$app->mailer->compose()
                                ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                                ->setTo($cliente->email)
                                ->setSubject("Meganor - Atualização da Instalação")
                                ->setTextBody($body);
    
                            if ($model->imagem && file_exists(Yii::getAlias('@webroot/' . $model->imagem))) {
                                $mail->attach(Yii::getAlias('@webroot/' . $model->imagem));
                            }
    
                            $mail->send();
    
                        } catch (\Exception $e) {
                            Yii::error("Erro ao enviar email: " . $e->getMessage());
                        }
                    }
                }
    
                Yii::$app->session->setFlash('success', 'Instalação atualizada com sucesso.');
                return $this->redirect(['view', 'id' => $model->id_instalacao]);
            }
        }
    
        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }
    
        return $this->render('update', ['model' => $model]);
    }
    


    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas gerentes podem excluir instalações.');
        }
    
        $model = $this->findModel($id);
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        } else {
            Auditoria::registrar('Remoção de instalação', 'ID: ' . $model->id_instalacao);
        }
    
        return $this->redirect(['index']);
    }
    
/**
 * Encontra o modelo de Instalação com relações carregadas.
 *
 * @param integer $id
 * @return Instalacao o modelo carregado
 * @throws NotFoundHttpException se o modelo não for encontrado
 */
    protected function findModel($id)
{
   
    $model = Instalacao::find()
        ->where(['id_instalacao' => $id])
        ->with(['pedido.cliente']) // Carregamento antecipado das relações
        ->one();

    if ($model === null) {
        throw new NotFoundHttpException('Instalação não encontrada.');
    }

    // Restrição para cliente: só acessa sua instalação (ligada ao pedido)
    if (Yii::$app->user->identity->perfil === 'cliente' &&
        $model->pedido->id_cliente !== Yii::$app->user->identity->id) {
        throw new ForbiddenHttpException('Você não tem permissão para acessar esta instalação.');
    }

    return $model;
}

}
