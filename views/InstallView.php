<?php

class InstallView
{
    public static function render(bool $generated): void
    {
        if ($generated) {
            echo "<p><strong>Az adatok sikeresen legenerálva!</strong></p>";
        }

        echo <<<HTML
        <h1>Karbantartás</h1>

        <h2>Adatok generálása</h2>
        <form method="post">
            <p>Ez törli az összes meglévő adatot és újakat generál.</p>
            <button type="submit" name="generate" onclick="return confirm('Biztosan törlöd az összes adatot és újat generálsz?')">Generálás</button>
        </form>

        <h2>Adattáblák</h2>
        <ul>
            <li><a href="index.php?view=subjects">Tantárgyak</a> – listázás, hozzáadás, módosítás, törlés</li>
            <li><a href="index.php?view=classes">Osztályok</a> – listázás, hozzáadás, módosítás, törlés</li>
            <li><a href="index.php?view=students">Diákok</a> – listázás, hozzáadás, törlés</li>
            <li><a href="index.php?view=marks">Jegyek</a> – listázás, hozzáadás, módosítás, törlés</li>
        </ul>
        HTML;
    }
}
