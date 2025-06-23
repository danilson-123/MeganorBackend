<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Notificações';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="notificacao-index container">

    <h1 class="mb-4 text-center text-uppercase" style="color: #000; font-weight: bold;">
        <?= Html::encode($this->title) ?>
    </h1>


    <!-- Filtros -->
    <div class="card card-body mb-4 border border-dark shadow-sm" id="filtros-container">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($searchModel, 'filtro_geral')->dropDownList([
                    '' => 'Todos',
                    'lidas' => 'Somente Lidas',
                    'nao_lidas' => 'Somente Não Lidas',
                    'hoje' => 'Data de Hoje',
                    'ultimos_7' => 'Últimos 7 dias',
                    'ultimos_30' => 'Últimos 30 dias',
                    'promocao' => 'Tipo: Promoção',
                    'encomenda' => 'Tipo: Encomenda',
                    'sistema' => 'Tipo: Sistema',
                    'mensagem' => 'Tipo: Mensagem',
                ], ['prompt' => 'Escolha'])->label('Filtro Geral') ?>
            </div>
        </div>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtro', ['class' => 'btn-criar']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php Pjax::begin(['id' => 'pjax-grid-notificacao', 'enablePushState' => false]); ?>
    <div class="table-responsive shadow-sm border border-dark rounded">
        <?= GridView::widget([
             'dataProvider' => $dataProvider,
    'filterModel' => null,
    'layout' => "{items}",
    'options' => ['class' => 'table-responsive shadow-sm border border-dark rounded'],
    'tableOptions' => [
        'class' => 'table table-striped table-bordered table-hover align-middle',
    ],
  'headerRowOptions' => ['class' => 'table-dark text-white text-center'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'titulo',
                    'headerOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'attribute' => 'tipo',
                    'headerOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'attribute' => 'data_envio',
                    'format' => ['datetime', 'php:Y-m-d H:i:s'],
                    'headerOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'attribute' => 'mensagem',
                    'format' => 'ntext',
                   'value' => function ($model) {
    if ($model->tipo === 'mensagem' && $model->id_referencia) {
        $mensagem = \app\models\Mensagem::findOne($model->id_referencia);
        return $mensagem ? $mensagem->resposta : '(mensagem não encontrada)';
    }
    return $model->mensagemFormatada;
},

                    'headerOptions' => ['style' => 'font-weight: bold;'],
                ],
              [
    'class' => ActionColumn::class,
   'template' => in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']) ? '{view} {ocultar}' : '{view}',
    'visibleButtons' => [
        'view' => function ($model) {
            $user = Yii::$app->user->identity;
            return $user->perfil === 'gerente' ||
                   $user->perfil === 'secretario' ||
                  (in_array($user->perfil, ['cliente', 'cliente_profissional']) && $model->id_cliente === $user->id);
        },
        'ocultar' => function ($model) {
            return Yii::$app->user->identity->perfil === 'cliente';
        },
    ],
    'buttons' => [
        'view' => function ($url, $model) {
            return Html::a('Ver', $url, ['class' => 'btn btn-sm btn-ver']);
        },
        'ocultar' => function ($url, $model) {
            return Html::a('Ocultar', ['delete', 'id' => $model->id_notificacao], [
                'class' => 'btn btn-sm btn-warning',
                'data' => [
                    'confirm' => 'Deseja realmente ocultar esta notificação?',
                    'method' => 'post',
                ],
               ]);
              },
              ],
                 'urlCreator' => fn($action, $model) => Url::to(['notificacao/' . $action, 'id' => $model->id_notificacao]),
             ],

            ],
        ]); ?>
    </div>
     </div>
    <div class="d-flex justify-content-center mt-4">
    <?= \yii\widgets\LinkPager::widget([
        'pagination' => $dataProvider->pagination,
        'options' => ['class' => 'pagination'],
        'linkOptions' => ['class' => 'page-link'],
        'disabledPageCssClass' => 'disabled',
        'activePageCssClass' => 'active',
        'prevPageLabel' => '«',
        'nextPageLabel' => '»',
    ]) ?>
</div>
    <?php Pjax::end(); ?>
</div>

<!-- Estilo -->
<style>
      .pagination {
    justify-content: center;
    gap: 0.5rem;
}
.page-link {
    color: #dc3545;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 6px 12px;
    font-weight: bold;
}
.page-item.active .page-link {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-criar {
    background-color: #dc3545;
    color: white;
    font-weight: bold;
    border: 2px solid black;
    padding: 10px 20px;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}
.btn-criar:hover {
    background-color: #c82333;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.btn-ver {
    background-color: #dc3545;
    color: white;
    font-weight: bold;
    border: 2px solid black;
    padding: 4px 10px;
    border-radius: 6px;
    transition: background-color 0.3s ease;
    text-decoration: none;
}
.btn-ver:hover {
    background-color: #c82333;
    color: white;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

.table thead {
    background-color: #f8f9fa;
    font-weight: bold;
}
.table th, .table td {
    vertical-align: middle !important;
}
.table thead th a {
    color: #ffffff !important;
    text-decoration: none !important;
}
.table thead th a:hover {
    color: #000 !important;
    text-decoration: none !important;
}
/* Aplica fundo escuro ao cabeçalho */
.grid-dark-header thead {
    background-color: #212529 !important;
}

/* Garante que todos os textos nos <th> sejam brancos */
.grid-dark-header thead th {
    color: #ffffff !important;
    font-weight: bold;
    text-align: center;
    vertical-align: middle;
}

/* Garante que os links <a> dentro dos <th> também fiquem brancos */
.grid-dark-header thead th a {
    color: #ffffff !important;
    text-decoration: none;
}

/* Evita mudança de cor ao passar o mouse */
.grid-dark-header thead th a:hover {
    color: #f8f9fa !important;
    text-decoration: none;
}

</style>
