<?php

namespace Kleytondev\CsvReportGenerator;

use PhpOffice\PhpSpreadsheet\Reader\Csv;
use TCPDF;

class ReportGenerator
{
    /**
     * Processa um arquivo CSV de entrada e gera um relatório em PDF.
     *
     * @param string $csvInputPath Caminho para o arquivo CSV de entrada.
     * @param string $pdfOutputPath Caminho para salvar o arquivo PDF de saída.
     * @return void
     * @throws \Exception
     */
    public function process(string $csvInputPath, string $pdfOutputPath): void
    {
        if (!file_exists($csvInputPath) || !is_readable($csvInputPath)) {
            throw new \Exception("Arquivo de entrada não encontrado ou ilegível: $csvInputPath");
        }

        // 1. Ler os dados do CSV usando PhpSpreadsheet
        $reader = new Csv();
        $spreadsheet = $reader->load($csvInputPath);
        $worksheet = $spreadsheet->getActiveSheet();
        $data = $worksheet->toArray();

        if (empty($data)) {
            throw new \Exception("Arquivo CSV vazio.");
        }

        // 2. Processar os dados (Lógica de Negócio)
        // Extrai o cabeçalho
        $headers = array_shift($data);
        $headers[] = 'Total'; // Adiciona uma nova coluna para o total

        $grandTotal = 0;
        $processedData = [];

        // Assumindo CSV com colunas: Produto, Quantidade, PrecoUnitario
        foreach ($data as $row) {
            $productName = $row[0] ?? 'N/A';
            $quantity = (int)($row[1] ?? 0);
            $unitPrice = (float)($row[2] ?? 0);

            $lineTotal = $quantity * $unitPrice;
            $grandTotal += $lineTotal;

            // Adiciona os dados processados
            $processedData[] = [
                $productName,
                $quantity,
                number_format($unitPrice, 2, ',', '.'),
                number_format($lineTotal, 2, ',', '.')
            ];
        }

        // 3. Gerar o PDF com TCPDF
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('MeuTreinamento');
        $pdf->SetTitle('Relatório de Vendas');
        $pdf->SetSubject('Relatório gerado a partir de CSV');

        $pdf->AddPage();

        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'Relatório de Vendas', 0, 1, 'C');
        $pdf->Ln(5);

        // Monta o HTML para a tabela
        $html = '<table border="1" cellpadding="4">';
        // Cabeçalho da tabela
        $html .= '<thead><tr style="background-color:#E0E0E0; font-weight: bold;">';
        foreach ($headers as $header) {
            $html .= '<th>' . htmlspecialchars($header) . '</th>';
        }
        $html .= '</tr></thead>';

        // Corpo da tabela
        $html .= '<tbody>';
        foreach ($processedData as $row) {
            $html .= '<tr>';
            $html .= '<td>' . $row[0] . '</td>'; // Produto
            $html .= '<td align="right">' . $row[1] . '</td>'; // Quantidade
            $html .= '<td align="right">' . $row[2] . '</td>'; // Preço Unit.
            $html .= '<td align="right">' . $row[3] . '</td>'; // Total
            $html .= '</tr>';
        }
        $html .= '</tbody>';
        $html .= '</table>';

        // Escreve o HTML no PDF
        $pdf->SetFont('helvetica', '', 10);
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Ln(5);

        // Escreve o Total Geral
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 10, 'Total Geral: R$ ' . number_format($grandTotal, 2, ',', '.'), 0, 1, 'R');

        // 4. Salvar o arquivo PDF
        $pdf->Output($pdfOutputPath, 'F');
    }
}