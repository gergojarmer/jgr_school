<?php

class ListView
{
    public static function yearClassSelect(array $years, ?int $selectedYear, array $classes): void
    {
        echo "<h1>Listák</h1>";

        $yearOptions = '';
        foreach ($years as $y) {
            $sel = $y == $selectedYear ? 'selected' : '';
            $yearOptions .= "<option value='{$y}' {$sel}>{$y}</option>\n";
        }

        echo <<<HTML
        <form method="get" action="index.php">
            <input type="hidden" name="view" value="lists">
            <label>Tanév:
                <select name="year" onchange="this.form.submit()">
                    <option value="">-- válasszon --</option>
                    {$yearOptions}
                </select>
            </label>
        </form>
        HTML;

        if ($selectedYear && !empty($classes)) {
            echo "<h2>{$selectedYear} – osztályok</h2>";
            echo "<table border='1' cellpadding='6' cellspacing='0'>";
            echo "<tr><th>Évfolyam</th><th>Betű</th><th>Műveletek</th></tr>";
            foreach ($classes as $c) {
                $id = (int)$c['id'];
                $grade = htmlspecialchars((string)$c['grade']);
                $letter = htmlspecialchars((string)$c['letter']);
                echo "<tr>
                        <td>{$grade}</td>
                        <td>{$letter}</td>
                        <td><a href='index.php?view=list-class&class_id={$id}'>Megjelenítés</a></td>
                      </tr>";
            }
            echo "</table>";
        } elseif ($selectedYear) {
            echo "<p>Nincs osztály ebben az évben.</p>";
        }
    }

    public static function classList(array|false $class, array $students, float $classAvg, array $subjectAvgs): void
    {
        if (!$class) {
            echo "<p>Nem található az osztály.</p>";
            echo "<p><a href='index.php?view=lists'>Vissza</a></p>";
            return;
        }

        $grade = htmlspecialchars((string)$class['grade']);
        $letter = htmlspecialchars((string)$class['letter']);
        $year = htmlspecialchars((string)$class['year']);
        $classId = (int)$class['id'];

        echo "<h1>{$year} – {$grade}.{$letter} osztály</h1>";
        echo "<p><a href='index.php?view=lists&year={$year}'>Vissza</a></p>";

        echo "<p><strong>Osztály tanulmányi átlaga:</strong> {$classAvg}</p>";

        echo "<h2>Tantárgyankénti átlag</h2>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>Tantárgy</th><th>Átlag</th></tr>";
        foreach ($subjectAvgs as $row) {
            $subName = htmlspecialchars((string)$row['subject_name']);
            $avg = round((float)$row['avg'], 2);
            echo "<tr><td>{$subName}</td><td>{$avg}</td></tr>";
        }
        echo "</table>";

        echo "<h2>Tanulók</h2>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>Név</th><th>Műveletek</th></tr>";
        foreach ($students as $s) {
            $sid = (int)$s['id'];
            $name = htmlspecialchars((string)$s['name']);
            echo "<tr>
                    <td>{$name}</td>
                    <td><a href='index.php?view=list-student&student_id={$sid}&class_id={$classId}'>Részletek</a></td>
                  </tr>";
        }
        echo "</table>";
    }

    public static function studentDetail(array|false $student, float $avg, array $subjectAvgs, int $classId): void
    {
        if (!$student) {
            echo "<p>Nem található a tanuló.</p>";
            echo "<p><a href='index.php?view=lists'>Vissza</a></p>";
            return;
        }

        $name = htmlspecialchars((string)$student['name']);

        echo "<h1>{$name}</h1>";
        echo "<p><a href='index.php?view=list-class&class_id={$classId}'>Vissza az osztályhoz</a></p>";

        echo "<p><strong>Tanulmányi átlag:</strong> {$avg}</p>";

        echo "<h2>Tantárgyankénti átlag</h2>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>Tantárgy</th><th>Átlag</th></tr>";
        foreach ($subjectAvgs as $row) {
            $subName = htmlspecialchars((string)$row['subject_name']);
            $subAvg = round((float)$row['avg'], 2);
            echo "<tr><td>{$subName}</td><td>{$subAvg}</td></tr>";
        }
        echo "</table>";
    }
}
