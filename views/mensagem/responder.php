<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Mensagem $model */

$this->title = 'Responder Mensagem';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="mensagem-resposta">

    <?php $form = ActiveForm::begin(); ?>

    <p><strong>Assunto:</strong> <?= Html::encode($model->assunto) ?></p>
    <p><strong>Conteúdo original:</strong> <?= Html::encode($model->conteudo) ?></p>

    <?= $form->field($model, 'resposta')->textarea(['rows' => 6])->label('Sua Resposta') ?>

    <div class="form-group">
        <?= Html::submitButton('Enviar Resposta', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
