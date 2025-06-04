<?php

namespace app\controllers;

use Yii;
use app\components\Auditoria;
use app\models\Produto;
use app\models\search\ProdutoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class ProdutoController extends Controller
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
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente', 'cliente_profissional'],
                    ],
                    [
                        'allow' => true,
                        'roles' => ['secretario'],
                    ],
                    [
                        'allow' => true,
                        'roles' => ['gerente'],
                    ],
                ],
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
        $searchModel = new ProdutoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        // Detecta perfil
      if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) { 
            $searchModel->clienteMode = true;
        }

        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with(['categoria']);
    
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Apenas funcionários podem criar produtos.');
        }

        $model = new Produto();

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->uploadFicheiro = \yii\web\UploadedFile::getInstance($model, 'uploadFicheiro');

            if ($model->validate()) {
    if ($model->uploadFicheiro) {
        $webpPath = $model->saveWebpImage($model->uploadFicheiro);
        if ($webpPath) {
            $model->imagem = $webpPath;
            Auditoria::registrar('Upload de imagem do produto', 'Produto temporário | Ficheiro: ' . $model->imagem);
        }
    }

    if ($model->save()) {
        Auditoria::registrar('Criação de produto', 'ID: ' . $model->id_produto);
        Yii::$app->session->setFlash('success', 'Produto criado com sucesso!');
        return $this->redirect(['view', 'id' => $model->id_produto]);
    } else {
        Yii::error('Erro ao salvar produto: ' . json_encode($model->getErrors()), __METHOD__);
        Yii::$app->session->setFlash('error', 'Erro ao salvar produto.');
    }
} else {
    Yii::$app->session->setFlash('error', 'Erro de validação nos dados.');
}

        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('create', ['model' => $model]);
    }

public function actionUpdate($id)
{
    if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
        throw new ForbiddenHttpException('Sem permissão para atualizar.');
    }

    $model = $this->findModel($id);

    if ($this->request->isPost && $model->load($this->request->post())) {
        $model->uploadFicheiro = \yii\web\UploadedFile::getInstance($model, 'uploadFicheiro');

        if ($model->uploadFicheiro && $model->validate()) {
            if ($model->imagem && file_exists(Yii::getAlias('@webroot/' . $model->imagem))) {
                unlink(Yii::getAlias('@webroot/' . $model->imagem));
            }

            $webpPath = $model->saveWebpImage($model->uploadFicheiro);
            if ($webpPath) {
                $model->imagem = $webpPath;
                Auditoria::registrar('Upload de imagem do produto', 'Produto ID: ' . $model->id_produto . ' | Ficheiro: ' . $model->imagem);
            }
        }

        if ($model->validate() && $model->save(false)) {
            Auditoria::registrar('Atualização de produto', 'ID: ' . $model->id_produto);
            Yii::$app->session->setFlash('success', 'Produto atualizado com sucesso.');
            return $this->redirect(['view', 'id' => $model->id_produto]);
        }

        Yii::$app->session->setFlash('error', 'Erro ao salvar produto.');
    }

    if (Yii::$app->request->isPjax) {
        return $this->renderPartial('_form', ['model' => $model]);
    }

    return $this->render('update', ['model' => $model]);
}


    public function actionAdicionarAoCarrinho($id)
    {
      if (Yii::$app->user->isGuest || !in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            throw new \yii\web\ForbiddenHttpException('Apenas clientes podem adicionar produtos ao carrinho.');
        }

        $clienteId = (int) explode('_', Yii::$app->user->identity->getId())[1];

        $produto = Produto::findOne($id);
        if (!$produto || $produto->disponivel != 1) {
            throw new \yii\web\NotFoundHttpException('Produto não disponível.');
        }

        $carrinho = \app\models\Carrinho::findOne(['id_cliente' => $clienteId]);
        if (!$carrinho) {
            throw new \yii\web\NotFoundHttpException('Carrinho do cliente não encontrado.');
        }

        $variacaoAtiva = null;
foreach ($produto->variacoes as $variacao) {
    if ($variacao->ativo) {
        $variacaoAtiva = $variacao;
        break;
    }
}

if (!$variacaoAtiva) {
    throw new \yii\web\NotFoundHttpException('Nenhuma variação ativa encontrada para este produto.');
}

$variacaoId = $variacaoAtiva->id_variacao;


        $item = \app\models\Itemcarrinho::findOne([
            'id_carrinho' => $carrinho->id_carrinho,
            'id_variacao' => $variacaoId,
        ]);

        if ($item) {
            $item->quantidade += 1;
        } else {
            $item = new \app\models\Itemcarrinho([
                'id_carrinho' => $carrinho->id_carrinho,
                'id_variacao' => $variacaoId,
                'quantidade' => 1,
            ]);
        }

        $item->save(false);

        \app\components\Auditoria::registrar('Cliente adicionou produto ao carrinho', "Cliente ID: $clienteId | Produto ID: $id");

        Yii::$app->session->setFlash('success', 'Produto adicionado ao carrinho.');
        return $this->redirect(['produto/view', 'id' => $id]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
    
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Sem permissão para deletar.');
        }
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        } else {
            Auditoria::registrar('Remoção de produto', 'ID: ' . $model->id_produto);
        }
    
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        $model = Produto::find()
            ->with(['categoria']) // Pré-carregamento da relação
            ->where(['id_produto' => $id])
            ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('O produto solicitado não existe.');
        }
    
        // Produtos são públicos, não há restrição por cliente, mas mantemos padrão de consistência
        return $model;
    }
}
