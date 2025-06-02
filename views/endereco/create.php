<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Endereco $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas clientes podem criar endereços.</div>";
    return;
}

$this->title = 'Criar Endereço';
$this->params['breadcrumbs'][] = ['label' => 'Endereços', 'url' => Url::to(['endereco/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php Pjax::begin(['id' => 'pjax-create-endereco', 'enablePushState' => false]); ?>
<div class="endereco-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>

