<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = ['label' => 'Categorias', 'url' => Url::to(['categoria/index'])];
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>
<?php Pjax::begin(['id' => 'pjax-create-categoria', 'enablePushState' => false]); ?>
<div class="categoria-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>
<?php
$js = <<<JS
$(document).on('pjax:complete', function (event, xhr) {
    const redirectUrl = xhr.getResponseHeader('X-PJAX-Redirect');
    if (redirectUrl) {
        window.location.href = redirectUrl;
    }
});
JS;

$this->registerJs($js);
?>

