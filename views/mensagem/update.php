<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Mensagem $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

// Apenas secretário ou gerente podem atualizar
if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas funcionários podem editar mensagens.</div>";
    return;
}

$this->title = 'Atualizar Mensagem: ' . $model->id_mensagem;
$this->params['breadcrumbs'][] = ['label' => 'Mensagens', 'url' => Url::to(['mensagem/index'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_mensagem, 'url' => Url::to(['mensagem/view', 'id' => $model->id_mensagem])];
$this->params['breadcrumbs'][] = 'Atualizar';
?>
<?php Pjax::begin(['id' => 'pjax-update-mensagem', 'enablePushState' => false]); ?>
<div class="mensagem-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
<?php Pjax::end(); ?>