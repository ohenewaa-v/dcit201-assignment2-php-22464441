<?php
// Name: Bonsra Vanessa Ohenewaa | Student ID: 22464441 | Question 4: Abstraction
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}