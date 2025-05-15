<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "itempedido".
 *
 * @property int $id_item
 * @property int|null $id_pedido
 * @property int|null $id_variacao
 * @property int|null $quantidade
 * @property float|null $preco_unitario
 *
 * @property Pedido $pedido
 * @property Variacaoproduto $variacao
 */
class Itempedido extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'itempedido';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pedido', 'id_variacao', 'quantidade', 'preco_unitario'], 'default', 'value' => null],
            [['id_pedido', 'id_variacao', 'quantidade'], 'integer'],
            [['preco_unitario'], 'number'],
            [['id_pedido'], 'exist', 'skipOnError' => true, 'targetClass' => Pedido::class, 'targetAttribute' => ['id_pedido' => 'id_pedido']],
            [['id_variacao'], 'exist', 'skipOnError' => true, 'targetClass' => Variacaoproduto::class, 'targetAttribute' => ['id_variacao' => 'id_variacao']],
            [['quantidade'], 'integer', 'min' => 1, 'message' => 'A quantidade mínima é 1.'],
            [['preco_unitario'], 'number', 'min' => 0, 'message' => 'O preço deve ser positivo.'],
            [['id_variacao'], 'validateEstoqueDisponivel'],

        ];
    }

    /**
 * Verifica se há estoque suficiente para a quantidade solicitada
 */
public function validateEstoqueDisponivel($attribute, $params)
{
    if ($this->id_variacao && $this->quantidade) {
$variacao = \app\models\Variacaoproduto::find()
    ->with('produto')
    ->where(['id_variacao' => $this->id_variacao])
    ->one();


if ($variacao && $variacao->produto && isset($variacao->produto->stock) && $this->quantidade > $variacao->produto->stock) {
            // REGISTRA INTERESSE
            $produto = $variacao->produto;

            $jaExiste = \app\models\InteresseProduto::find()
                ->where([
                    'id_cliente' => Yii::$app->user->identity->id,
                    'id_produto' => $produto->id_produto,
                    'notificado' => false,
                ])
                ->exists();

            if (!$jaExiste) {
                $interesse = new \app\models\InteresseProduto();
                $interesse->id_cliente = Yii::$app->user->identity->id;
                $interesse->id_produto = $produto->id_produto;
                        $interesse->save(false);
            }

            // CRIA NOTIFICAÇÃO NO SISTEMA
            $notificacao = new \app\models\Notificacao();
            $notificacao->titulo = ' Produto Esgotado';
            $notificacao->mensagem = 'O cliente ' . Yii::$app->user->identity->nome . ' demonstrou interesse no produto "' . $produto->nome . '".';
            $notificacao->tipo = 'interesse';
            $notificacao->id_referencia = $produto->id_produto;
            $notificacao->data_envio = date('Y-m-d H:i:s');
            $notificacao->id_cliente = Yii::$app->user->identity->id;
            $notificacao->save(false);

            // Exibe erro ao usuário
            $this->addError($attribute, 'Estoque insuficiente para esta quantidade.');
        }
    }
}

public function afterSave($insert, $changedAttributes)
{
    parent::afterSave($insert, $changedAttributes);
    $produto = $this->variacao->produto ?? null;

    if ($produto) {
        $produto->stock = max(0, $produto->stock - $this->quantidade); // evita negativo
        $produto->save(false); // salva sem validação
    }
}


public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    // Verificação baseada no DUC: não pode excluir se pedido já está confirmado/finalizado
    if ($this->pedido && in_array($this->pedido->status, ['confirmado', 'entregue', 'finalizado'])) {
        $this->addError('id_item', 'Este item pertence a um pedido já confirmado/finalizado e não pode ser excluído.');
        return false;
    }

    return true;
}


    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_item' => 'Id Item',
            'id_pedido' => 'Id Pedido',
            'id_variacao' => 'Id Variacao',
            'quantidade' => 'Quantidade',
            'preco_unitario' => 'Preco Unitario',
        ];
    }

    /**
     * Gets query for [[Pedido]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPedido()
    {
        return $this->hasOne(Pedido::class, ['id_pedido' => 'id_pedido']);
    }

    /**
     * Gets query for [[Variacao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVariacao()
    {
        return $this->hasOne(Variacaoproduto::class, ['id_variacao' => 'id_variacao']);
    }

    /**
 * Atalho para acessar o cliente do pedido.
 * @return \yii\db\ActiveQuery|null
 */
public function getCliente()
{
    return $this->pedido ? $this->pedido->getCliente() : null;
}

/**
 * Atalho para acessar o produto da variação.
 * @return \yii\db\ActiveQuery|null
 */
public function getProduto()
{
    return $this->hasOne(Produto::class, ['id_produto' => 'id_produto'])
        ->via('variacao');
}



}
