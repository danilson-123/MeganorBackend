<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Pedido;
use Mpdf\Mpdf;

class RelatorioController extends Controller
{
    public function actionExportarPdf($id = null, $trimestre = null)
    {
        $query = Pedido::find()
            ->with(['cliente', 'endereco', 'metodo', 'envio', 'itempedidos.variacao.produto']);

        if (!empty($id)) {
            $ids = array_map('intval', explode(',', $id));
            $query->andWhere(['id_pedido' => $ids]);
        }

        if (!empty($trimestre) && preg_match('/^\d{4}-T[1-4]$/', $trimestre)) {
            [$ano, $t] = explode('-T', $trimestre);
            $mesInicio = ($t - 1) * 3 + 1;
            $dataInicio = date('Y-m-01', strtotime("$ano-$mesInicio-01"));
            $dataFim = date('Y-m-t', strtotime("+2 months", strtotime($dataInicio)));
            $query->andWhere(['between', 'data_pedido', $dataInicio, $dataFim]);
        }

        $pedidos = $query->all();

        $html = $this->renderPartial('pedido_pdf', [
            'pedidos' => $pedidos
        ]);

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_top' => 35,
            'margin_bottom' => 20,
        ]);

        // Cabeçalho e rodapé profissional
        $mpdf->SetTitle('Relatório de Pedidos - Meganor');
        $mpdf->SetHeader('Relatório de Pedidos - MEGANOR');
        $mpdf->SetFooter('Página {PAGENO} de {nbpg} · Emitido em ' . date('d/m/Y'));

        $mpdf->WriteHTML($html);
        return $mpdf->Output('relatorio_pedidos.pdf', 'I');
    }

    public function actionExportarProdutosPdf($categoria = null)
{
    $query = \app\models\Produto::find()
        ->with('categoria')
        ->orderBy(['disponivel' => SORT_DESC, 'nome' => SORT_ASC]);

    if ($categoria) {
        $query->andWhere(['id_categoria' => (int)$categoria]);
    }

    $produtos = $query->all();

    $html = $this->renderPartial('produtos_pdf', [
        'produtos' => $produtos,
    ]);

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_top' => 35,
        'margin_bottom' => 20,
    ]);

    $mpdf->SetTitle('Relatório de Produtos - Meganor');
    $mpdf->WriteHTML($html);
    return $mpdf->Output('relatorio_produtos.pdf', 'I');
}

}
