<?php
// Name: Clair Akosua Denkyira Oduro
// Student ID: 22459338
// Question: 4

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    // The steps are fixed here. Subclasses only change the formatting.
    final public function export(array $rows): string
    {
        if (count($rows) === 0) {
            throw new InvalidArgumentException("There are no rows to export.");
        }

        $output = $this->formatHeader(array_keys($rows[0])) . "\n";
        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }
        return $output . $this->formatFooter(count($rows)) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = str_repeat("| --- ", count($columns)) . "|";
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $divider;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    // A blank line ends the table before the footer
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output");
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
