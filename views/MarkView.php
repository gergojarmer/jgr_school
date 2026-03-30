<?php

class MarkView
{
    public static function list(array $marks): void
    {
        echo <<<HTML
            <h1>Jegyek</h1>

            <p><a href="index.php?view=add-mark">Új jegy hozzáadása</a></p>

            <table border="1" cellpadding="5">
                <tr>
                    <th>ID</th>
                    <th>Diák</th>
                    <th>Tantárgy</th>
                    <th>Jegy</th>
                    <th>Dátum</th>
                    <th>Műveletek</th>
                </tr>
        HTML;

        foreach ($marks as $m) {
            $id          = (int)$m['id'];
            $studentName = htmlspecialchars((string)$m['student_name'], ENT_QUOTES, 'UTF-8');
            $subjectName = htmlspecialchars((string)$m['subject_name'], ENT_QUOTES, 'UTF-8');
            $mark        = (int)$m['mark'];
            $date        = htmlspecialchars((string)$m['date'], ENT_QUOTES, 'UTF-8');

            echo <<<HTML
                <tr>
                    <td>{$id}</td>
                    <td>{$studentName}</td>
                    <td>{$subjectName}</td>
                    <td>{$mark}</td>
                    <td>{$date}</td>
                    <td>
                        <a href="index.php?view=edit-mark&id={$id}">Módosítás</a> |
                        <a href="index.php?view=marks&delete={$id}"
                           onclick="return confirm('Biztos törlöd?')">Törlés</a>
                    </td>
                </tr>
            HTML;
        }

        echo "</table>";
    }

    public static function addForm(array $students, array $subjects): void
    {
        if (empty($students)) {
            echo "<p>Nincs egyetlen diák sem az adatbázisban. Először vegyél fel diákot!</p>";
            echo "<p><a href='index.php?view=marks'>Vissza</a></p>";
            return;
        }

        if (empty($subjects)) {
            echo "<p>Nincs egyetlen tantárgy sem az adatbázisban. Először vegyél fel tantárgyat!</p>";
            echo "<p><a href='index.php?view=marks'>Vissza</a></p>";
            return;
        }

        $studentOptions = '';
        foreach ($students as $s) {
            $id    = (int)$s['id'];
            $label = htmlspecialchars((string)$s['name'], ENT_QUOTES, 'UTF-8');
            $studentOptions .= "<option value='{$id}'>{$label}</option>\n";
        }

        $subjectOptions = '';
        foreach ($subjects as $s) {
            $id    = (int)$s['id'];
            $label = htmlspecialchars((string)$s['name'], ENT_QUOTES, 'UTF-8');
            $subjectOptions .= "<option value='{$id}'>{$label}</option>\n";
        }

        echo <<<HTML
            <h1>Új jegy hozzáadása</h1>

            <form method="post" action="index.php?view=marks">
                <label>Diák:<br>
                    <select name="student_id" required>
                        {$studentOptions}
                    </select>
                </label><br><br>
                <label>Tantárgy:<br>
                    <select name="subject_id" required>
                        {$subjectOptions}
                    </select>
                </label><br><br>
                <label>Jegy: <input type="number" name="mark" min="1" max="5" required></label><br><br>
                <label>Dátum: <input type="date" name="date" required></label><br><br>

                <button type="submit" name="add-mark">Hozzáadás</button>
                <a href="index.php?view=marks">Mégse</a>
            </form>
        HTML;
    }

    public static function editForm(array|false $mark, array $students, array $subjects): void
    {
        if (!$mark) {
            echo "<p>A jegy nem található.</p>";
            echo "<p><a href='index.php?view=marks'>Vissza</a></p>";
            return;
        }

        $id        = (int)$mark['id'];
        $markValue = (int)$mark['mark'];
        $date      = htmlspecialchars((string)$mark['date'], ENT_QUOTES, 'UTF-8');

        $studentOptions = '';
        foreach ($students as $s) {
            $sId      = (int)$s['id'];
            $label    = htmlspecialchars((string)$s['name'], ENT_QUOTES, 'UTF-8');
            $selected = $sId === (int)$mark['student_id'] ? 'selected' : '';
            $studentOptions .= "<option value='{$sId}' {$selected}>{$label}</option>\n";
        }

        $subjectOptions = '';
        foreach ($subjects as $s) {
            $sId      = (int)$s['id'];
            $label    = htmlspecialchars((string)$s['name'], ENT_QUOTES, 'UTF-8');
            $selected = $sId === (int)$mark['subject_id'] ? 'selected' : '';
            $subjectOptions .= "<option value='{$sId}' {$selected}>{$label}</option>\n";
        }

        echo <<<HTML
            <h1>Jegy módosítása</h1>

            <form method="post" action="index.php?view=marks">
                <input type="hidden" name="id" value="{$id}">

                <label>Diák:<br>
                    <select name="student_id" required>
                        {$studentOptions}
                    </select>
                </label><br><br>
                <label>Tantárgy:<br>
                    <select name="subject_id" required>
                        {$subjectOptions}
                    </select>
                </label><br><br>
                <label>Jegy: <input type="number" name="mark" min="1" max="5" value="{$markValue}" required></label><br><br>
                <label>Dátum: <input type="date" name="date" value="{$date}" required></label><br><br>

                <button type="submit" name="update-mark">Mentés</button>
                <a href="index.php?view=marks">Mégse</a>
            </form>
        HTML;
    }
}