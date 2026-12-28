<?php
declare(strict_types=1);

// Ofori John Mensah, 22487895 - Question 1

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (preg_match('/^\d{8}$/', $studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must contain exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (
            preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1
            || $score < 0
            || $score > 100
            || array_key_exists($courseCode, $this->scores)
        ) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}

$record = new StudentRecord('22487895', '  Kelvin Asare  ');
echo "Student: {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo 'Add DCIT 201 (86.5): ' . ($record->addScore('DCIT 201', 86.5) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Add DCIT 202 (78): ' . ($record->addScore('DCIT 202', 78.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Add DCIT 203 (91): ' . ($record->addScore('DCIT 203', 91.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Add DCIT 204 (101): ' . ($record->addScore('DCIT 204', 101.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Add DCIT 205 (-1): ' . ($record->addScore('DCIT 205', -1.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Add duplicate DCIT 201: ' . ($record->addScore('DCIT 201', 88.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Add malformed course code: ' . ($record->addScore('dcit 205', 70.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 202 grade: ' . $record->getGrade('DCIT 202') . PHP_EOL;
echo 'DCIT 999 grade: ' . $record->getGrade('DCIT 999') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo 'Empty name rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    $record->scores;
} catch (Error) {
    echo 'Private scores cannot be accessed from outside.' . PHP_EOL;
}

try {
    $record->studentId = '12345678';
} catch (Error) {
    echo 'Readonly student ID cannot be changed.' . PHP_EOL;
}

try {
    new StudentRecord('1234', 'Henry Owusu');
} catch (InvalidArgumentException $error) {
    echo 'Invalid student ID rejected: ' . $error->getMessage() . PHP_EOL;
}

$emptyRecord = new StudentRecord('33627518', 'Henry Owusu');
echo 'Empty record average: ' . number_format($emptyRecord->getAverage(), 2) . PHP_EOL;
