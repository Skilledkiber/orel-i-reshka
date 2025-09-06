<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coin Game</title>
    <link rel="stylesheet" href="game.css">
</head>

<body>

    <?php
    if ($_POST) {
        $lvlwin = $_POST['lvlwin'];
        $lvl = $_POST['lvl'];
        if (isset($_POST['attemps'])) {
            $attemps = $_POST['attemps'];
        } else {
            $attemps = 0;
        }

        if (isset($_POST['win'])) {
            $win = $_POST['win'];
        } else {
            $win = 0;
        }

        if (isset($_POST['choose'])) {
            $rand = rand(1, 2);
            $choose = $_POST['choose'];

            $attemps++;

            echo "Кількість спроб: $attemps<br>";


            if ($lvl == "1") {
                if ($choose == $rand) {
                    echo "Ви виграли";
                    $win++;
                } else {
                    $rand = rand(1, 2);
                    if ($choose == $rand) {
                        echo "Ви виграли";
                        $win++;
                    } else {
                        echo "Ви програли";
                    }
                }
            } else if ($lvl == "2") {
                if ($choose == $rand) {
                    echo "Ви виграли";
                    $win++;
                } else {
                    echo "Ви програли";
                }
            } else if ($lvl == "3") {
                if ($choose == $rand) {
                    $rand = rand(1, 2);
                    if ($choose == $rand) {
                        echo "Ви виграли";
                        $win++;
                    } else {
                        echo "Ви програли";
                    }
                }
            }
            echo "<p class='textwin'>Виграшів: $win</p>";
        }
    }
    ?>

    <form action="<?php if ($attemps < 10) {
                        echo "game.php";
                    } else {
                        echo "result.php";
                    } ?>" method="post">
        <button type="submit" name="choose" value="1">Орел</button>
        <button type="submit" name="choose" value="2">Решка</button>
        <input type="hidden" name="lvl" value="<?php echo $lvl ?>">
        <input type="hidden" name="attemps" value="<?php echo $attemps ?>">
        <input type="hidden" name="win" value="<?php echo $win ?>">
        <input type="hidden" name="lvlwin" value="<?php echo $lvlwin ?>">
    </form>
</body>

</html>