<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>WELCOME TO DATABASE</h1>
    <p>
        <?php
            $servername = "db";
            $username = "user";
            $password = "admin";
            $dbname = "db";

            $connection = new mysqli($servername, $username, $password, $dbname);
            if ($connection->connect_error) {
                die("Connection failed: " . $connection->connect_error);
            }
            echo "Connected successfully to the database.";
        ?>
    </p>
</body>
</html>