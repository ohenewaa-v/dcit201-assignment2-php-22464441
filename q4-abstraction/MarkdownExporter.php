<?php
// Name: Bonsra Vanessa Ohenewaa | Student ID: 22464441 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    // The blank line keeps the footer outside the table.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}