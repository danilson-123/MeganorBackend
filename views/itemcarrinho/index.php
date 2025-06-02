<?php 

use app\models\Itemcarrinho;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Itens do Carrinho';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="itemcarrinho-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['cliente', 'cliente_profissional'])): ?>
        <p><?= Html::a('Adicionar Item', Url::to(['itemcarrinho/criar']), ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <div class="itemcarrinho-filtro">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($searchModel, 'filtroGeral')->dropDownList([
                    '' => 'Todos',
                    'disponivel_sim' => 'Itens Disponíveis (Sim)',
                    'disponivel_nao' => 'Itens Não Disponíveis (Não)',
                    'poucos_itens' => 'Poucos Itens no Carrinho',
                    'muitos_itens' => 'Muitos Itens no Carrinho',
                ], ['prompt' => 'Selecione']) ?>
            </div>
            <div class="col-md-2" style="padding-top: 25px;">
                <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
            </div>
            <div class="col-md-2" style="padding-top: 25px;">
                <?= Html::a('Limpar Filtros', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
        </div>

        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <div class="col-md-4">
                <?= $form->field($searchModel, 'cliente_nome')->textInput(['placeholder' => 'Filtrar por Cliente']) ?>
            </div>
        <?php endif; ?>

        <?php ActiveForm::end(); ?>
    </div>

    <br>
    <?php Pjax::begin(['id' => 'pjax-itemcarrinho-grid']); ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'id_item',
                'id_carrinho',
                'id_variacao',
                'quantidade',
                [
                    'class' => ActionColumn::class,
                    'template' => '{view} {update} {delete}',
                    'visibleButtons' => [
    'view' => fn($model) => in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']),
    'update' => fn($model) => in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']),
    'delete' => fn($model) => in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']),
],
                    'urlCreator' => function ($action, $model) {
                        $rotas = [
                            'view' => 'itemcarrinho/view',
                            'update' => 'itemcarrinho/atualizar',
                            'delete' => 'itemcarrinho/remover',
                        ];
                        return Url::to([$rotas[$action], 'id' => $model->id_item]);
                    },
                ],
            ],
        ]); ?>
    <?php Pjax::end(); ?>
</div>
