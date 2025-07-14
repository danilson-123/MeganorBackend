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
 * @property int|null $disponivel  // substituído stock por disponivel (boolean)
 * @property int|null $id_categoria
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Categoria $categoria
 * @property Variacaoproduto[] $variacaoprodutos
 */
class Produto extends \yii\db\ActiveRecord
{
    const IVA_PERCENTUAL = 23;
    public $uploadFicheiro;
    public $categoriaAnterior;
  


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
            [['nome', 'descricao', 'preco', 'disponivel', 'id_categoria'], 'default', 'value' => null],
           [['nome', 'marca', 'descricao', 'disponivel', 'id_categoria'], 'required'],

[
    'preco',
    'required',
    'when' => function ($model) {
        if (empty($model->id_categoria)) return true;
        $categoria = Categoria::findOne($model->id_categoria);
        return !$categoria || !$categoria->preco_opcional;
    },
    'whenClient' => "function (attribute, value) {
        const select = document.getElementById('produto-id_categoria');
        const selectedOption = select.options[select.selectedIndex];
        return selectedOption && selectedOption.dataset.precoOpcional !== '1';
    }"
],

            [['descricao'], 'string'],
            [['preco'], 'number'],
            [['desconto_base'], 'number', 'min' => 0, 'max' => 100],
            [['disponivel', 'id_categoria'], 'integer'],
            [['disponivel'], 'boolean'], // validar booleano para disponivel
            [['created_at', 'updated_at'], 'safe'],
            [['nome', 'marca'], 'string', 'max' => 100],
            [['id_categoria'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['id_categoria' => 'id_categoria']],
            [['nome'], 'unique', 'message' => 'Já existe um produto com este nome.'],
            [['peso'], 'required'],
            [['peso'], 'number', 'min' => 0, 'max' => 9999],

           [
     ['uploadFicheiro'],
     'file',
     'skipOnEmpty' => false,
     'extensions' => 'jpg, jpeg, png',
     'maxSize' => 1024 * 1024 * 2,
     'when' => function ($model) {
        return $model->isNewRecord;
     },
     'whenClient' => "function (attribute, value) {
        return $('#produto-id_produto').val() === '';
     }",
     'message' => 'Por favor, envie uma imagem do produto.',

      ],
     [['em_promocao'], 'boolean'],
       [['percentual_desconto'], 'number', 'min' => 0, 'max' => 100],
      [['preco_promocional'], 'number'],
       [['percentual_desconto'], 'required', 'when' => function($model) {
      return $model->em_promocao == true;
      }, 'whenClient' => "function (attribute, value) {
       return $('#produto-em_promocao').is(':checked');
     }"],
     [['id_marca'], 'integer'],
     [['id_marca'], 'exist', 'skipOnError' => true, 'targetClass' => Marca::class, 'targetAttribute' => ['id_marca' => 'id_marca']],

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
            'disponivel' => 'Disponível',
            'id_categoria' => 'Id Categoria',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'peso' => 'Peso (kg)',
            'desconto_base' => 'Desconto Base (%)',
        ];
    }
   public function getPrecoComIva()
{
    $precoBase = $this->em_promocao && $this->preco_promocional !== null
        ? $this->preco_promocional
        : $this->preco;

    return round($precoBase * (1 + self::IVA_PERCENTUAL / 100), 2);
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
        public function fields()
{
    return [
        'id_produto', 
        'nome',
        'descricao',
        'marca',
         'preco_com_iva' => function ($model) {
    return $model->getPrecoComIva();
},
'preco_com_iva_original' => function ($model) {
    return round($model->preco * (1 + self::IVA_PERCENTUAL / 100), 2);
},
'em_promocao' => function($model) {
    return (bool)$model->em_promocao; // Converte 1 para true, 0 para false
},
'preco' => function ($model) {
    return (float) $model->preco;
},
'preco_promocional' => function ($model) {
    return $model->getPrecoPromocionalCalculado();
},

'percentual_desconto' => function ($model) {
    if (!$model->em_promocao || $model->percentual_desconto <= 0) {
        return null;
    }
    return $model->percentual_desconto;
},

'desconto_base' => function ($model) {
    return (float) $model->desconto_base;
},
'preco_com_desconto_base' => function ($model) {
    return $model->getPrecoComDescontoBase();
},
'preco_final' => function ($model) {
    return $model->getPrecoFinal();
},


        'disponivel' => function ($model) {
            return (bool) $model->disponivel;
        },
       'imagem' => function ($model) {
       return Yii::$app->request->hostInfo . '/' . ltrim($model->imagem, '/');
       },
         'categoria' => function ($model) {
    return $model->categoria ? [
        'nome' => $model->categoria->nome,
        'descricao' => $model->categoria->descricao,
        'preco_opcional' => (bool) $model->categoria->preco_opcional,
    ] : null;
},

        'variacoes' => function ($model) {
            return array_map(function ($v) {
                return [
                    'id_variacao' => $v->id_variacao, 
                    'cor' => $v->cor,
                    'manual_instrucao' => $v->manual_instrucao 
                        ? Yii::$app->request->hostInfo . '/' . ltrim($v->manual_instrucao, '/')
                        : null,
                    'video_instalacao' => $v->video_instalacao,
                ];
            }, $model->variacoes);
        },
    ];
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

public function afterDelete()
{
    parent::afterDelete();

    // Atualiza total de produtos da marca, se houver
    if ($this->id_marca) {
        self::updateMarcaTotal($this->id_marca);
    }
}


public function afterSave($insert, $changedAttributes)
{
    parent::afterSave($insert, $changedAttributes);

    // Atualiza total de produtos da marca automaticamente
    if ($this->id_marca) {
        self::updateMarcaTotal($this->id_marca);
    }

    // Buscar categoria atual forçadamente
    $categoriaAtual = Categoria::findOne($this->id_categoria);

    // Verifica se o produto mudou para indisponível (disponivel == 0) → Produto sobconsulta
    if (array_key_exists('disponivel', $changedAttributes) && $this->disponivel == 0) {
        $notificacaoExiste = \app\models\Notificacao::find()
            ->where([
                'tipo' => 'sistema',
                'id_referencia' => $this->id_produto,
            ])
            ->andWhere(['like', 'titulo', 'Produto sobconsulta'])
            ->exists();

        if (!$notificacaoExiste) {
            $funcionarios = \app\models\Funcionario::find()
                ->where(['perfil' => ['gerente', 'secretario']])
                ->andWhere(['ativo' => 1])
                ->all();

            foreach ($funcionarios as $funcionario) {
                $notificacao = new \app\models\Notificacao();
                $notificacao->titulo = '📦 Produto sobconsulta';
                $notificacao->mensagem = "O produto '{$this->nome}' está sobconsulta.";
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
                        ->setSubject("📦 Produto sob consulta - {$this->nome}")
                        ->setTextBody("Olá {$funcionario->nome},\n\nO produto '{$this->nome}' está sob consulta.\n\nAcesse o sistema para mais informações.")
                        ->send();
                } catch (\Throwable $e) {
                    Yii::error("Erro ao enviar e-mail de produto sobconsulta: " . $e->getMessage(), __METHOD__);
                }
            }
        }
    }

    // Remover notificações de "Produto sobconsulta" se produto foi reabastecido (disponivel == 1)
    if (array_key_exists('disponivel', $changedAttributes) && $this->disponivel == 1) {
        \app\models\Notificacao::deleteAll([
            'tipo' => 'sistema',
            'id_referencia' => $this->id_produto,
            'titulo' => '📦 Produto sobconsulta',
        ]);
    }

    // Notificar clientes interessados quando produto ficou disponível (disponivel mudou de 0 para 1)
    if (array_key_exists('disponivel', $changedAttributes) && $changedAttributes['disponivel'] == 0 && $this->disponivel == 1) {
        $interessados = \app\models\InteresseProduto::find()
            ->where(['id_produto' => $this->id_produto, 'notificado' => false])
            ->all();

        foreach ($interessados as $interesse) {
            $cliente = $interesse->cliente;
            if (!$cliente) continue;

            $notificacao = new \app\models\Notificacao();
            $notificacao->titulo = 'Produto Disponível!';
            $notificacao->mensagem = "O produto '{$this->nome}' está disponível novamente! Aproveite e finalize sua compra.";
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
                    ->setTextBody("Olá {$cliente->nome},\n\nO produto '{$this->nome}' está disponível novamente!\n\nCorre para garantir o seu!\n\nEquipe Meganor.")
                    ->send();
            } catch (\Throwable $e) {
                Yii::error("Erro ao enviar e-mail para cliente sobre produto disponível: " . $e->getMessage(), __METHOD__);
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

        if ($insert) {
            $this->created_at = $now;
            $this->desconto_base = 25.00; // Aplica 25% de desconto base automaticamente
        }

       if ($this->em_promocao && $this->percentual_desconto > 0) {
    $precoDescontado = $this->preco;

    if ($this->desconto_base > 0) {
        $precoDescontado *= (1 - $this->desconto_base / 100);
    }

    $precoDescontado *= (1 - $this->percentual_desconto / 100);

    $this->preco_promocional = round($precoDescontado, 2);
} else {
    $this->preco_promocional = null;
}


        if (!empty($this->id_categoria)) {
            $categoria = Categoria::findOne($this->id_categoria);
            if ($categoria && strtolower($categoria->nome) === 'promoções') {
                $this->addError('id_categoria', 'Não é permitido associar produtos manualmente à categoria "Promoções".');
                return false;
            }

            if (!$this->em_promocao) {
                $this->percentual_desconto = null;
            }
        }

        $this->updated_at = $now;
        return true;
    }

    return false;
}
public function getPrecoPromocionalCalculado()
{
    $preco = $this->preco;

    // Aplica desconto base
    if ($this->desconto_base > 0) {
        $preco *= (1 - $this->desconto_base / 100);
    }

    // Aplica desconto promocional
    if ($this->em_promocao && $this->percentual_desconto > 0) {
        $preco *= (1 - $this->percentual_desconto / 100);
    }

    return round($preco, 2);
}


public function getPrecoFinal($cliente = null)
{
    $preco = $this->preco;

    // Aplicar desconto base
    if ($this->desconto_base) {
        $preco *= (1 - $this->desconto_base / 100);
    }

    // Desconto do cliente
    if ($cliente && $cliente->desconto_percentual) {
        $preco *= (1 - $cliente->desconto_percentual / 100);
    }

    // Desconto promocional
    if ($this->em_promocao && $this->percentual_desconto) {
        $preco *= (1 - $this->percentual_desconto / 100);
    }

    // Aplicar IVA (23%)
    $precoComIva = $preco * (1 + self::IVA_PERCENTUAL / 100);

    return round($precoComIva, 2);
}

public function getPrecoComDescontoBase()
{
    if ($this->desconto_base && $this->desconto_base > 0) {
        return round($this->preco * (1 - $this->desconto_base / 100), 2);
    }
    return round($this->preco, 2);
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
   public function getVariacoes()
{
    return $this->hasMany(Variacaoproduto::class, ['id_produto' => 'id_produto'])
                ->andWhere(['ativo' => true]);
}

public function getVariacaoAtiva()
{
    foreach ($this->variacaoprodutos as $variacao) {
        if ($variacao->ativo) {
            return $variacao;
        }
    }
    return null;
}
public function getVariacaoprodutos()
{
    return $this->hasMany(Variacaoproduto::class, ['id_produto' => 'id_produto']);
}

public function getItemcarrinhos()
{
    return $this->hasMany(Itemcarrinho::class, ['id_variacao' => 'id_variacao']);
}

/**
 * Gets query for [[Marca]].
 *
 * @return \yii\db\ActiveQuery
 */
public function getMarca()
{
    return $this->hasOne(Marca::class, ['id_marca' => 'id_marca']);
}

public static function updateMarcaTotal($idMarca)
{
    $count = self::find()->where(['id_marca' => $idMarca])->count();
    Yii::$app->db->createCommand()
        ->update('marca', ['total_produtos' => $count], ['id_marca' => $idMarca])
        ->execute();
}


}
