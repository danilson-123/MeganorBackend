<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Mensagem $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

// Apenas CLIENTE pode aceder ao formulário de criação
if (in_array($perfil, ['cliente', 'cliente_profissional'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas clientes podem enviar mensagens.</div>";
    return;
}

$this->title = 'Nova Mensagem';
$this->params['breadcrumbs'][] = ['label' => 'Mensagens', 'url' => Url::to(['mensagem/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-mensagem', 'enablePushState' => false]); ?>
<div class="mensagem-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
<?php Pjax::end(); ?>