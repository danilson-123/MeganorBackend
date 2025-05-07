<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;



/** @var yii\web\View $this */
/** @var app\models\Avaliacao $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
$usuarioId = Yii::$app->user->identity->id ?? null;

$this->title = 'Atualizar Avaliação: ' . $model->id_avaliacao;
$this->params['breadcrumbs'][] = ['label' => 'Avaliações', 'url' => Url::to(['avaliacao/index'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_avaliacao, 'url' => ['view', 'id' => $model->id_avaliacao]];
$this->params['breadcrumbs'][] = 'Atualizar';
?>

<?php Pjax::begin(['id' => 'pjax-update-avaliacao', 'enablePushState' => false]); ?>

<div class="avaliacao-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
<?php Pjax::end(); ?>