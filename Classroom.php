<?php

declare(strict_types=1);

class ClassRoom
{
    private string $name;
    private array $students;

    public function __construct(string $name, array $data)
    {
        $this->name = $name;
        $this->generateStudents($data);
    }

    private function generateStudents(array $data): void
    {
        $this->students = [];
        $classSize = random_int(10, 15);

        for ($i = 0; $i < $classSize; $i++) {
            $this->students[] = new Student($data);
        }
    }

    public function getStudents(): array
    {
        return $this->students;
    }

    public function displayClass(bool $single = false): string
    {
        $html = sprintf(
            '<section class="class-section">
                <h2>%s osztály (%d fő)</h2>
                <div class="students-grid">',
            $this->name,
            count($this->students)
        );

        foreach ($this->students as $index => $student) {
            $html .= sprintf(
                '<div class="student-card">
                    <div class="student-header">
                        <span class="student-name">%s</span>
                    </div>
                    <a href="?action=student&class=%s&id=%d" class="btn-primary">Jegyek</a>
                </div>',
                $student->getFullName(),
                $this->name,
                $index
            );
        }

        $html .= '</div>';

        if ($single) {
            $html .= '<a href="?action=classes" class="btn-back">Vissza</a>';
        }

        return $html . '</section>';
    }

    public function displayStudent(int $studentId): ?string
    {
        if (!isset($this->students[$studentId])) {
            return null;
        }

        $student = $this->students[$studentId];
        $gradesHtml = '';

        foreach ($student->getGrades() as $subject => $grades) {
            $avg = count($grades) > 0 ? array_sum($grades) / count($grades) : 0;
            $gradesHtml .= sprintf(
                '<tr>
                    <td>%s</td>
                    <td>%s</td>
                    <td class="grade-avg">%.1f</td>
                </tr>',
                ucfirst($subject),
                implode(', ', $grades),
                $avg
            );
        }

        return sprintf(
            '<section class="student-detail">
                <h2>%s - %s osztály</h2>
                <table class="grades-table">
                    <thead>
                        <tr>
                            <th>Tantárgy</th>
                            <th>Jegyek</th>
                            <th>Átlag</th>
                        </tr>
                    </thead>
                    <tbody>%s</tbody>
                </table>
                <a href="?action=class&name=%s" class="btn-back">Vissza</a>
            </section>',
            $student->getFullName(),
            $this->name,
            $gradesHtml,
            $this->name
        );
    }
}
