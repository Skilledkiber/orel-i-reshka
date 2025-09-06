<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результати</title>
    <link rel="stylesheet" href="result.css">
</head>

<body>
    <div class="wrapper">
        <?php
        if ($_POST) {
            $lvlwin = $_POST['lvlwin'];
            $win = $_POST['win'];
            $attemps = $_POST['attemps'];
            $lvl = $_POST['lvl'];
            $lose = $attemps - $win;

            echo "<p>Виграшів: $win</p>";
            echo "<p>Програшів: $lose</p>";

            if ($lvl == 1) {
                echo "Рівень: easy";
            } else if ($lvl == 2) {
                echo "Рівень: medium";
            } else if ($lvl == 3) {
                echo "Рівень: hard";
            }

            if ($win >= 5) {
                if ($lvlwin == 0 && $lvl == 1 || $lvlwin == 1 && $lvl == 2) {
                    $lvlwin++;
                }
            }
        }
        ?>
        <form action="index.php" method="post">
            <input type="hidden" name="lvlwin" value="<?php echo $lvlwin ?>">
            <button type="submit">Повернутися на головну</button>
        </form>
    </div>
</body>

</html>