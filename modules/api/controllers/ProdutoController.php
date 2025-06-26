<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\data\ActiveDataProvider;
use yii\filters\auth\HttpBearerAuth;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use app\models\Produto;
use app\models\Carrinho;
use app\models\Itemcarrinho;

class ProdutoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'relacionados', 'adicionar-ao-carrinho', 'view'],
        ];

        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actionIndex()
    {
        $searchModel = new \app\models\search\ProdutoSearch();
        $searchModel->clienteMode = true;

        return new ActiveDataProvider([
            'query' => $searchModel->search(Yii::$app->request->queryParams)->query->with(['categoria']),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
    }

    public function actionView($id)
    {
        // Permitir acesso público, mas bloquear perfis autenticados que não sejam cliente
        if (!Yii::$app->user->isGuest && Yii::$app->user->identity->perfil !== 'cliente') {
            throw new \yii\web\ForbiddenHttpException('Acesso permitido apenas a clientes.');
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
        $produto = Produto::findOne($id);
        if (!$produto || $produto->disponivel != 1) {
            throw new NotFoundHttpException('Produto não disponível ou inexistente.');
        }

        $request = Yii::$app->request;
        $idVariacao = $request->post('id_variacao');

        if (count($produto->variacoes) > 0 && !$idVariacao) {
            throw new BadRequestHttpException('Variação obrigatória para este produto.');
        }

        $idCliente = Yii::$app->user->id ?? null;

        // Lê ID temporário do header ou sessão
        $idTemp = $request->headers->get('X-Temp-Id') ?: Yii::$app->session->get('id_temp');

        if (!$idCliente && !$idTemp) {
            $idTemp = uniqid('sess_', true);
            Yii::$app->session->set('id_temp', $idTemp);
        }

        $carrinho = Carrinho::find()
            ->where(['or',
                ['id_cliente' => $idCliente ?: null],
                ['id_temp' => $idCliente ? null : $idTemp]
            ])
            ->one();

        if (!$carrinho) {
            $carrinho = new Carrinho();
            $carrinho->id_cliente = $idCliente ?: null;
            $carrinho->id_temp = $idCliente ? null : $idTemp;
            $carrinho->save(false);
        }

        if ($idVariacao) {
            $item = Itemcarrinho::findOne([
                'id_carrinho' => $carrinho->id_carrinho,
                'id_variacao' => $idVariacao,
            ]);
        } else {
            $item = Itemcarrinho::findOne([
                'id_carrinho' => $carrinho->id_carrinho,
                'id_produto' => $produto->id_produto,
                'id_variacao' => null,
            ]);
        }

        if ($item) {
            $item->quantidade += 1;
        } else {
            $item = new Itemcarrinho([
                'id_carrinho' => $carrinho->id_carrinho,
                'quantidade' => 1,
            ]);

            if ($idVariacao) {
                $item->id_variacao = $idVariacao;
            } else {
                $item->id_produto = $produto->id_produto;
            }
        }

        if (!$item->save(false)) {
            Yii::$app->response->statusCode = 500;
            return ['erro' => 'Erro ao adicionar ao carrinho.'];
        }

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
            'relacionados' => $relacionados,
        ];
    }
}
