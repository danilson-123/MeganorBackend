<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\models\Endereco;
use yii\widgets\ActiveForm;
use app\models\Cliente; 
use yii\widgets\Pjax;

$clientesLista = Cliente::find()
    ->select(['nome', 'id_cliente'])
    ->orderBy('nome')
    ->indexBy('id_cliente')
    ->column();


$this->title = 'Endereços';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="endereco-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['cliente', 'cliente_profissional'])) : ?>
        <p><?= Html::a('Criar Endereço', Url::to(['endereco/criar']), ['class' => 'btn btn-success']) ?><p>
    <?php endif; ?>

    <?php $form = ActiveForm::begin([
    'method' => 'get',
    'action' => ['index'],
]); ?>

<div class="row">
    <div class="col-md-3">
        <?= $form->field($searchModel, 'filtroAvancado')->dropDownList([
            '' => 'Todos os Países',
            'portugal' => 'Endereços de Portugal',
            'espanha' => 'Endereços de Espanha',
            'franca' => 'Endereços de França',
            'outros' => 'Outros Países',
        ]) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($searchModel, 'cliente_nome')->textInput(['placeholder' => 'Pesquisar Cliente']) ?>
    </div>

    <div class="col-md-2" style="padding-top: 24px;">
        <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<?php ActiveForm::end(); ?>
<?php Pjax::begin(['id' => 'pjax-endereco-grid']); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'rua',
            'cidade',
            'codigo_postal',
            'pais',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn($model) => in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']) && $model->id_cliente === Yii::$app->user->identity->id,
                    'delete' => fn($model) => in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']) && $model->id_cliente === Yii::$app->user->identity->id,
                ],
              'urlCreator' => function ($action, $model) {
               $rotas = [
                'view' => 'endereco/view',
                'update' => 'endereco/atualizar',
               'delete' => 'endereco/remover',
                ];
                return Url::to([$rotas[$action], 'id' => $model->id_endereco]);
                },
            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
