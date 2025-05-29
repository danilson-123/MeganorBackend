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
                return Yii::$app->user->identity->perfil === 'cliente';
            },
        ],
    ],
        'denyCallback' => function () {
         throw new ForbiddenHttpException('Não tem permissão para aceder a esta página.');
      },
    ],

        ];
}

    public function actionPublica()
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->perfil !== 'cliente') {
            throw new \yii\web\ForbiddenHttpException('Acesso negado.');
        }
    
        $categorias = Categoria::find()->all();
    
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
    
        // Atualiza o campo de views ao clicar
        $categoria->updateCounters(['views' => 1]);
    
        $produtos = Produto::find()
            ->where(['id_categoria' => $id])
            ->all();
    
        return $this->render('produtos-por-categoria', [
            'categoria' => $categoria,
            'produtos' => $produtos,
        ]);
    }
    

    public function actionIndex()
    {
        $searchModel = new CategoriaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with(['produtos']);
        $dataProvider->pagination->pageSize = 12;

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
