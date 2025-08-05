<?php
$db_host = "localhost";
$db_name = "user_information"; // ✅ Replace with your DB name
$db_user = "root";
$db_pass = ""; // ✅ Set this to your actual password if there is one

try {
 $dsn = "mysql:host=localhost;dbname=your_db;charset=utf8";

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database Connection Successful.";
} catch (PDOException $e) {
    echo "Connection Failed: " . $e->getMessage();
}
?>
