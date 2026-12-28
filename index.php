<?php
// Name: Clair Akosua Denkyira Oduro
// Student ID: 22459338
// Question: 1

declare(strict_types=1);

require_once 'StudentRecord.php';

$record = new StudentRecord("22459338", "  Ama Mensah  ");
echo "Record: {$record->studentId} - {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

// var_dump shows bool(true) or bool(false)
echo "Add DCIT 201, 85: ";
var_dump($record->addScore("DCIT 201", 85));
echo "Add DCIT 103, 72: ";
var_dump($record->addScore("DCIT 103", 72));
echo "Add MATH 121, 58.5: ";
var_dump($record->addScore("MATH 121", 58.5));
echo "Add UGRC 110, 120 (above 100): ";
var_dump($record->addScore("UGRC 110", 120));
echo "Add UGRC 110, -5 (below 0): ";
var_dump($record->addScore("UGRC 110", -5));
echo "Add DCIT 201, 90 (duplicate): ";
var_dump($record->addScore("DCIT 201", 90));
echo "Add dcit201, 60 (bad format): ";
var_dump($record->addScore("dcit201", 60));
echo "\nCourses: {$record->getCourseCount()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";
echo "Grade for DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade for DCIT 103: " . $record->getGrade("DCIT 103") . "\n";
echo "Grade for MATH 121: " . $record->getGrade("MATH 121") . "\n";
echo "Grade for UGRC 110: " . $record->getGrade("UGRC 110") . "\n";
echo "\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    new StudentRecord("123", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
