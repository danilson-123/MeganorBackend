<?php

use app\models\Produto;
use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Categoria;
use yii\widgets\Pjax;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Produtos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="produto-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
        <p><?= Html::a('Criar Produto', Url::to(['produto/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <div class="card card-body mb-3">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <?php if ($perfil === 'cliente'): ?>
            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'preco_min')->input('number', ['step' => '0.01'])->label('Preço mínimo') ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'preco_max')->input('number', ['step' => '0.01'])->label('Preço máximo') ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'em_stock')->dropDownList([
                        '' => 'Todos',
                        1 => 'Apenas em stock',
                        0 => 'Apenas esgotados',
                    ])->label('Disponibilidade') ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'id_categoria')->dropDownList(
                        ArrayHelper::map(Categoria::find()->all(), 'id_categoria', 'nome'),
                        ['prompt' => 'Todas']
                    )->label('Categoria') ?>
                </div>
            </div>

            <div class="row">
            <div class="col-md-3">
    <?= $form->field($searchModel, 'marca')->textInput()->label('Marca') ?>
</div>
<div class="col-md-3">
    <?= $form->field($searchModel, 'tag')->textInput()->label('Tag (Descrição)') ?>
</div>

            </div>

        <?php else: ?>
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($searchModel, 'filtro_geral')->dropDownList([
                        '' => 'Todos os produtos',
                        'ultimos_7' => 'Criados nos últimos 7 dias',
                        'ultimos_30' => 'Criados nos últimos 30 dias',
                        'sem_stock' => 'Sem stock',
                        'promocoes' => 'Categoria: Promoções',
                        'mais_caros' => 'Mais caros primeiro',
                        'mais_baratos' => 'Mais baratos primeiro',
                    ], ['prompt' => 'Escolha'])->label('Filtro Geral') ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtros', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
    <?php Pjax::begin(['id' => 'pjax-produto-grid', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'nome',
            'descricao:ntext',
            'preco',
            'stock',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn($model) => in_array($perfil, ['secretario', 'gerente']),
                    'delete' => fn($model) => in_array($perfil, ['secretario', 'gerente']),
                ],
                'urlCreator' => function ($action, $model) {
        return match ($action) {
            'view' => Url::to(['produto/' . $model->id_produto]),
            'update' => Url::to(['produto/atualizar', 'id' => $model->id_produto]),
            'delete' => Url::to(['produto/remover', 'id' => $model->id_produto]),
        };
    },
            ],
        ],
    ]); ?>
</div>
<?php Pjax::end(); ?>