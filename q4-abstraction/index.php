<?php
declare(strict_types=1);

// Ofori John Mensah, 22487895 - Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return $count . ' records' . PHP_EOL . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = isset($rows[0]) ? array_keys($rows[0]) : [];
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatCsvRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->formatCsvRow(array_values($row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function formatCsvRow(array $values): string
    {
        $escaped = array_map(
            static fn (mixed $value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            $values
        );

        return implode(',', $escaped);
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', array_map($this->escapeMarkdown(...), $columns)) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return '# ' . $this->title . PHP_EOL . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map($this->escapeMarkdown(...), array_values($row))) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    private function escapeMarkdown(mixed $value): string
    {
        return str_replace('|', '\|', (string) $value);
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException('Could not create the report output directory.');
    }

    $filePath = $outputDirectory . DIRECTORY_SEPARATOR . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($filePath, $e->export($rows)) === false) {
        throw new RuntimeException('Could not write report file: ' . $filePath);
    }

    return $filePath;
}

$rows = [
    ['Student' => 'Kelvin Asare', 'Course' => 'DCIT 201', 'Score' => 86.5],
    ['Student' => 'Henry Owusu', 'Course' => 'DCIT 202', 'Score' => 72],
    ['Student' => 'Nana Boateng', 'Course' => 'DCIT 203', 'Score' => 93],
];
$title = 'DCIT 201 Student Scores';
$date = '2026-12-28';
$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo "CSV report:" . PHP_EOL . $csvExporter->export($rows);
echo "Markdown report:" . PHP_EOL . $markdownExporter->export($rows);
echo 'Saved CSV: output/' . basename(saveReport($csvExporter, $rows, 'student-scores')) . PHP_EOL;
echo 'Saved Markdown: output/' . basename(saveReport($markdownExporter, $rows, 'student-scores')) . PHP_EOL;

try {
    new ReportExporter($title, $date);
} catch (Error $error) {
    echo 'Abstract ReportExporter cannot be instantiated: ' . $error->getMessage() . PHP_EOL;
}
