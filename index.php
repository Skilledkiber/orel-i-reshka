<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orel i Reshka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        if(isset($_POST['lvlwin'])) {
            $lvlwin = $_POST['lvlwin'];
        } else {
            $lvlwin = 0;
        }
    ?> 
    <div class="glav-form">
        <h1>Гра "Орел і Решка"</h1>
        <h2>Обери рівень складності</h2>
        <form action="game.php" method="post">
            <button type="submit" name="lvl" value="1">Легкий</button>
            <button type="submit" <?php if($lvlwin == 0) {echo "disabled";} ?> name="lvl" value="2">Середній</button>
            <button type="submit" <?php if($lvlwin != 2) {echo "disabled";} ?> name="lvl" value="3">Важкий</button>
            <input type="hidden" name="lvlwin" value="<?php echo $lvlwin ?>">
        </form>
    </div>
</body>
</html>
