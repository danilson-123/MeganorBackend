<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use app\models\Cliente;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;


$this->title = 'Clientes';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="cliente-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p>
        <?= Html::a('Criar Cliente', Url::to(['cliente/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?php $form = ActiveForm::begin([
    'method' => 'get',
    'action' => ['index'],
]); ?>

<div class="row">
    <div class="col-md-4">
        <?= $form->field($searchModel, 'filtroAvancado')->dropDownList([
            '' => 'Todos os Clientes',
            'ativos' => 'Clientes Ativos',
            'inativos' => 'Clientes Inativos',
            'mais_compras' => 'Clientes com Mais Compras',
            'enviaram_mensagem' => 'Clientes que Enviaram Mensagem',
        ]) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($searchModel, 'data_registo_inicio')->input('date')->label('Registo De:') ?>
    </div>
    <div class="col-md-3">
        <?= $form->field($searchModel, 'data_registo_fim')->input('date')->label('Registo Até:') ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($searchModel, 'ultimo_acesso_inicio')->input('date')->label('Último Acesso De:') ?>
    </div>
    <div class="col-md-3">
        <?= $form->field($searchModel, 'ultimo_acesso_fim')->input('date')->label('Último Acesso Até:') ?>
    </div>

    <div class="col-md-2" style="padding-top: 24px;">
        <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<?php ActiveForm::end(); ?>
<?php Pjax::begin(['id' => 'pjax-cliente-grid']); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_cliente',
            'nome',
            'email:email',
            'telefone',
            'data_registo',
            'ativo:boolean',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => $perfil === 'gerente',
                    'delete' => $perfil === 'gerente',
                ],
               'urlCreator' => function ($action, Cliente $model) {
    $rotas = [
        'view' => 'cliente/view',
        'update' => 'cliente/atualizar',
        'delete' => 'cliente/remover',
    ];
    return Url::to([$rotas[$action], 'id' => $model->id_cliente]);
},

            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
