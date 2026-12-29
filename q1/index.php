<?php
declare(strict_types=1);
require_once 'StudentRecord.php';

function show(string $label, mixed $value): void
{
    if (is_bool($value)) $value = $value ? 'true' : 'false';
    echo "$label: $value<br>\n";
}

echo "<h2>Student Record Test</h2>\n";

// Invalid ID
try {
    new StudentRecord("123", "Ama Mensah");
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: {$e->getMessage()}<br>\n";
}

$student = new StudentRecord("12345678", "  Ama Mensah  ");
show("Name (trimmed)", $student->getName());

echo "<h3>Valid scores</h3>\n";
show("DCIT 201 (78.5)", $student->addScore("DCIT 201", 78.5));
show("DCIT 203 (85)",   $student->addScore("DCIT 203", 85));
show("DCIT 205 (62)",   $student->addScore("DCIT 205", 62));
show("MATH 101 (47)",   $student->addScore("MATH 101", 47));

echo "<h3>Rejected scores</h3>\n";
show("Score above 100 (DCIT 207, 105)", $student->addScore("DCIT 207", 105));
show("Duplicate course (DCIT 201)",     $student->addScore("DCIT 201", 90));
show("Bad format (dcit201)",            $student->addScore("dcit201", 70));
show("Bad format (DCIT201)",            $student->addScore("DCIT201", 70));

echo "<h3>Summary</h3>\n";
show("Course count", $student->getCourseCount());
show("Average", $student->getAverage());

echo "<h3>Grades</h3>\n";
foreach (["DCIT 201", "DCIT 203", "DCIT 205", "MATH 101", "PHYS 101"] as $c) {
    show($c, $student->getGrade($c));
}

echo "<h3>Encapsulation checks</h3>\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}<br>\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Cannot read \$scores: {$e->getMessage()}<br>\n";
}

try {
    $student->scores = ["DCIT 201" => 100.0];
} catch (Error $e) {
    echo "Cannot write \$scores: {$e->getMessage()}<br>\n";
}

try {
    $student->studentId = "99999999";
} catch (Error $e) {
    echo "Cannot change \$studentId: {$e->getMessage()}<br>\n";
}

show("Student ID still", $student->studentId);