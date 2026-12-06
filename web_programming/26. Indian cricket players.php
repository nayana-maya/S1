
<!DOCTYPE html>
<html>
<head>
    <title>Indian Cricket Players</title>
</head>
<body>

<h2>Indian Cricket Players</h2>

<form method="POST">

    Enter Number of Players:
    <input type="number" name="n" min="1" required>
    <input type="submit" name="submit" value="Submit">

</form>

<?php

if (isset($_POST['submit'])) {

    $n = $_POST['n'];

    echo "<h3>Enter the Names of $n Players</h3>";

    echo "<form method='POST'>";

    echo "<input type='hidden' name='n' value='$n'>";

    for ($i = 1; $i <= $n; $i++) {
        echo "Player $i: ";
        echo "<input type='text' name='players[]' required><br><br>";
    }

    echo "<input type='submit' name='display' value='Display Players'>";

    echo "</form>";
}

if (isset($_POST['display'])) {

    $players = $_POST['players'];

    echo "<h2>List of Indian Cricket Players</h2>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><th>Sl.No</th><th>Player Name</th></tr>";

    foreach ($players as $key => $name) {
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td>" . htmlspecialchars($name) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}

?>

</body>
</html>
