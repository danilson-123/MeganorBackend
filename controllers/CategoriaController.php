<?php

namespace app\controllers;

use Yii;
use app\components\Auditoria;
use app\models\Categoria;
use app\models\Produto;
use app\models\search\CategoriaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class CategoriaController extends Controller
{
    public function behaviors()
    {
        return [
           'access' => [
    'class' => AccessControl::class,
    'only' => ['index', 'view', 'create', 'update', 'delete', 'publica'], // incluímos a actionPublica aqui
    'rules' => [
        [
            'allow' => true,
            'actions' => ['index', 'view', 'create', 'update', 'delete'],
            'roles' => ['secretario', 'gerente'],
        ],
        [
            'allow' => true,
            'actions' => ['publica'],
            'roles' => ['@'], // qualquer usuário autenticado
           'matchCallback' => function ($rule, $action) {
          return in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']);
          },
        ],
    ],
        'denyCallback' => function () {
         throw new ForbiddenHttpException('Não tem permissão para aceder a esta página.');
      },
    ],

        ];
}

public function actionGerirPromocoes($id)
{
    $categoria = $this->findModel($id);

    if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
        throw new ForbiddenHttpException('Apenas funcionários podem gerir promoções.');
    }

    if (strtolower($categoria->nome) !== 'promoções') {
        throw new ForbiddenHttpException('A gestão de promoções está disponível apenas para a categoria Promoções.');
    }

    $produtos = \app\models\Produto::find()->with('categoria')->all();

    if (Yii::$app->request->isPost) {
        $dados = Yii::$app->request->post('promocoes', []);
        
        foreach ($produtos as $produto) {
            $id = $produto->id_produto;
            $emPromocao = isset($dados[$id]['em_promocao']) ? true : false;
            $desconto = isset($dados[$id]['percentual_desconto']) ? floatval($dados[$id]['percentual_desconto']) : null;

            $produto->em_promocao = $emPromocao;
            $produto->percentual_desconto = $emPromocao ? $desconto : null;

            if ($emPromocao && $desconto > 0) {
                $produto->preco_promocional = round($produto->preco - ($produto->preco * $desconto / 100), 2);
            } else {
                $produto->preco_promocional = null;
            }

            $produto->save(false);
        }

        Yii::$app->session->setFlash('success', 'Promoções atualizadas com sucesso.');
        return $this->refresh();
    }

    return $this->render('gerir-promocoes', [
        'categoria' => $categoria,
        'produtos' => $produtos,
    ]);
}


   public function actionPublica()
{
    if (Yii::$app->user->isGuest || !in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
        throw new \yii\web\ForbiddenHttpException('Acesso negado.');
    }

    $categorias = Categoria::find()->all();

    // Oculta a categoria "Promoções" caso esteja desativada
    $categorias = array_filter($categorias, function ($categoria) {
        return strtolower($categoria->nome) !== 'promoções' || $categoria->promo_ativa;
    });

    return $this->render('publica', [
        'categorias' => $categorias,
    ]);
}

    

    public function actionProdutosPorCategoria($id)
{
    $categoria = Categoria::findOne($id);

    if (!$categoria) {
        throw new NotFoundHttpException('Categoria não encontrada.');
    }

    // Atualiza o campo de views
    $categoria->updateCounters(['views' => 1]);

    if (strtolower(trim($categoria->nome)) === 'promoções') {
        $produtos = Produto::find()
            ->where(['em_promocao' => true])
            ->all();
    } else {
        $produtos = Produto::find()
            ->where(['id_categoria' => $id])
            ->all();
    }

    return $this->render('produtos-por-categoria', [
        'categoria' => $categoria,
        'produtos' => $produtos,
    ]);
}

    
public function actionTogglePromocao($id)
{
    $categoria = $this->findModel($id);

    if (strtolower($categoria->nome) !== 'promoções') {
        throw new ForbiddenHttpException('Apenas a categoria Promoções pode ser ativada ou desativada.');
    }

    $categoria->promo_ativa = !$categoria->promo_ativa;
    $categoria->save(false);

    if (!$categoria->promo_ativa) {
    \app\models\Produto::updateAll(
        ['em_promocao' => false, 'percentual_desconto' => null, 'preco_promocional' => null],
        ['em_promocao' => true]
    );
}

    if ($categoria->promo_ativa) {
    $link = Yii::$app->urlManager->createAbsoluteUrl(['categoria/produtos-por-categoria', 'id' => $categoria->id_categoria]);

    $clientes = \app\models\Cliente::find()->where(['ativo' => 1])->all();
    foreach ($clientes as $cliente) {
        $notificacao = new \app\models\Notificacao();
        $notificacao->id_cliente = $cliente->id_cliente;
        $notificacao->titulo = '🎉 Novas Promoções Ativadas!';
        $notificacao->mensagem = 'Acesse agora os produtos em promoção!';
        $notificacao->tipo = 'promoção';
        $notificacao->data_envio = date('Y-m-d H:i:s');
        $notificacao->lida = 0;
        $notificacao->save(false);

        try {
            Yii::$app->mailer->compose()
                ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                ->setTo($cliente->email)
                ->setSubject('🎉 Novas Promoções Disponíveis!')
                ->setTextBody("Olá {$cliente->nome},\n\nA categoria de promoções foi ativada!\nVeja agora os produtos com desconto:\n$link\n\nBoas compras!\nMeganor")
                ->send();
        } catch (\Throwable $e) {
            Yii::error("Erro ao enviar e-mail de promoção para cliente ID {$cliente->id_cliente}: " . $e->getMessage(), __METHOD__);
        }
    }
}


    Yii::$app->session->setFlash('success', 'Promoções ' . ($categoria->promo_ativa ? 'ativadas' : 'desativadas') . ' com sucesso.');

    return $this->redirect(['view', 'id' => $categoria->id_categoria]);
}

    public function actionIndex()
    {
        $searchModel = new CategoriaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with(['produtos']);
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
            throw new ForbiddenHttpException('Apenas funcionários podem criar categorias.');
        }

        $model = new Categoria();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Criação de categoria', 'ID: ' . $model->id_categoria);
            return $this->redirect(['view', 'id' => $model->id_categoria]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }
    

        $model->loadDefaultValues();

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Apenas funcionários podem atualizar categorias.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Atualização de categoria', 'ID: ' . $model->id_categoria);
            return $this->redirect(['view', 'id' => $model->id_categoria]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
    
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Apenas funcionários podem eliminar categorias.');
        }
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        } else {
            Auditoria::registrar('Remoção de categoria', 'ID: ' . $model->id_categoria);
        }
    
        return $this->redirect(['index']);
    }
    
   /**
 * Finds the Categoria model based on its primary key value.
 *
 * @param int $id Id Categoria
 * @return Categoria the loaded model
 * @throws NotFoundHttpException if the model cannot be found
 */
protected function findModel($id)
{
    /** @var Categoria|null $model */
    $model = Categoria::find()
        ->with(['produtos']) // Eager loading dos produtos da categoria
        ->where(['id_categoria' => $id])
        ->one();

    if ($model === null) {
        throw new NotFoundHttpException('A categoria solicitada não existe.');
    }

    return $model;
}

}
