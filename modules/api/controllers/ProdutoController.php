<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\data\ActiveDataProvider;
use yii\filters\auth\HttpBearerAuth;
use yii\web\ForbiddenHttpException;
use app\models\Produto;

class ProdutoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // JWT Auth
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'relacionados'],
        ];

        // Apenas resposta JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actionIndex()
    {

        $searchModel = new \app\models\search\ProdutoSearch();
        $searchModel->clienteMode = true;

        return new ActiveDataProvider([
            'query' => $searchModel->search(Yii::$app->request->queryParams)->query
                ->with(['categoria']),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
    }

    public function actionView($id)
    {
        if (Yii::$app->user->identity->perfil !== 'cliente') {
            throw new ForbiddenHttpException('Apenas clientes podem visualizar os produtos.');
        }

        $produto = Produto::find()
            ->with(['categoria', 'variacaoprodutos'])
            ->where(['id_produto' => $id, 'disponivel' => 1])
            ->one();

        if (!$produto) {
            Yii::$app->response->statusCode = 404;
            return ['erro' => 'Produto não encontrado ou indisponível.'];
        }

        return $produto;
    }

    public function actionAdicionarAoCarrinho($id)
{
    $user = Yii::$app->user->identity;

    if (!$user || $user->perfil !== 'cliente') {
        throw new \yii\web\ForbiddenHttpException('Apenas clientes podem adicionar produtos ao carrinho.');
    }

    $clienteId = $user->id;
    $produto = \app\models\Produto::findOne($id);

    if (!$produto || $produto->disponivel != 1) {
        throw new \yii\web\NotFoundHttpException('Produto não disponível ou inexistente.');
    }

    $request = Yii::$app->request;
    $idVariacao = $request->post('id_variacao');

    if (!$idVariacao || !\app\models\Variacaoproduto::find()->where(['id_variacao' => $idVariacao, 'id_produto' => $produto->id_produto])->exists()) {
        throw new \yii\web\BadRequestHttpException('Variação inválida ou não corresponde ao produto.');
    }

    $carrinho = \app\models\Carrinho::findOne(['id_cliente' => $clienteId]);
    if (!$carrinho) {
        $carrinho = new \app\models\Carrinho();
        $carrinho->id_cliente = $clienteId;
        $carrinho->save(false);
    }

    $item = \app\models\Itemcarrinho::findOne([
        'id_carrinho' => $carrinho->id_carrinho,
        'id_variacao' => $idVariacao,
    ]);

    if ($item) {
        $item->quantidade += 1;
    } else {
        $item = new \app\models\Itemcarrinho([
            'id_carrinho' => $carrinho->id_carrinho,
            'id_variacao' => $idVariacao,
            'quantidade' => 1,
        ]);
    }

    if (!$item->save(false)) {
        Yii::$app->response->statusCode = 500;
        return ['erro' => 'Erro ao adicionar ao carrinho.'];
    }

    \app\components\Auditoria::registrar(
        'API - Cliente adicionou produto ao carrinho',
        "Produto ID: {$produto->id_produto} | Variação ID: {$idVariacao} | Cliente ID: {$clienteId}"
    );

    return ['mensagem' => 'Produto adicionado ao carrinho com sucesso.'];
}
public function actionRelacionados($q)
{
    $produto = Produto::find()
        ->where(['like', 'LOWER(nome)', strtolower($q)])
        ->with('categoria')
        ->one();

    if (!$produto) {
        return [];
    }

    $relacionados = Produto::find()
        ->where(['id_categoria' => $produto->id_categoria])
        ->andWhere(['<>', 'id_produto', $produto->id_produto])
        ->all();

    return [
        'pesquisado' => $produto,
        'relacionados' => $relacionados
    ];
}


}
