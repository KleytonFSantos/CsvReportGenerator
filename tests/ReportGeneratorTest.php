<?php

namespace Kleytondev\CsvReportGenerator\Tests;

use Kleytondev\CsvReportGenerator\ReportGenerator;
use PHPUnit\Framework\TestCase;

class ReportGeneratorTest extends TestCase
{
    private string $inputPath;
    private string $outputPath;

    /**
     * Configura o ambiente de teste antes de cada método.
     * Cria um arquivo CSV temporário.
     */
    protected function setUp(): void
    {
        $this->inputPath = sys_get_temp_dir() . '/temp_input.csv';
        $this->outputPath = sys_get_temp_dir() . '/temp_output.pdf';

        // Cria um CSV de teste
        $csvContent = "Produto,Quantidade,PrecoUnitario\n";
        $csvContent .= "Laptop,2,1500.50\n";
        $csvContent .= "Mouse,5,25.20\n";
        $csvContent .= "Teclado,10,75.00\n";
        file_put_contents($this->inputPath, $csvContent);
    }

    /**
     * Limpa o ambiente de teste depois de cada método.
     * Remove os arquivos temporários.
     */
    protected function tearDown(): void
    {
        if (file_exists($this->inputPath)) {
            unlink($this->inputPath);
        }
        if (file_exists($this->outputPath)) {
            unlink($this->outputPath);
        }
    }

    /**
     * Testa se o método process() realmente cria um arquivo PDF.
     */
    public function test_it_generates_a_pdf_from_csv(): void
    {
        $generator = new ReportGenerator();
        $generator->process($this->inputPath, $this->outputPath);

        // Aferição principal: o arquivo PDF foi criado?
        $this->assertFileExists($this->outputPath);

        // Aferição bônus: o arquivo PDF não está vazio?
        $this->assertGreaterThan(0, filesize($this->outputPath));
    }

    /**
     * Testa se uma exceção é lançada se o arquivo de entrada não existir.
     */
    public function test_it_throws_exception_for_missing_input_file(): void
    {
        // Espera que uma \Exception seja lançada
        $this->expectException(\Exception::class);

        $generator = new ReportGenerator();
        // Passa um caminho de arquivo que não existe
        $generator->process('arquivo_inexistente.csv', $this->outputPath);
    }
}
