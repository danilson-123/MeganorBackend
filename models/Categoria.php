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
 * Impede nomes duplicados (ignora letras maiúsculas, acentos e espaços extras)
 */
public function validateNomeUnico($attribute, $params)
{
    $nomeInput = $this->normalizarTexto($this->$attribute);

    $categorias = self::find()->all();

    foreach ($categorias as $categoria) {
        // Pula se for o mesmo registro (no caso de atualização)
        if (!$this->isNewRecord && $categoria->id_categoria == $this->id_categoria) {
            continue;
        }

        $nomeExistente = $this->normalizarTexto($categoria->nome);

        if ($nomeInput === $nomeExistente) {
            $this->addError($attribute, 'Já existe uma categoria com esse nome.');
            break;
        }
    }
}

/**
 * Função auxiliar para remover acentos, espaços e converter para lowercase
 */
private function normalizarTexto($texto)
{
    $texto = trim(mb_strtolower($texto, 'UTF-8'));

    // Remove acentos
    $texto = transliterator_transliterate('Any-Latin; Latin-ASCII; [\u0100-\u7fff] remove', $texto);

    // Remove espaços duplicados e quebra de linha
    $texto = preg_replace('/\s+/', ' ', $texto);

    return $texto;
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
        $linkcategoria = Yii::$app->urlManager->createAbsoluteUrl([
    'produto/index',
    'ProdutoSearch[id_categoria]' => $this->id_categoria
]);
      try {
    Yii::$app->mailer->compose()
        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
        ->setTo($cliente->email)
        ->setSubject('📢 Novas Promoções no ar!')
        ->setTextBody("Olá {$cliente->nome},\n\nTemos novidades! Produtos em promoção estão disponíveis agora.\nAcesse diretamente aqui: $linkcategoria\n\nBoas compras!\nMeganor")
        ->send();
} catch (\Throwable $e) {
    Yii::error("Erro ao enviar email de promoção para cliente ID {$cliente->id_cliente}: " . $e->getMessage(), __METHOD__);
}

    }
}
 public function fields()
    {
        return [
            'nome',
            'descricao',
        ];
    }

    public function extraFields()
{
    return [
        'produtos' => function ($model) {
            return array_map(function ($produto) {
                return [
                    'nome' => $produto->nome,
                    'descricao' => $produto->descricao,
                    'preco' => (float) $produto->preco,
                    'disponivel' => (bool) $produto->disponivel,
                    'imagem' => Yii::$app->request->hostInfo . $produto->imagem,
                ];
            }, $model->produtos);
        }
    ];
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
