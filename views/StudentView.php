<?php

class StudentView
{
    public static function list(array $students): void
    {
        echo "<h1>Diákok</h1>";
        echo "<p><a href='index.php?view=add-student'>+ Új diák felvétele</a></p>";

        if (empty($students)) {
            echo "<p>Nincs egyetlen diák sem az adatbázisban.</p>";
            return;
        }

        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Név</th><th>Osztály ID</th><th>Születési dátum</th><th>Műveletek</th></tr>";

        foreach ($students as $s) {
            $id        = (int)$s['id'];
            $name      = htmlspecialchars((string)$s['name'], ENT_QUOTES, 'UTF-8');
            $classId   = (int)$s['class_id'];
            $birthDate = htmlspecialchars((string)$s['birth_date'], ENT_QUOTES, 'UTF-8');

            echo "<tr>
                    <td>{$id}</td>
                    <td>{$name}</td>
                    <td>{$classId}</td>
                    <td>{$birthDate}</td>
                    <td>
                        <a href='index.php?view=students&delete={$id}'
                           onclick='return confirm(\"Biztosan törlöd ezt a diákot?\")'>Törlés</a>
                    </td>
                  </tr>";
        }

        echo "</table>";
    }

    public static function addForm(array $classes): void
    {
        echo "<h1>Új diák felvétele</h1>";

        if (empty($classes)) {
            echo "<p>Nincs egyetlen osztály sem az adatbázisban. Először vegyél fel osztályt!</p>";
            echo "<p><a href='index.php?view=students'>Vissza</a></p>";
            return;
        }

        $options = '';
        foreach ($classes as $c) {
            $id    = (int)$c['id'];
            $label = htmlspecialchars("{$c['year']} – {$c['grade']}. {$c['letter']}", ENT_QUOTES, 'UTF-8');
            $options .= "<option value='{$id}'>{$label}</option>\n";
        }

        echo <<<HTML
        <form method="post">
            <label>Név: <input type="text" name="name" maxlength="50" required></label><br><br>
            <label>Osztály:
                <select name="class_id" required>
                    {$options}
                </select>
            </label><br><br>
            <label>Születési dátum: <input type="date" name="birth_date" required></label><br><br>

            <button type="submit" name="add-student">Mentés</button>
            <a href="index.php?view=students">Mégse</a>
        </form>
        HTML;
    }
}