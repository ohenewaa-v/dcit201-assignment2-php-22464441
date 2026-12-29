<?php
// Name: Bonsra Vanessa Ohenewaa | Student ID: 22464441 | Question 4: Abstraction
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
