<?php

namespace app\models;
use app\components\Auditoria;

use Yii;

/**
 * This is the model class for table "categoria".
 *
 * @property int $id_categoria
 * @property string|null $nome
 * @property string|null $descricao
 *
 * @property Produto[] $produtos
 */
class Categoria extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'categoria';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'descricao'], 'default', 'value' => null],
            [['descricao'], 'string'],
            [['nome'], 'string', 'max' => 100],
            [['nome'], 'required'],
            [['nome'], 'validateNomeUnico'],
        ];
    }

    /**
 * Impede nomes duplicados (case-insensitive)
 */
public function validateNomeUnico($attribute, $params)
{
    $query = self::find()->where(['like', 'nome', $this->$attribute]);

    if (!$this->isNewRecord) {
        $query->andWhere(['<>', 'id_categoria', $this->id_categoria]);
    }

    if ($query->exists()) {
        $this->addError($attribute, 'Já existe uma categoria com esse nome.');
    }
}

public function afterSave($insert, $changedAttributes)
{
    parent::afterSave($insert, $changedAttributes);

    if (strtolower($this->nome) === 'promoções') {
        $temProdutos = $this->getProdutos()->exists();

        if ($temProdutos) {
            $this->enviarNotificacaoPromocao();
        }
    }
}

public function enviarNotificacaoPromocao()
{
    $clientes = \app\models\Cliente::find()->where(['ativo' => 1])->all();
    $linkPromocoes = Yii::$app->urlManager->createAbsoluteUrl(['/site/promocoes']); // ou a rota da página real

    foreach ($clientes as $cliente) {
        // Notificação interna
        $notificacao = new \app\models\Notificacao();
        $notificacao->id_cliente = $cliente->id_cliente;
        $notificacao->titulo = 'Novas Promoções!';
        $notificacao->mensagem = 'Foram lançadas novas promoções! Clique para ver os produtos com desconto.';
        $notificacao->tipo = 'promoção';
        $notificacao->data_envio = date('Y-m-d H:i:s');
        $notificacao->lida = 0;
        $notificacao->save(false);

        // E-mail
        Yii::$app->mailer->compose()
            ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
            ->setTo($cliente->email)
            ->setSubject('📢 Novas Promoções no ar!')
            ->setTextBody("Olá {$cliente->nome},\n\nTemos novidades! Produtos em promoção estão disponíveis agora.\nAcesse diretamente aqui: $linkcategoria\n\nBoas compras!\nMeganor")
            ->send();
    }
}

/**
 * Impede remoção se houver produtos vinculados
 */
public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    if ($this->getProdutos()->exists()) {
        $this->addError('id_categoria', 'Não é possível remover esta categoria pois ela possui produtos associados.');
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
            'id_categoria' => 'Id Categoria',
            'nome' => 'Nome',
            'descricao' => 'Descricao',
        ];
    }

    /**
     * Gets query for [[Produtos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProdutos()
    {
        return $this->hasMany(Produto::class, ['id_categoria' => 'id_categoria']);
    }

}
