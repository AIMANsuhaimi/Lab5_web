<!DOCTYPE html>
<html>
<head>
    <title>Display PHP Variables</title>
</head>
<body>

<?php
$name = "Ali Ahmad";
$matric = "CI250123";
$programme = "Bachelor of Information Technology";
$year = 1;
?>

<table border="1">
    <tr>
        <td>Name</td>
        <td><?= $name ?></td>
    </tr>
    <tr>
        <td>Matric Number</td>
        <td><?= $matric ?></td>
    </tr>
    <tr>
        <td>Programme</td>
        <td><?= $programme ?></td>
    </tr>
    <tr>
        <td>Year of Study</td>
        <td><?= $year ?></td>
    </tr>
</table>

</body>
</html>