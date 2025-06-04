<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Cliente $model */

$this->title = 'Atribuir Desconto';
$this->params['breadcrumbs'][] = ['label' => 'Clientes Profissionais', 'url' => ['profissionais']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="cliente-desconto container py-4">
    <h1 class="text-center text-danger mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">
                <?= Html::encode($model->nome) ?><br>
                <small class="text-muted"><?= Html::encode($model->email) ?></small>
            </h5>

            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'desconto_percentual')
                ->textInput([
                    'type' => 'number',
                    'min' => 0,
                    'max' => 100,
                    'step' => 0.1,
                    'placeholder' => 'Ex: 10 para 10%',
                ])
                ->label('Desconto (%)') ?>

            <div class="form-group text-center mt-4">
                <?= Html::submitButton('Salvar Desconto', ['class' => 'btn btn-primary px-4']) ?>
                <?= Html::a('Cancelar', ['cliente/profissionais'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
