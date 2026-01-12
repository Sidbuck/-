<?php

declare(strict_types=1);

class School
{
    private array $classes;

    public function __construct(array $data)
    {
        $this->generateClasses($data);
    }

    private function generateClasses(array $data): void
    {
        $this->classes = [];
        foreach ($data['classes'] as $className) {
            $this->classes[$className] = new ClassRoom($className, $data);
        }
    }

    public function displayAllStudents(): string
    {
        $html = '<h2>Teljes iskolai névsor</h2>';
        foreach ($this->classes as $class) {
            $html .= $class->displayClass();
        }
        return $html;
    }

    public function displayClassesMenu(): string
    {
        $html = '<h2>Osztályok</h2><div class="classes-grid">';
        foreach ($this->classes as $className => $class) {
            $html .= sprintf(
                '<div class="class-card">
                    <h3>%s (%d fő)</h3>
                    <a href="?action=class&name=%s" class="btn-secondary">Névsor</a>
                </div>',
                $className,
                count($class->getStudents()),
                $className
            );
        }
        return $html . '</div>';
    }

    public function displaySingleClass(string $className): string
    {
        if (!isset($this->classes[$className])) {
            return '<p class="error">Osztály nem található.</p>';
        }
        return $this->classes[$className]->displayClass(true);
    }

    public function displayStudent(string $className, int $studentId): string
    {
        return $this->classes[$className]->displayStudent($studentId)
            ?? '<p class="error">Tanuló nem található.</p>';
    }
}
