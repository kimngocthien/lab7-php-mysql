<!DOCTYPE html> <html> <head>
    <meta charset="UTF-8">
    <title>Lab 7</title> </head> <body>
    <h1>Lab 7 - PHP và MySQL</h1>
    <?php
    $conn = new mysqli("localhost", "lab7_user", "Lab7@123456", "lab7_db");
    if ($conn->connect_error) {
        die("Ket noi MySQL that bai: " . $conn->connect_error);
    }
    echo "<h2>Ket noi MySQL thanh cong!</h2>";
    $conn->set_charset("utf8mb4");
    $conn->close();
    ?> </body>
</html>
