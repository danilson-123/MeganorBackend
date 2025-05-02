<?php
use yii\helpers\Html;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Categoria $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}

$this->title = 'Atualizar Categoria: ' . $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Categorias', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nome, 'url' => ['view', 'id' => $model->id_categoria]];
$this->params['breadcrumbs'][] = 'Atualizar';
?>

<?php Pjax::begin(['id' => 'pjax-update-categoria', 'enablePushState' => false]); ?>
<div class="categoria-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>