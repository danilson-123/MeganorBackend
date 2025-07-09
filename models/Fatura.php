<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "fatura".
 *
 * @property int $id_fatura
 * @property int $id_pedido
 * @property string $data_emissao
 * @property float $total
 * @property float|null $desconto_aplicado
 * @property string|null $status
 * @property string|null $pdf_gerado
 * @property string|null $criado_em
 * @property string|null $atualizado_em
 *
 * @property Pedido $pedido
 */
class Fatura extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_EMITIDA = 'emitida';
    const STATUS_PAGA = 'paga';
    const STATUS_CANCELADA = 'cancelada';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fatura';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pdf_gerado'], 'default', 'value' => null],
            [['desconto_aplicado'], 'default', 'value' => 0.00],
            [['status'], 'default', 'value' => 'emitida'],
            [['id_pedido', 'data_emissao', 'total'], 'required'],
            [['id_pedido'], 'integer'],
            [['data_emissao', 'criado_em', 'atualizado_em'], 'safe'],
            [['total', 'desconto_aplicado'], 'number'],
            [['status'], 'string'],
            [['pdf_gerado'], 'string', 'max' => 255],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['id_pedido'], 'unique'],
            [['id_pedido'], 'exist', 'skipOnError' => true, 'targetClass' => Pedido::class, 'targetAttribute' => ['id_pedido' => 'id_pedido']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_fatura' => 'Id Fatura',
            'id_pedido' => 'Id Pedido',
            'data_emissao' => 'Data Emissao',
            'total' => 'Total',
            'desconto_aplicado' => 'Desconto Aplicado',
            'status' => 'Status',
            'pdf_gerado' => 'Pdf Gerado',
            'criado_em' => 'Criado Em',
            'atualizado_em' => 'Atualizado Em',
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
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_EMITIDA => 'emitida',
            self::STATUS_PAGA => 'paga',
            self::STATUS_CANCELADA => 'cancelada',
        ];
    }

    
public function getPdfUrl()
{
    if ($this->pdf_gerado) {
        return Yii::$app->request->hostInfo . '/' . ltrim($this->pdf_gerado, '/');
    }

    // Fallback: se não estiver salvo fisicamente, gera na hora
    return Yii::$app->request->hostInfo . '/fatura/view-pdf?id=' . $this->id_fatura;
}


    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusEmitida()
    {
        return $this->status === self::STATUS_EMITIDA;
    }

    public function setStatusToEmitida()
    {
        $this->status = self::STATUS_EMITIDA;
    }

    /**
     * @return bool
     */
    public function isStatusPaga()
    {
        return $this->status === self::STATUS_PAGA;
    }

    public function setStatusToPaga()
    {
        $this->status = self::STATUS_PAGA;
    }

    /**
     * @return bool
     */
    public function isStatusCancelada()
    {
        return $this->status === self::STATUS_CANCELADA;
    }

    public function setStatusToCancelada()
    {
        $this->status = self::STATUS_CANCELADA;
    }
}
