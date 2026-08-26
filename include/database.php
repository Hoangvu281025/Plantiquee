<!-- <?php
    $drive = "mysql:host=localhost;dbname=db_plantiquee";
    $username = "root";
    $pass = "";

    $conn = new PDO($drive,$username,$pass);

    try {
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo"ket noi thanh cong";
    } catch (PDOException $e) {
        echo"loi ket noi".$e -> getMessage();
    }

?> -->

<?php
$host = "mysql-2144b95c-phamhoangvu7373-afd0.a.aivencloud.com";
$port = "26757"; 
$dbname = "defaultdb";
$username = "avnadmin";
$password = "AVNS_UkX3tq80W07cxbjbaO8"; 

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

try {
    $conn = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
    ]);
    echo "Ket noi thanh cong!";
} catch (PDOException $e) {
    die("Loi ket noi: " . $e->getMessage());
}
?>