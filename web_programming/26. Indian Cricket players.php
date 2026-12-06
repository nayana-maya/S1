
<html>
<body>

<h2>Indian Cricket Players</h2>

<form method="POST">
    Enter number of players:
    <input type="number" name="n" min="1" required>
    <input type="submit" name="next" value="Submit">

    <?php
    if (isset($_POST['next'])) {
        $n = (int)$_POST['n'];

        for ($i = 0; $i < $n; $i++) {
            echo "<br>Enter player name: ";
            echo "<input type='text' name='players[]' required>";
        }

        echo "<br><input type='submit' name='display' value='Display'>";
    }
    ?>
</form>

<?php
if (isset($_POST['display'])) {

    $players = $_POST['players'];

    echo "<h3>Player Names:</h3>";

    foreach ($players as $name) {
        echo htmlspecialchars($name) . "<br>";
    }
}
?>

</body>
</html>
