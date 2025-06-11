<?php 
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Itens do Pedido';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="itempedido-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!in_array($perfil, ['cliente', 'cliente_profissional'])): ?>
        <?= Html::a('Criar Item', Url::to(['itempedido/criar']), [
            'class' => 'btn btn-success',
            'data-pjax' => '0'
        ]) ?>
    <?php endif; ?>

    <div class="filtros-adicionais">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <?= $form->field($searchModel, 'filtroGeral')->dropDownList([
            '' => 'Todos',
            'disponivel' => 'Itens Disponíveis',
            'indisponivel' => 'Itens Indisponíveis',
            //'estoque_baixo' => 'Itens com estoque baixo (stock <= 5)',  // removido pela adaptação
            //'estoque_normal' => 'Itens com estoque normal (stock > 5)',  // removido pela adaptação
            //'poucos_itens' => 'Itens com poucos itens (quantidade <= 5)', // removido pela adaptação
            //'muitos_itens' => 'Itens com muitos itens (quantidade > 5)', // removido pela adaptação
            //'preco_baixo' => 'Itens com preço baixo (≤ 10€)',            // mantido se desejar, opcional
            //'preco_alto' => 'Itens com preço alto (> 10€)',              // mantido se desejar, opcional
        ], ['prompt' => 'Selecione o filtro geral']) ?>

        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <?= $form->field($searchModel, 'cliente_nome')->textInput(['placeholder' => 'Nome do Cliente']) ?>
        <?php endif; ?>

        <div class="form-group">
            <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php Pjax::begin(['id' => 'pjax-itempedido-grid', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_item',
            'id_pedido',
            'id_variacao',
            'quantidade',
            'preco_unitario',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => fn($model) => true,
                    'update' => fn($model) => in_array($perfil, ['secretario', 'gerente']),
                    'delete' => fn($model) => in_array($perfil, ['secretario', 'gerente']),
                ],
                'urlCreator' => function ($action, $model) {
                    $rotas = [
                        'view' => 'itempedido/view',
                        'update' => 'itempedido/atualizar',
                        'delete' => 'itempedido/remover',
                    ];
                    return Url::to([$rotas[$action], 'id' => $model->id_item]);
                },

            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
