<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\widgets\Pjax;
use app\models\Metodopagamento;

$this->title = 'Métodos de Pagamento';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;

// Botão no topo (headerButtons)
if (in_array($perfil, ['gerente', 'secretario'])) {
    $this->blocks['headerButtons'] = Html::a(
        'Criar Método de Pagamento',
        ['metodopagamento/criar'],
        ['class' => 'btn-criar']
    );
}
?>

<div class="metodopagamento-index container">

    <h1 class="mb-4 text-center text-uppercase" style="color: #000; font-weight: bold;">
        <?= Html::encode($this->title) ?>
    </h1>

    <?php Pjax::begin(['id' => 'pjax-metodopagamento-grid']); ?>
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
                    'attribute' => 'nome',
                    'headerOptions' => ['style' => ' font-weight: bold;'],
                ],
                [
                    'attribute' => 'ativo',
                    'format' => 'boolean',
                    'headerOptions' => ['style' => ' font-weight: bold; text-align: center;'],
                    'contentOptions' => ['style' => 'text-align: center; font-weight: bold;'],
                ],
                [
                    'class' => ActionColumn::class,
                    'template' => '{view} {update} {delete}',
                    'visibleButtons' => [
                        'update' => fn() => in_array($perfil, ['gerente', 'secretario']),
                        'delete' => fn() => in_array($perfil, ['gerente', 'secretario']),
                    ],
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fas fa-eye"></i> Ver', $url, [
                                'class' => 'btn btn-sm btn-ver',
                                'title' => 'Ver Método',
                            ]);
                        },
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', $url, ['title' => 'Atualizar']);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash"></i>', $url, [
                                'title' => 'Remover',
                                'data' => ['confirm' => 'Deseja remover este método?', 'method' => 'post'],
                            ]);
                        },
                    ],
                    'urlCreator' => fn($action, Metodopagamento $model) => Url::to(["metodopagamento/$action", 'id' => $model->id_metodo]),
                ],
            ],
        ]); ?>
    </div>
    <?php Pjax::end(); ?>
</div>

<!-- Estilo -->
<style>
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
    font-size: 0.95rem;
}
.table thead th a {
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: bold;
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
