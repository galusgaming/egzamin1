<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gry komputerowe</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Ranking gier komputerowych</h1>
    </header>

    <main>
        <aside class="lewa">
            <h3>Top 5 gier w tym miesiącu</h3>
            <ul>
                <?php
                // Skrypt 1
                $polaczenie = mysqli_connect('localhost', 'gry', 'E5MYBrsA3idKN7h5', 'gry');
                if (!$polaczenie) {
                    die("Błąd połączenia: " . mysqli_connect_error());
                }

                $zapytanie3 = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5";
                $wynik3 = mysqli_query($polaczenie, $zapytanie3);

                while ($wiersz = mysqli_fetch_array($wynik3)) {
                    echo '<li>' . $wiersz['nazwa'] . ' <span class="punkty">' . $wiersz['punkty'] . '</span></li>';
                }

                mysqli_close($polaczenie);
                ?>
            </ul>

            <h3>Nasz sklep</h3>
            <a href="http://sklep.gry.pl">Tu kupisz gry</a>

            <h3>Stronę wykonał</h3>
            <p>Tomasz Gała</p>
        </aside>

        <section class="srodkowa">
            <?php
            // Skrypt 2
            $polaczenie = mysqli_connect('localhost', 'gry', 'E5MYBrsA3idKN7h5', 'gry');
            if (!$polaczenie) {
                die("Błąd połączenia: " . mysqli_connect_error());
            }

            $zapytanie1 = "SELECT id, nazwa, zdjecie FROM gry";
            $wynik1 = mysqli_query($polaczenie, $zapytanie1);

            while ($wiersz = mysqli_fetch_array($wynik1)) {
                echo '<div class="gra">';
                echo '<img src="./pliki1/' . $wiersz['zdjecie'] . '" alt="' . $wiersz['nazwa'] . '" title="' . $wiersz['id'] . '">';
                echo '<p>' . $wiersz['nazwa'] . '</p>';
                echo '</div>';
            }

            mysqli_close($polaczenie);
            ?>
        </section>

        <aside class="prawa">
            <h3>Dodaj nową grę</h3>
            <form method="POST" action="">
                <label for="nazwa">Nazwa:</label><br>
                <input type="text" id="nazwa" name="nazwa" required><br>

                <label for="opis">Opis:</label><br>
                <textarea id="opis" name="opis" required style="color:#000;"></textarea><br>

                <label for="cena">Cena:</label><br>
                <input type="number" step="0.01" id="cena" name="cena" required><br>

                <label for="zdjecie">Zdjęcie:</label><br>
                <input type="text" id="zdjecie" name="zdjecie" required><br>

                <button type="submit" name="dodaj">DODAJ</button>
            </form>

            <?php
            // Skrypt 4
            if (isset($_POST['dodaj'])) {
                $polaczenie = mysqli_connect('localhost', 'gry', 'E5MYBrsA3idKN7h5', 'gry');
                if (!$polaczenie) {
                    die("Błąd połączenia: " . mysqli_connect_error());
                }

                $nazwa = $_POST['nazwa'];
                $opis = $_POST['opis'];
                $cena = $_POST['cena'];
                $zdjecie = $_POST['zdjecie'];
                $punkty = 0;

                $zapytanie4 = "INSERT INTO gry (nazwa, opis, cena, zdjecie, punkty) VALUES ('$nazwa', '$opis', $cena, '$zdjecie', $punkty)";
                mysqli_query($polaczenie, $zapytanie4);

                mysqli_close($polaczenie);
                header("Location: index.php");
            }
            ?>
        </aside>
    </main>

    <footer>
        <form method="POST" action="">
            <input type="number" id="id_gry" name="id_gry">
            <button type="submit" name="pokaż_opis">Pokaż opis</button>
        </form>

        <?php
        // Skrypt 3
        if (isset($_POST['pokaż_opis'])) {
            $polaczenie = mysqli_connect('localhost', 'gry', 'E5MYBrsA3idKN7h5', 'gry');
            if (!$polaczenie) {
                die("Błąd połączenia: " . mysqli_connect_error());
            }

            $id = $_POST['id_gry'];
            $zapytanie2 = "SELECT nazwa, LEFT(opis, 100) AS opis_skrocony, punkty, cena FROM gry WHERE id = $id";
            $wynik2 = mysqli_query($polaczenie, $zapytanie2);

            if ($wiersz = mysqli_fetch_array($wynik2)) {
                echo '<h2>' . $wiersz['nazwa'] . ', ' . $wiersz['punkty'] . ' punktów, ' . $wiersz['cena'] . ' zł</h2>';
                echo '<p>' . $wiersz['opis_skrocony'] . '</p>';
            } else {
                echo '<p>Nie znaleziono gry o podanym ID.</p>';
            }

            mysqli_close($polaczenie);
        }
        ?>
    </footer>
</body>
</html>