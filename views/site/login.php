<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Entrar no Sistema';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-login d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="login-box p-4 shadow rounded bg-white" style="max-width: 400px; width: 100%;">
        <h2 class="text-center mb-4 text-danger"><?= Html::encode($this->title) ?></h2>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
        ]); ?>

        <?= $form->field($model, 'email')->textInput([
            'autofocus' => true,
            'placeholder' => 'Email',
            'type' => 'email'
        ]) ?>

        <?= $form->field($model, 'password')->passwordInput([
            'placeholder' => 'Palavra-passe'
        ]) ?>

        <?= $form->field($model, 'rememberMe')->checkbox([
            'label' => 'Manter sessão iniciada'
        ]) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Entrar', ['class' => 'btn btn-danger w-100']) ?>
        </div>

        <div class="mt-3 text-center">
            <?= Html::a('Esqueceu a palavra-passe?', ['site/pedir-redefinicao']) ?>
        </div>

        
        <?php ActiveForm::end(); ?>
    </div>
</div>
