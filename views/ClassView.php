<?php

class ClassView
{
    public static function list(array $classes): void
    {
        echo "<h1>Osztályok</h1>";
        echo "<p><a href='index.php?view=add-class'>+ Új osztály felvétele</a></p>";

        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>Tanév</th><th>Évfolyam</th><th>Betű</th><th>Műveletek</th></tr>";

        foreach ($classes as $c) {
            $id = (int)$c['id'];
            $year = htmlspecialchars((string)$c['year']);
            $grade = htmlspecialchars((string)$c['grade']);
            $letter = htmlspecialchars((string)$c['letter']);

            echo "<tr>
                    <td>{$year}</td>
                    <td>{$grade}</td>
                    <td>{$letter}</td>
                    <td>
                        <a href='index.php?view=edit-class&id={$id}'>Szerkesztés</a> |
                        <a href='index.php?view=classes&delete={$id} onclick='return confirm(\"Biztosan törlöd?\")'>Törlés</a>
                    </td>
                  </tr>";
        }

        echo "</table>";
    }

    public static function addForm(): void
    {
        echo "<h1>Új osztály felvétele</h1>";

        echo <<<HTML
        <form method="post">
            <label>Tanév (pl. 2025): <input type="number" name="year" required></label><br><br>
            <label>Évfolyam: <input type="number" name="grade" required></label><br><br>
            <label>Betűjel: <input type="text" name="letter" maxlength="50" required></label><br><br>

            <button type="submit" name="add-class">Mentés</button>
            <a href="index.php?view=classes">Mégse</a>
        </form>
        HTML;
    }

    public static function editForm(array $class): void
    {
        $id = (int)$class['id'];
        $year = htmlspecialchars((string)$class['year']);
        $grade = htmlspecialchars((string)$class['grade']);
        $letter = htmlspecialchars((string)$class['letter']);

        echo "<h1>Osztály módosítása</h1>";

        echo <<<HTML
        <form method="post">
            <input type="hidden" name="id" value="{$id}">

            <label>Tanév (pl. 2025): <input type="number" name="year" value="{$year}" required></label><br><br>
            <label>Évfolyam: <input type="number" name="grade" value="{$grade}" required></label><br><br>
            <label>Betűjel: <input type="text" name="letter" value="{$letter}" maxlength="50" required></label><br><br>

            <button type="submit" name="update-class">Mentés</button>
            <a href="index.php?view=classes">Mégse</a>
        </form>
        HTML;
    }
}
