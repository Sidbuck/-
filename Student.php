<?php

declare(strict_types=1);

class Student
{
    private string $lastName;
    private string $firstName;
    private array $grades;

    public function __construct(array $data)
    {
        $this->generateName($data);
        $this->generateGrades($data['subjects']);
    }

    private function generateName(array $data): void
    {
        $this->lastName = $data['lastnames'][array_rand($data['lastnames'])];
        $names = array_merge($data['firstnames']['men'], $data['firstnames']['women']);
        $this->firstName = $names[array_rand($names)];
    }

    private function generateGrades(array $subjects): void
    {
        $this->grades = [];
        foreach ($subjects as $subject) {
            $gradeCount = random_int(0, 5);
            $this->grades[$subject] = [];
            for ($i = 0; $i < $gradeCount; $i++) {
                $this->grades[$subject][] = random_int(1, 5);
            }
        }
    }

    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function getGrades(): array
    {
        return $this->grades;
    }
}
