<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "produto".
 *
 * @property int $id_produto
 * @property string|null $nome
 * @property string|null $descricao
 * @property float|null $preco
 * @property int|null $stock
 * @property int|null $id_categoria
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Categoria $categoria
 * @property Variacaoproduto[] $variacaoprodutos
 */
class Produto extends \yii\db\ActiveRecord
{
    public $uploadFicheiro;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'produto';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'descricao', 'preco', 'stock', 'id_categoria'], 'default', 'value' => null],
            [['nome', 'descricao', 'preco', 'stock', 'id_categoria'], 'required'], 
            [['descricao'], 'string'],
            [['preco'], 'number'],
            [['stock', 'id_categoria'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['nome', 'marca'], 'string', 'max' => 100],
            [['id_categoria'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['id_categoria' => 'id_categoria']],
           [
    ['uploadFicheiro'],
    'file',
    'skipOnEmpty' => function ($model) {
        return !$model->isNewRecord && !empty($model->imagem);
    },
    'extensions' => 'jpg, jpeg, png',
    'maxSize' => 1024 * 1024 * 2,
],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_produto' => 'Id Produto',
            'nome' => 'Nome',
            'marca' => 'Marca',
            'descricao' => 'Descricao',
            'preco' => 'Preco',
            'stock' => 'Stock',
            'id_categoria' => 'Id Categoria',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function saveWebpImage($upload)
{
    $ext = strtolower($upload->extension);
    $nomeBase = 'produto_' . uniqid();
    $webpDir = Yii::getAlias('@webroot/uploads/produto');

    if (!is_dir($webpDir)) {
        mkdir($webpDir, 0775, true);
    }

    $webpPath = $webpDir . '/' . $nomeBase . '.webp';

    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($upload->tempName);
            break;
        case 'png':
            $image = imagecreatefrompng($upload->tempName);
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
            break;
        default:
            return false;
    }

    imagewebp($image, $webpPath, 85);
    imagedestroy($image);

    return 'uploads/produto/' . $nomeBase . '.webp';
}

    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
    
        if ($this->getVariacaoprodutos()->exists()) {
            $this->addError('id_produto', 'Este produto possui variações associadas e não pode ser excluído.');
            return false;
        }
    
        // Opcional: evitar apagar produtos já vendidos
        $vendido = \app\models\Itempedido::find()
            ->joinWith('variacao')
            ->where(['variacaoproduto.id_produto' => $this->id_produto])
            ->exists();
    
        if ($vendido) {
            $this->addError('id_produto', 'Este produto já foi vendido e não pode ser excluído.');
            return false;
        }
    
        return true;
    }
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
    
        //  Notificação de promoção (mantida)
        if ($insert && $this->categoria && strtolower($this->categoria->nome) === 'promoções') {
            $this->categoria->enviarNotificacaoPromocao();
        }
    
        //  Verifica se o stock baixou para ≤ 3 e se houve mudança
        if (array_key_exists('stock', $changedAttributes) && $this->stock <= 3) {
            $notificacaoExiste = \app\models\Notificacao::find()
                ->where([
                    'tipo' => 'sistema',
                    'id_referencia' => $this->id_produto,
                ])
                ->andWhere(['like', 'titulo', 'Stock Baixo'])
                ->exists();
    
            if (!$notificacaoExiste) {
                $destinatarios = \app\models\Funcionario::find()
                    ->where(['perfil' => ['gerente', 'secretario']])
                    ->andWhere(['ativo' => 1])
                    ->all();
    
                foreach ($destinatarios as $funcionario) {
                    $notificacao = new \app\models\Notificacao();
                    $notificacao->titulo = '⚠️ Stock Baixo';
                    $notificacao->mensagem = "O produto '{$this->nome}' está com apenas {$this->stock} unidades em stock.";
                    $notificacao->tipo = 'sistema';
                    $notificacao->data_envio = date('Y-m-d H:i:s');
                    $notificacao->id_funcionario = $funcionario->id_funcionario;
                    $notificacao->id_referencia = $this->id_produto;
                    $notificacao->lida = 0;
                    $notificacao->save(false);
    
                    try {
                        Yii::$app->mailer->compose()
                            ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                            ->setTo($funcionario->email)
                            ->setSubject("⚠️ Estoque Baixo - {$this->nome}")
                            ->setTextBody("Olá {$funcionario->nome},\n\nO produto '{$this->nome}' está com apenas {$this->stock} unidades em stock.\n\nAcesse o sistema para mais detalhes.")
                            ->send();
    
                        Yii::info("E-mail enviado para {$funcionario->email}", __METHOD__);
    
                    } catch (\Throwable $e) {
                        Yii::error("Erro ao enviar email de stock baixo: " . $e->getMessage(), __METHOD__);
                    }
                }
            }
        }
    
        // NOVO: Notificar quando o produto estiver esgotado (stock == 0)
        if (array_key_exists('stock', $changedAttributes) && $this->stock == 0) {
            $notificacaoExiste = \app\models\Notificacao::find()
                ->where([
                    'tipo' => 'sistema',
                    'id_referencia' => $this->id_produto,
                ])
                ->andWhere(['like', 'titulo', 'Produto Esgotado'])
                ->exists();
    
            if (!$notificacaoExiste) {
                $funcionarios = \app\models\Funcionario::find()
                    ->where(['perfil' => ['gerente', 'secretario']])
                    ->andWhere(['ativo' => 1])
                    ->all();
    
                foreach ($funcionarios as $funcionario) {
                    $notificacao = new \app\models\Notificacao();
                    $notificacao->titulo = '📦 Produto Esgotado';
                    $notificacao->mensagem = "O produto '{$this->nome}' está esgotado.";
                    $notificacao->tipo = 'sistema';
                    $notificacao->data_envio = date('Y-m-d H:i:s');
                    $notificacao->id_funcionario = $funcionario->id_funcionario;
                    $notificacao->id_referencia = $this->id_produto;
                    $notificacao->lida = 0;
                    $notificacao->save(false);
    
                    try {
                        Yii::$app->mailer->compose()
                            ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                            ->setTo($funcionario->email)
                            ->setSubject("📦 Produto Esgotado - {$this->nome}")
                            ->setTextBody("Olá {$funcionario->nome},\n\nO produto '{$this->nome}' está esgotado.\n\nAcesse o sistema para mais informações.")
                            ->send();
                    } catch (\Throwable $e) {
                        Yii::error("Erro ao enviar e-mail de produto esgotado: " . $e->getMessage(), __METHOD__);
                    }
                }
            }
        }
    
        // Remover notificações se stock for reabastecido (> 3)
        if (array_key_exists('stock', $changedAttributes) && $this->stock > 3) {
            \app\models\Notificacao::deleteAll([
                'tipo' => 'sistema',
                'id_referencia' => $this->id_produto,
                'titulo' => '⚠️ Stock Baixo',
            ]);
        }
    
        // 🔔 Notificar clientes interessados quando produto foi reabastecido (de 0 para > 0)
        if (array_key_exists('stock', $changedAttributes) && $changedAttributes['stock'] == 0 && $this->stock > 0) {
            $interessados = \app\models\InteresseProduto::find()
                ->where(['id_produto' => $this->id_produto, 'notificado' => false])
                ->all();
    
            foreach ($interessados as $interesse) {
                $cliente = $interesse->cliente;
                if (!$cliente) continue;
    
                $notificacao = new \app\models\Notificacao();
                $notificacao->titulo = 'Produto Disponível!';
                $notificacao->mensagem = "O produto '{$this->nome}' voltou ao stock! Aproveite e finalize sua compra.";
                $notificacao->tipo = 'produto';
                $notificacao->data_envio = date('Y-m-d H:i:s');
                $notificacao->id_cliente = $cliente->id_cliente;
                $notificacao->id_referencia = $this->id_produto;
                $notificacao->lida = 0;
                $notificacao->save(false);
    
                try {
                    Yii::$app->mailer->compose()
                        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                        ->setTo($cliente->email)
                        ->setSubject("📦 Produto disponível novamente - {$this->nome}")
                        ->setTextBody("Olá {$cliente->nome},\n\nO produto '{$this->nome}' voltou ao stock!\n\nCorre para garantir o seu!\n\nEquipe Meganor.")
                        ->send();
                } catch (\Throwable $e) {
                    Yii::error("Erro ao enviar e-mail para cliente sobre produto reabastecido: " . $e->getMessage(), __METHOD__);
                }
    
                $interesse->notificado = true;
                $interesse->save(false);
            }
        }
    }
    
    
    public function beforeSave($insert)
{
    if (parent::beforeSave($insert)) {
        $now = date('Y-m-d H:i:s');
        if ($this->isNewRecord) {
            $this->created_at = $now;
        }
        $this->updated_at = $now;
        return true;
    }
    return false;
}

    

    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id_categoria' => 'id_categoria']);
    }

    /**
     * Gets query for [[Variacaoprodutos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVariacaoprodutos()
    {
        return $this->hasMany(Variacaoproduto::class, ['id_produto' => 'id_produto']);
    }

}
