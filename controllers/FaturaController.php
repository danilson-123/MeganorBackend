<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Fatura;
use Mpdf\Mpdf;

class FaturaController extends Controller
{
    public function actionViewPdf($id)
    {
        $fatura = Fatura::find()
            ->with(['pedido.cliente', 'pedido.itempedidos.variacao.produto'])
            ->where(['id_fatura' => $id])
            ->one();

        if (!$fatura || !$fatura->pedido) {
            throw new NotFoundHttpException('Fatura não encontrada.');
        }

        $user = Yii::$app->user->identity;
        $perfil = $user->perfil ?? null;

        if (in_array($perfil, ['cliente', 'cliente_profissional']) &&
            $fatura->pedido->id_cliente != $user->id) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar esta fatura.');
        }

        // Renderiza HTML com layout moderno
        $html = $this->renderPartial('pdf', ['model' => $fatura]);

        // Instancia o mPDF
        $mpdf = new Mpdf([
            'default_font' => 'dejavusans',
            'format' => 'A4',
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 15,
            'margin_right' => 15,
        ]);

        // Marca d'água com logo Meganor (opcional)
        $watermarkPath = Yii::getAlias('@webroot/images/meganor-logo.webp');
        if (file_exists($watermarkPath)) {
            $mpdf->SetWatermarkImage($watermarkPath, 0.08, [120, 120], 'F');
            $mpdf->showWatermarkImage = true;
        }

        $mpdf->WriteHTML($html);
        $mpdf->Output("fatura_{$fatura->id_fatura}.pdf", \Mpdf\Output\Destination::INLINE);
        return;
    }

    public function actionIndex()
    {
        $perfil = Yii::$app->user->identity->perfil ?? null;

        if (!in_array($perfil, ['gerente', 'secretario'])) {
            throw new ForbiddenHttpException('Acesso negado.');
        }

        $faturas = Fatura::find()
            ->with('pedido.cliente')
            ->orderBy(['data_emissao' => SORT_DESC])
            ->all();

        return $this->render('index', ['faturas' => $faturas]);
    }
}
