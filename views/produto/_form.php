<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Categoria;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Acesso negado. Apenas funcionários podem editar produtos.</div>";
    return;
}
?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 600px; border-radius: 12px; border: 2px solid black;">

        <h2 class="text-center mb-4" style="color: #dc3545;">
            <?= $model->isNewRecord ? 'Criar Produto' : 'Atualizar Produto' ?>
        </h2>

        <?php $form = ActiveForm::begin([
            'options' => ['data-pjax' => true, 'enctype' => 'multipart/form-data'],
        ]); ?>

        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <?= $form->errorSummary($model) ?>
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'nome')->textInput(['maxlength' => true, 'placeholder' => 'Nome']) ?>
        <?= $form->field($model, 'marca')->textInput(['maxlength' => true, 'placeholder' => 'Marca']) ?>
        <?= $form->field($model, 'descricao')->textarea(['rows' => 4, 'placeholder' => 'Descrição']) ?>
        <?= $form->field($model, 'preco')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'Preço']) ?>
        <?= $form->field($model, 'peso')->input('number', ['step' => '0.01']) ?>
        <?= $form->field($model, 'disponivel')->dropDownList(
            [1 => 'Sim', 0 => 'Não'],
            ['prompt' => 'Selecione a disponibilidade']
        ) ?>

        <?php
        $categorias = Categoria::find()->all();
        ?>

        <?= $form->field($model, 'id_categoria')->dropDownList(
            ArrayHelper::map($categorias, 'id_categoria', 'nome'),
            [
                'prompt' => 'Selecione a categoria',
                'id' => 'produto-id_categoria',
                'options' => ArrayHelper::map($categorias, 'id_categoria', function ($categoria) {
                    return ['data-preco-opcional' => $categoria->preco_opcional ? '1' : '0'];
                }),
            ]
        ) ?>

        <?php if (!$model->isNewRecord && $model->imagem): ?>
            <div class="mb-3 text-center">
                <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" style="max-width: 200px; border: 1px solid #ccc; padding: 5px;" loading="lazy">
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'uploadFicheiro')->fileInput() ?>

        <div class="form-group text-center mt-4">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Criar Produto' : 'Atualizar Produto',
                ['class' => 'btn btn-danger btn-lg px-5 fw-bold']
            ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php
$js = <<<JS
function toggleCampoPreco() {
  const select = document.getElementById('produto-id_categoria');
  const campoPreco = document.querySelector('.field-produto-preco');
  const selected = select.options[select.selectedIndex];

  if (selected && selected.dataset.precoOpcional === '1') {
    campoPreco.style.display = 'none';
  } else {
    campoPreco.style.display = 'block';
  }
}

document.addEventListener('DOMContentLoaded', toggleCampoPreco);
document.getElementById('produto-id_categoria')?.addEventListener('change', toggleCampoPreco);
JS;

$this->registerJs($js);
?>

<style>
input.form-control,
textarea.form-control,
select.form-control {
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #ced4da;
    font-size: 16px;
}

input.form-control:focus,
textarea.form-control:focus,
select.form-control:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}
</style>
