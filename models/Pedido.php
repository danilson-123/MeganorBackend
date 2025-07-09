<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pedido".
 *
 * @property int $id_pedido
 * @property int|null $id_cliente
 * @property string|null $data_pedido
 * @property string|null $status
 * @property float|null $total
 * @property int|null $id_endereco
 * @property int|null $id_metodo
 * @property int|null $id_envio
 * @property int|null $pagamento_confirmado
 * @property string|null $data_confirmacao_pagamento
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Cliente $cliente
 * @property Endereco $endereco
 * @property Metodoenvio $envio
 * @property Instalacao[] $instalacaos
 * @property Itempedido[] $itempedidos
 * @property Metodopagamento $metodo
 */
class Pedido extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pedido';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente', 'data_pedido', 'status', 'total', 'id_endereco', 'id_metodo', 'id_envio', 'data_confirmacao_pagamento'], 'default', 'value' => null],
            [['pagamento_confirmado'], 'default', 'value' => 0],
            [['id_cliente', 'id_endereco', 'id_metodo', 'id_envio', 'pagamento_confirmado'], 'integer'],
            [['data_pedido', 'data_confirmacao_pagamento', 'created_at', 'updated_at'], 'safe'],
            [['total'], 'number'],
            [['status'], 'string', 'max' => 50],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
            [['id_endereco'], 'exist', 'skipOnError' => true, 'targetClass' => Endereco::class, 'targetAttribute' => ['id_endereco' => 'id_endereco']],
            [['id_metodo'], 'exist', 'skipOnError' => true, 'targetClass' => Metodopagamento::class, 'targetAttribute' => ['id_metodo' => 'id_metodo']],
            [['id_envio'], 'exist', 'skipOnError' => true, 'targetClass' => Metodoenvio::class, 'targetAttribute' => ['id_envio' => 'id_envio']],
            [['id_endereco', 'id_metodo'], 'required', 'when' => function($model) {
                return Yii::$app->user->identity->perfil === 'cliente';
            }, 'whenClient' => "function (attribute, value) {
                return $('#user-perfil').val() === 'cliente';
            }", 'message' => 'Este campo é obrigatório para clientes.'],
            [['id_envio'], 'required', 'when' => function ($model) {
    return $model->status === 'Enviado';
}, 'message' => 'Selecione o método de envio ao escolher o status Enviado.']

        ];
    }
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        // Não excluir se tiver itens vinculados
        if ($this->getItempedidos()->exists()) {
            $this->addError('id_pedido', 'Este pedido possui itens e não pode ser excluído.');
            return false;
        }

        // Não excluir se houver instalação associada
        if ($this->getInstalacaos()->exists()) {
            $this->addError('id_pedido', 'Este pedido possui uma instalação agendada.');
            return false;
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        if ($insert) {
            foreach ($this->itempedidos as $item) {
                $variacao = $item->variacaoproduto;

                if ($variacao) {
                    $variacao->disponivel -= $item->quantidade;  // ALTERADO: stock -> disponivel
                    $variacao->save(false);

                    // Verifica se precisa alertar sobre disponibilidade baixa
                    if ($variacao->disponivel <= 5) {  // ALTERADO: stock -> disponivel
                        $this->notificarDisponibilidadeBaixa($variacao);
                    }
                }
            }
        }    

        if ($insert) {
            $funcionarios = \app\models\Funcionario::find()
                ->where(['perfil' => ['secretario', 'gerente']])
                ->andWhere(['ativo' => 1])
                ->all();

            foreach ($funcionarios as $funcionario) {
                try {
                    $cliente = $this->cliente;

                    $mensagem = "Um novo pedido foi realizado por {$cliente->nome} (ID Cliente: {$cliente->id_cliente}).";
                    $mensagem .= "\nPedido #{$this->id_pedido} no valor de €{$this->total}, efetuado em {$this->data_pedido}.";

                    // Notificação no banco de dados
                    $notificacao = new \app\models\Notificacao();
                    $notificacao->titulo = 'Nova Encomenda';
                    $notificacao->mensagem = $mensagem;
                    $notificacao->tipo = 'encomenda';
                    $notificacao->data_envio = date('Y-m-d H:i:s');
                    $notificacao->id_funcionario = $funcionario->id_funcionario;
                    $notificacao->id_referencia = $this->id_pedido;
                    $notificacao->lida = 0;
                    $notificacao->save(false);

                    // E-mail
                    $emailTexto = "Olá {$funcionario->nome},\n\n{$mensagem}\n\nAcesse o painel da Meganor para mais detalhes.\n\nAtenciosamente,\nMeganor";

                    Yii::$app->mailer->compose()
                        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                        ->setTo($funcionario->email)
                        ->setSubject("Nova Encomenda - Pedido #{$this->id_pedido}")
                        ->setTextBody($emailTexto)
                        ->send();

                } catch (\Exception $e) {
                    Yii::error("Erro ao notificar funcionário (ID {$funcionario->id_funcionario}): " . $e->getMessage());
                }
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_pedido' => 'Id Pedido',
            'id_cliente' => 'Id Cliente',
            'data_pedido' => 'Data Pedido',
            'status' => 'Status',
            'total' => 'Total',
            'id_endereco' => 'Id Endereco',
            'id_metodo' => 'Id Metodo',
            'id_envio' => 'Id Envio',
            'pagamento_confirmado' => 'Pagamento Confirmado',
            'data_confirmacao_pagamento' => 'Data Confirmacao Pagamento',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            ['id_endereco', function ($attribute) {
             if (Yii::$app->user->identity->perfil === 'cliente') {
             $pertence = \app\models\Endereco::find()
             ->where(['id_endereco' => $this->$attribute, 'id_cliente' => Yii::$app->user->identity->id])
             ->exists();

               if (!$pertence) {
               $this->addError($attribute, 'Este endereço não pertence a você.');
             }
             }
          }],

        ];
    }

    public function beforeValidate()
{
    // Garante que cliente só tenha status Pendente quando estiver CRIANDO pedido (não ao buscar)
    if ($this->isNewRecord && Yii::$app->controller->id === 'pedido' && Yii::$app->controller->action->id === 'create') {
        if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            $this->status = 'Pendente';
            $this->pagamento_confirmado = 0;
            $this->data_confirmacao_pagamento = null;
        }
    }

    return parent::beforeValidate();
}

    public static function getStatusList($statusAtual = null)
    {
        $todos = ['Pendente', 'Confirmado', 'Enviado', 'Entregue', 'Cancelado'];
    
        if ($statusAtual === null) {
            return array_combine($todos, $todos);
        }
    
        // Corrigir capitalização se vier do banco diferente
        $statusAtual = ucfirst(strtolower(trim($statusAtual)));
    
        $indexAtual = array_search($statusAtual, $todos);
    
        if ($indexAtual === false || $indexAtual >= count($todos) - 1) {
            return [$statusAtual => $statusAtual];
        }
    
        // Se status atual for 'Enviado', permitir 'Entregue' e 'Cancelado'
        if ($statusAtual === 'Enviado') {
            $opcoesValidas = ['Enviado', 'Entregue', 'Cancelado'];
        } else {
            $opcoesValidas = array_slice($todos, $indexAtual, 2);
        }
    
        return array_combine($opcoesValidas, $opcoesValidas);
    }
    private function notificarDisponibilidadeBaixa($variacao)
    {
        $produto = $variacao->produto;
        $nomeProduto = $produto ? $produto->nome : 'Produto Desconhecido';

        $mensagem = "⚠️ O produto '{$nomeProduto}' está com disponibilidade crítica: {$variacao->disponivel} unidades."; // ALTERADO

        $funcionarios = \app\models\Funcionario::find()
            ->where(['perfil' => ['gerente', 'secretario']])
            ->andWhere(['ativo' => 1])
            ->all();

        foreach ($funcionarios as $func) {
            // Evita duplicação: não notifica de novo se já existir
            $existe = \app\models\Notificacao::find()
                ->where(['id_funcionario' => $func->id_funcionario, 'id_referencia' => $variacao->id_variacaoproduto, 'tipo' => 'disponivel', 'lida' => 0]) // ALTERADO
                ->exists();

            if (!$existe) {
                $notificacao = new \app\models\Notificacao();
                $notificacao->titulo = '⚠️ Disponibilidade Baixa'; // ALTERADO
                $notificacao->mensagem = $mensagem;
                $notificacao->tipo = 'disponivel'; // ALTERADO
               



              $notificacao->id_funcionario = $func->id_funcionario;
              $notificacao->id_referencia = $variacao->id_variacaoproduto;
              $notificacao->data_envio = date('Y-m-d H:i:s');
              $notificacao->lida = 0;
              $notificacao->save(false);
}
        // E-mail
        Yii::$app->mailer->compose()
            ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
            ->setTo($func->email)
            ->setSubject("⚠️ Produto indisponivel no momento: {$nomeProduto}")  
            ->setTextBody("Olá {$func->nome},\n\n{$mensagem}\n\nAcesse o sistema para mais detalhes.")
            ->send();
    }
}

public function fields()
{
    return array_merge(parent::fields(), [
        'fatura',
        'metodo',
        'itempedidos' => function ($model) {
            return array_map(function ($item) {
                return [
                    'id_itempedido' => $item->id_item,
                    'quantidade' => $item->quantidade,
                    'preco_unitario' => $item->preco_unitario,
                    'preco_com_iva' => $item->preco_com_iva,
                    'subtotal_com_iva' => $item->subtotal_com_iva,
                    'desconto_aplicado' => $item->desconto_aplicado,
                    'variacao' => [
                        'id_variacao' => $item->variacao->id_variacao ?? null,
                        'avaliacaos' => array_map(function ($av) {
                            return [
                                'id_avaliacao' => $av->id_avaliacao,
                                'comentario' => $av->comentario,
                                'nota' => $av->nota,
                                'data_avaliacao' => $av->data_avaliacao,
                                'imagem' => $av->imagem,
                            ];
                        }, $item->variacao->avaliacaos ?? []),
                        'produto' => [
                            'id_produto' => $item->variacao->produto->id_produto ?? null,
                            'nome' => $item->variacao->produto->nome ?? '',
                            'imagem' => $item->variacao->produto->imagem 
                                ? Yii::$app->request->hostInfo . '/' . ltrim($item->variacao->produto->imagem, '/')
                                : null,
                        ],
                    ],
                ];
            }, $model->itempedidos ?? []);
        },
    ]);
}

// Subtotal real (produtos)
public function getSubtotalProdutos()
{
    $subtotal = 0;
    foreach ($this->itempedidos as $item) {
        $subtotal += $item->subtotal_com_iva;
    }
    return round($subtotal, 2);
}

// Peso total (todos produtos)
public function getPesoTotal()
{
    $peso = 0;
    foreach ($this->itempedidos as $item) {
        $produto = $item->variacao->produto ?? null;
        if ($produto && isset($produto->peso)) {
            $peso += $produto->peso * $item->quantidade;
        }
    }
    return round($peso, 2);
}

// Taxa de envio baseada no peso total
public function getTaxaEnvio()
{
    $peso = $this->getPesoTotal();

    if ($peso <= 1) {
        return 3.00;
    } elseif ($peso <= 5) {
        return 5.00;
    } elseif ($peso <= 10) {
        return 8.00;
    } elseif ($peso <= 20) {
        return 12.00;
    } elseif ($peso <= 50) {
        return 18.00;
    } elseif ($peso <= 100) {
        return 25.00;
    } elseif ($peso <= 150) {
        return 35.00;
    } elseif ($peso <= 200) {
        return 45.00;
    } else {
        return 60.00; 
    }
}



/**
 * Gets query for [[Cliente]].
 *
 * @return \yii\db\ActiveQuery
 */
public function getCliente()
{
    return $this->hasOne(Cliente::class, ['id_cliente' => 'id_cliente']);
}

/**
 * Gets query for [[Endereco]].
 *
 * @return \yii\db\ActiveQuery
 */
public function getEndereco()
{
    return $this->hasOne(Endereco::class, ['id_endereco' => 'id_endereco']);
}

/**
 * Gets query for [[Envio]].
 *
 * @return \yii\db\ActiveQuery
 */
public function getEnvio()
{
    return $this->hasOne(Metodoenvio::class, ['id_envio' => 'id_envio']);
}

/**
 * Gets query for [[Instalacaos]].
 *
 * @return \yii\db\ActiveQuery
 */
public function getInstalacaos()
{
    return $this->hasMany(Instalacao::class, ['id_pedido' => 'id_pedido']);
}

/**
 * Gets query for [[Itempedidos]].
 *
 * @return \yii\db\ActiveQuery
 */
public function getItempedidos()
{
    return $this->hasMany(Itempedido::class, ['id_pedido' => 'id_pedido']);
}

/**
 * Gets query for [[Metodo]].
 *
 * @return \yii\db\ActiveQuery
 */
public function getMetodo()
{
    return $this->hasOne(Metodopagamento::class, ['id_metodo' => 'id_metodo']);
}
/**
 * contagem de pedidos para badg
 *
 */
public static function getTotalPendentes()
{
    return self::find()->where(['status' => 'Pendente'])->count();
}
/**
 * exibir facturas dos pedidos
 *
 */
public function getFatura()
{
    return $this->hasOne(\app\models\Fatura::class, ['id_pedido' => 'id_pedido']);
}


}