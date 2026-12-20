<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konekesi Database MySQL</title>
</head>
<body>
    <?php
    $conn=mysqli_connect ("localhost", "root", "", "test");
    if ($conn) {
        echo "OK";
    } else {
        echo "Server not connected";
    }
    ?>
</body>
</html>