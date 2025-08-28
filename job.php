<php
include("connect.php");
$username = $_GET["fullname"];
$email = $_GET["email"];
$age = $_GET["age"];
$password = $_GET["password"];

$sql = "INSERT INTO users(fullname, email, age, password)
VALUES('$username', '$email', '$age', '$password')";

$result = mysqli_query($conn, $sql);
if($result){
    echo "inserted successfully";
}else{
    die("Failed to insert".mysqli_error($conn));
}

?> 