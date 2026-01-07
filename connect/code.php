<?php
$students = 


$host='localhost';
$user_name='root';
$password='';
$db_name='project';

try {
    $code=mysqli_connect($host,$user_name,$password,$db_name);
     $conn = new PDO(
        "mysql:host=$host;dbname=$db_name;charset=utf8",
        $user_name,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $sql = "SELECT * FROM students";
    $stmt = $conn->prepare($sql);
    $stmt->execute();


    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);


} catch (Exception $e) {
    echo $e;
}

?>

