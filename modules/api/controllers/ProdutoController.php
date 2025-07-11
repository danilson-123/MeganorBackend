<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\data\ActiveDataProvider;
use yii\filters\auth\HttpBearerAuth;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Produto;
use app\models\Carrinho;
use app\models\Itemcarrinho;

class ProdutoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // ✅ Autenticação JWT, mas permite visitantes na ação adicionar-ao-carrinho
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'optional' => [
                'index',
                'view',
                'relacionados',
                'options',
                'adicionar-ao-carrinho', // <-- agora permitido sem Bearer Token
                'promocoes',
                'marcas',
                'por-marca',
            ],
        ];

        // ✅ CORS para frontend
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['http://localhost:3000'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
                'Access-Control-Allow-Headers' => ['Authorization', 'Content-Type', 'X-Temp-Id'],
                'Access-Control-Allow-Credentials' => true,
                'Access-Control-Max-Age' => 3600,
            ],
        ];

        // ✅ JSON como formato padrão
        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actionOptions()
    {
        Yii::$app->response->statusCode = 200;
        return [];
    }

    public function actionIndex()
    {
        $searchModel = new \app\models\search\ProdutoSearch();
        $searchModel->clienteMode = true;

        return new ActiveDataProvider([
            'query' => $searchModel->search(Yii::$app->request->queryParams)->query->with(['categoria']),
            'pagination' => [
                'pageSize' => Yii::$app->request->get('per-page', 8),
                'pageParam' => 'page',
                'pageSizeParam' => 'per-page',
            ],
        ]);
    }

    public function actionView($id)
    {
        // Verifica se o utilizador está autenticado e tem perfil permitido
        if (!Yii::$app->user->isGuest) {
            $perfil = Yii::$app->user->identity->perfil ?? null;

            if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
                throw new ForbiddenHttpException('Acesso permitido apenas a clientes.');
            }
        }

        $produto = Produto::find()
            ->with(['categoria', 'variacaoprodutos'])
            ->where(['id_produto' => $id])
            ->one();

        if (!$produto) {
            Yii::$app->response->statusCode = 404;
            return ['erro' => 'Produto não encontrado.'];
        }

        return $produto;
    }

    public function actionAdicionarAoCarrinho($id)
    {
        $produto = Produto::findOne($id);
        if (!$produto || $produto->disponivel != 1) {
            throw new NotFoundHttpException('Produto não disponível ou inexistente.');
        }

        $request = Yii::$app->request;
        $idVariacao = $request->post('id_variacao');

        if (count($produto->variacoes) > 0 && !$idVariacao) {
            throw new BadRequestHttpException('Selecione uma variação para este produto.');
        }

        $user = Yii::$app->user;
        $isGuest = $user->isGuest;

        if (!$isGuest) {
            $idCliente = $user->identity->getIdCliente();
            $carrinho = Carrinho::find()->where(['id_cliente' => $idCliente])->one();

            if (!$carrinho) {
                $carrinho = new Carrinho();
                $carrinho->id_cliente = $idCliente;
                if (!$carrinho->save()) {
                    Yii::error("Erro ao criar carrinho: " . print_r($carrinho->errors, true));
                    throw new \yii\web\ServerErrorHttpException('Não foi possível criar o carrinho.');
                }
            }
        } else {
            $idTemp = $request->headers->get('X-Temp-Id') ?: Yii::$app->session->getId();
            $carrinho = Carrinho::find()->where(['id_temp' => $idTemp])->one();

            if (!$carrinho) {
                $carrinho = new Carrinho();
                $carrinho->id_temp = $idTemp;
                if (!$carrinho->save()) {
                    Yii::error("Erro ao criar carrinho temporário: " . print_r($carrinho->errors, true));
                    throw new \yii\web\ServerErrorHttpException('Não foi possível criar o carrinho temporário.');
                }
            }
        }

        $conditions = ['id_carrinho' => $carrinho->id_carrinho];
        if ($idVariacao) {
            $conditions['id_variacao'] = $idVariacao;
        } else {
            $conditions['id_produto'] = $produto->id_produto;
        }

        $item = Itemcarrinho::findOne($conditions);

        if ($item) {
            $item->quantidade += 1;
        } else {
            $item = new Itemcarrinho($conditions);
            $item->quantidade = 1;
        }

        if (!$item->save()) {
            Yii::error("Erro ao salvar item: " . print_r($item->errors, true));
            throw new \yii\web\ServerErrorHttpException('Não foi possível adicionar o produto ao carrinho.');
        }

        Yii::$app->response->statusCode = 201;
        return [
            'success' => true,
            'message' => 'Produto adicionado ao carrinho.',
            'data' => [
                'carrinho_id' => $carrinho->id_carrinho,
                'tipo' => $isGuest ? 'temporario' : 'permanente'
            ]
        ];
    }
public function actionPromocoes()
{
    $query = Produto::find()
        ->where(['em_promocao' => 1])
        ->with(['categoria', 'variacaoprodutos']);

    return new ActiveDataProvider([
        'query' => $query,
        'pagination' => [
            'pageSize' => Yii::$app->request->get('per-page', 8),
            'pageParam' => 'page',
            'pageSizeParam' => 'per-page',
        ],
    ]);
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
            'relacionados' => $relacionados,
        ];
    }

    public function actionMarcas()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $marcas = (new \yii\db\Query())
        ->select(['marca' => 'DISTINCT TRIM(UPPER(marca))'])
        ->from('produto')
        ->where(['IS NOT', 'marca', null])
        ->andWhere(['<>', 'marca', ''])
        ->all();

    return $marcas;
}

public function actionPorMarca($nome)
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $produtos = Produto::find()
        ->where(['like', 'LOWER(TRIM(marca))', strtolower(trim($nome))])
        ->andWhere(['disponivel' => 1]) // opcional: só disponíveis
        ->with(['categoria', 'variacaoprodutos']) // se quiser joins
        ->all();

    return $produtos;
}


}
