<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\models\Variacaoproduto;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Categoria;
use yii\widgets\Pjax;

$this->title = 'Variações de Produto';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="variacaoproduto-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p>
        <?= Html::a('Criar Variação', Url::to(['variacaoproduto/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?php if ($perfil !== 'cliente'): ?>
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($searchModel, 'nome_produto')->textInput()->label('Produto') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($searchModel, 'marca_produto')->textInput()->label('Marca') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($searchModel, 'categoria_nome')->dropDownList(
                    ArrayHelper::map(\app\models\Categoria::find()->all(), 'nome', 'nome'),
                    ['prompt' => 'Todas']
                )->label('Categoria') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($searchModel, 'estoque_baixo')->dropDownList([
                    '' => 'Todos',
                    1 => 'Stock Baixo (≤ 3)',
                    0 => 'Stock Alto (> 3)',
                ])->label('Stock') ?>
            </div>
        </div>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtros', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    <?php endif; ?>
    <?php Pjax::begin(['id' => 'pjax-variacao-grid', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_variacao',
            'id_produto',
            'cor',
            'tamanho',
            'motor',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn() => $perfil === 'gerente',
                    'delete' => fn() => $perfil === 'gerente',
                ],
                'urlCreator' => function ($action, $model) {
                    return match ($action) {
                        'view' => Url::to(['variacaoproduto/' . $model->id_variacao]),
                        'update' => Url::to(['variacaoproduto/atualizar', 'id' => $model->id_variacao]),
                        'delete' => Url::to(['variacaoproduto/remover', 'id' => $model->id_variacao]),
                    };
                },
            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
