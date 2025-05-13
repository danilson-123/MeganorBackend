<?php

use app\models\Avaliacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\search\AvaliacaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Avaliações';
$this->params['breadcrumbs'][] = $this->title;

// Captura perfil autenticado
$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="avaliacao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'cliente'): ?>
        <p>
            <?= Html::a('Criar Avaliação', Url::to(['avaliacao/create']), ['class' => 'btn btn-success'])
?>
        </p>
    <?php endif; ?>

    <?php Pjax::begin(['id' => 'pjax-avaliacao-grid']); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

           // 'id_avaliacao',
           // 'id_cliente',
            //'id_variacao',
            'nota',

            [
                'attribute' => 'cliente_nome',
                'label' => 'Cliente',
                'value' => function ($model) {
                    return $model->cliente->nome ?? '(anônimo)';
                },
            ],
            
            [
                'attribute' => 'produto_nome',
                'label' => 'Produto',
                'value' => function($model) {
                    return $model->variacao && $model->variacao->produto
                        ? $model->variacao->produto->nome
                        : '(desconhecido)';
                },
                'filter' => Html::input('text', 'AvaliacaoSearch[produto_nome]', $searchModel->produto_nome, ['class' => 'form-control']),
            ],
            

            [
                'attribute' => 'data_avaliacao_range',
                'label' => 'Data Avaliacao',
                'value' => 'data_avaliacao', // ou usa uma função se precisa de formatar
                'filter' => Html::input('text', 'AvaliacaoSearch[data_avaliacao_range]', $searchModel->data_avaliacao_range, ['class' => 'form-control', 'placeholder' => 'YYYY-MM-DD até YYYY-MM-DD']),
            ],
            
            'comentario',
            

            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => function ($model) {
                        $user = Yii::$app->user->identity;
                        return $user->perfil === 'gerente' ||
                               $user->perfil === 'secretario' ||
                               ($user->perfil === 'cliente' && $model->id_cliente === $user->id);
                    },
                    'update' => function ($model) {
                        $perfil = Yii::$app->user->identity->perfil;
                        return in_array($perfil, ['secretario', 'gerente']);
                    },
                    'delete' => function ($model) {
                        $perfil = Yii::$app->user->identity->perfil;
                        return in_array($perfil, ['secretario', 'gerente']);
                    },
                ],
                'urlCreator' => function ($action, $model) {
                 return Url::to(["avaliacao/{$action}", 'id' => $model->id_avaliacao]);
                },
            ],
        ],
    ]); ?>
</div>
<?php Pjax::end(); ?>