<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use app\models\Funcionario;

$perfil = Yii::$app->user->identity->perfil ?? null;
$perfisLista = Funcionario::optsPerfil();

$this->title = 'Funcionários';
$this->params['breadcrumbs'][] = $this->title;

?>
<?php
$usuario = \app\models\Funcionario::findOne(Yii::$app->user->identity->id ?? null);
$permiteCriar = $usuario && $usuario->temPermissao(\app\models\Permissao::FUNCIONARIO_CRIAR);
$permiteAtualizar = $usuario && $usuario->temPermissao(\app\models\Permissao::FUNCIONARIO_ATUALIZAR);

// Botão no topo (navbar) visível apenas para gerente ou com permissão
if ($perfil === 'gerente' || $permiteCriar) {
    $this->blocks['headerButtons'] = Html::a(
        'Criar Funcionário',
        ['create'],
        ['class' => 'btn btn-danger fw-bold', 'style' => 'border-radius: 8px; padding: 8px 16px;']
    );
}
?>


<div class="funcionario-index container">

    <h1 class="mb-4 text-center"><?= Html::encode($this->title) ?></h1>


    <!-- Botão hambúrguer (mobile) só para não-secretario -->
    <?php if ($perfil !== 'secretario'): ?>
    <button class="btn btn-outline-dark mb-3 d-md-none" type="button" id="toggle-filtros">
        <i class="bi bi-list"></i> Filtros
    </button>
    <?php endif; ?>

    <!-- Filtros só para perfis que não são secretário -->
    <?php if ($perfil !== 'secretario'): ?>
    <div id="filtros-container" class="card card-body mb-3 d-none d-md-block">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($searchModel, 'filtroStatus')->dropDownList([
                    '' => 'Todos',
                    '1' => 'Ativos',
                    '0' => 'Inativos',
                ])->label('Status') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($searchModel, 'filtroPerfil')->dropDownList(
                    ['' => 'Todos'] + $perfisLista
                )->label('Perfil') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($searchModel, 'nome')->textInput(['placeholder' => 'Nome']) ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($searchModel, 'email')->textInput(['placeholder' => 'Email']) ?>
            </div>
        </div>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtro', ['class' => 'btn-criar']) ?>
            <?= Html::a('Limpar Filtros', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
    <?php endif; ?>

    <!-- Grid de Funcionários -->
    <?php Pjax::begin(['id' => 'pjax-funcionario-grid']); ?>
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
                    'attribute' => 'id_funcionario',
                    'label' => 'ID',
                    'contentOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'attribute' => 'nome',
                    'contentOptions' => ['style' => 'white-space: nowrap;'],
                ],
                [
                    'attribute' => 'email',
                    'format' => 'email',
                    'contentOptions' => ['style' => 'white-space: nowrap;'],
                ],
                [
                    'attribute' => 'perfil',
                    'value' => function ($model) {
                        return ucfirst($model->perfil);
                    },
                ],
                [
                    'attribute' => 'ativo',
                    'format' => 'boolean',
                    'contentOptions' => ['style' => 'text-align: center; font-weight: bold;'],
                ],
              [
    'class' => ActionColumn::class,
    'template' => '{view}',
   'visibleButtons' => [
    'update' => function ($model) use ($perfil, $permiteAtualizar, $usuario) {
        // Gerente vê tudo
        if ($perfil === 'gerente') {
            return true;
        }

        // Secretário só vê se tiver permissão e não for ele mesmo
        if ($perfil === 'secretario' && $permiteAtualizar) {
            return $usuario->id_funcionario !== $model->id_funcionario;
        }

        return false;
    },
],

    'buttons' => [
        'view' => function ($url, $model) {
            return Html::a('<i class="fas fa-eye"></i> Ver', $url, [
                'class' => 'btn btn-sm btn-ver me-1',
                'title' => 'Ver Funcionário',
            ]);
        },
        'update' => function ($url, $model) {
            return Html::a('<i class="fas fa-edit"></i> Atualizar', ['funcionario/update', 'id' => $model->id_funcionario], [
                'class' => 'btn btn-sm btn-primary',
                'title' => 'Atualizar Funcionário',
            ]);
        },
    ],
    'urlCreator' => fn($action, $model) => Url::to(['funcionario/' . $action, 'id' => $model->id_funcionario]),
],

            ],
        ]); ?>
    </div>
    <?php Pjax::end(); ?>
</div>

<!-- Estilo -->
<style>
/* Botão de criação */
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

/* Botão "ver" */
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

/* Tabela */
.table thead {
    background-color: #f8f9fa;
    font-weight: bold;
}
.table th, .table td {
    vertical-align: middle !important;
    font-size: 0.95rem;
}

/* Filtros - borda preta no card */
#filtros-container.card {
    border: 2px solid #000;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}

/* Campos com hover e foco vermelho */
#filtros-container input,
#filtros-container select {
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 6px 10px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
#filtros-container input:hover,
#filtros-container select:hover {
    border-color: #dc3545;
}
#filtros-container input:focus,
#filtros-container select:focus {
    border-color: #dc3545;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}


.table thead th a {
    color:  #ffffff !important;        /* cor preta */
    text-decoration: none !important; /* remove sublinhado */
    font-weight: bold;
}

.table thead th a:hover {
    color: #ffffff !important;        /* mantém preto no hover */
    text-decoration: none !important;
     font-weight: bold;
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

<!-- Script para toggle dos filtros no mobile -->
<?php
$script = <<<JS
document.getElementById('toggle-filtros')?.addEventListener('click', function () {
    const filtros = document.getElementById('filtros-container');
    filtros.classList.toggle('d-none');
});
JS;
$this->registerJs($script);
?>
