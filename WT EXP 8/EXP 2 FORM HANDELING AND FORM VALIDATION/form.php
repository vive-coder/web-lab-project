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

<h2>Form Handling</h2>
<h2>Form Validation</h2>

<form method="post">
    <input type="text" name="name">
    <input type="submit">
</form>