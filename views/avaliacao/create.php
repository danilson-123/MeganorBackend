<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;


/** @var yii\web\View $this */
/** @var app\models\Avaliacao $model */

// Obter o perfil do usuário autenticado
$perfil = Yii::$app->user->identity->perfil ?? null;

// Somente CLIENTES podem acessar a view de criação
if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Somente clientes podem criar avaliações.</div>";
    return;
}

$this->title = 'Criar Avaliação';
$this->params['breadcrumbs'][] = ['label' => 'Avaliações', 'url' => Url::to(['avaliacao/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-avaliacao', 'enablePushState' => false]); 
?>
<div class="avaliacao-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
<?php Pjax::end(); ?>