<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    if ($name == "") {
        echo "Enter name!";
    } else {
        echo "Hello " . $name;
    }
}
?>

<form method="post">
<input type="text" name="name">
<input type="submit">
</form>