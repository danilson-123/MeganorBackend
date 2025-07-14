<?php

namespace app\controllers;

use Yii;
use app\models\Variacaoproduto;
use app\models\search\VariacaoprodutoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\components\Auditoria;
use yii\web\UploadedFile;

class VariacaoprodutoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente', 'cliente_profissional', 'secretario', 'gerente'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['gerente', 'secretario'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new VariacaoprodutoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

      if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
     $searchModel->clienteMode = true;}

    
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->pagination = false;
        $dataProvider->query->with(['produto.categoria']);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

public function actionCreate()
{
    $model = new Variacaoproduto();

    if ($model->load(Yii::$app->request->post())) {
        // PDF
        $pdfUpload = \yii\web\UploadedFile::getInstance($model, 'manual_instrucao');
        if ($pdfUpload) {
            $dir = Yii::getAlias('@webroot/uploads/manuals');
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $pdfName = 'manual_' . uniqid() . '.' . $pdfUpload->extension;
            if ($pdfUpload->saveAs($dir . '/' . $pdfName)) {
                $model->manual_instrucao = 'uploads/manuals/' . $pdfName;
            }
        }

        // PEGA o vídeo mas não salva ainda!
        $model->videoFile = \yii\web\UploadedFile::getInstance($model, 'videoFile');

        // VALIDA tudo
        if ($model->validate()) {
            // Salva o vídeo se for upload manual
            if ($model->video_tipo === 'upload') {
                if (!$model->saveUploadedVideo()) {
                    Yii::$app->session->setFlash('error', 'Falha ao salvar o vídeo.');
                    return $this->render('create', ['model' => $model]);
                }
            }

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Variação criada com sucesso!');
                return $this->redirect(['view', 'id' => $model->id_variacao]);
            }
        } else {
            Yii::$app->session->setFlash('error', 'Erros de validação: verifique abaixo.');
        }
    }

    return $this->render('create', ['model' => $model]);
}

  public function actionUpdate($id)
{
    if (Yii::$app->user->identity->perfil !== 'gerente') {
        throw new ForbiddenHttpException('Apenas gerentes podem atualizar variações.');
    }

    $model = $this->findModel($id);
    $outrasVariacoes = Variacaoproduto::find()
        ->where(['id_produto' => $model->id_produto])
        ->orderBy(['cor' => SORT_ASC])
        ->all();

    $oldManual = $model->manual_instrucao;

    if ($this->request->isPost && $model->load($this->request->post())) {

        $upload = UploadedFile::getInstance($model, 'manual_instrucao');

        if ($upload) {
            $fileName = 'manual_' . time() . '.' . $upload->extension;
            $filePath = Yii::getAlias('@webroot/uploads/manuals/') . $fileName;

            if ($upload->saveAs($filePath)) {
                // Remover arquivo antigo, se existir
                if (!empty($oldManual) && file_exists(Yii::getAlias('@webroot/') . $oldManual)) {
                    @unlink(Yii::getAlias('@webroot/') . $oldManual);
                }

                $model->manual_instrucao = 'uploads/manuals/' . $fileName;
            }
        } else {
            // Nenhum novo arquivo enviado, manter o anterior
            $model->manual_instrucao = $oldManual;
        }

        if ($model->save()) {
            // ✅ ATUALIZAÇÃO DAS VARIAÇÕES ATIVAS / INATIVAS
            $post = Yii::$app->request->post();
            if (isset($post['coresAtivas'])) {
                foreach ($outrasVariacoes as $variacao) {
                    $ativo = isset($post['coresAtivas'][$variacao->id_variacao]) ? 1 : 0;
                    if ($variacao->ativo != $ativo) {
                        $variacao->ativo = $ativo;
                        $variacao->save(false);
                    }
                }
            }

            Auditoria::registrar('Atualização de variação de produto', 'ID: ' . $model->id_variacao);
            return $this->redirect(['view', 'id' => $model->id_variacao]);
        }
    }

    if (Yii::$app->request->isPjax) {
        return $this->renderPartial('_form', [
            'model' => $model,
            'outrasVariacoes' => $outrasVariacoes,
        ]);
    }

    return $this->render('update', [
        'model' => $model,
        'outrasVariacoes' => $outrasVariacoes,
    ]);
}



public function actionDelete($id)
{
    if (Yii::$app->user->identity->perfil !== 'gerente') {
        throw new ForbiddenHttpException('Apenas gerentes podem apagar variações.');
    }

    $model = $this->findModel($id);

    // Se já estiver inativa, informa ao usuário
    if (!$model->ativo) {
        Yii::$app->session->setFlash('info', 'Esta variação já está inativa.');
        return $this->redirect(['index']);
    }

    // Se houver avaliações vinculadas, apenas inativa
    $avaliacoesRelacionadas = \app\models\Avaliacao::find()->where(['id_variacao' => $id])->exists();

    if ($avaliacoesRelacionadas) {
        $model->ativo = false;
        if ($model->save(false)) {
            Auditoria::registrar('Inativação de variação de produto com avaliações', 'ID: ' . $model->id_variacao);
            Yii::$app->session->setFlash('warning', 'A variação foi inativada, pois possui avaliações associadas.');
        } else {
            Yii::$app->session->setFlash('error', 'Erro ao inativar a variação.');
        }
    } else {
        // Se não houver avaliações, ainda assim usamos soft delete
        $model->ativo = false;
        if ($model->save(false)) {
            Auditoria::registrar('Inativação de variação de produto', 'ID: ' . $model->id_variacao);
            Yii::$app->session->setFlash('success', 'Variação inativada com sucesso.');
        } else {
            Yii::$app->session->setFlash('error', 'Erro ao inativar a variação.');
        }
    }

    return $this->redirect(['index']);
}


    protected function findModel($id)
    {
        $model = Variacaoproduto::find()
        ->with(['produto.categoria']) // eager loading para evitar N+1
        ->where(['id_variacao' => $id])
        ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('A variação solicitada não existe.');
        }
    
        // Nenhuma restrição adicional, pois é uma entidade pública
    
        return $model;
    }
    
}
