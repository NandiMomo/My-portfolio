<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include("first page.php");
?>

 <form >
        <h2>Employer's form</h2>
        <br>
        <div>
            <label>Full name</label><br>
            <input type="text" required name="fullname">
        </div><br>
        <div>
            <label>Email</label><br>
            <input type="email" required name="email">
        </div><br>
        <div>
         <label>Position offering</label><br>
         <input type="text" required name="age">
        </div><br>
        <div>
            <label>Job description</label><br>
            <input type="text" required name="password">
        </div><br><br><br>
        <div>
            <input type="submit" style="background-color: rgb(250, 250, 249); color: rgb(49, 47, 47); height: 35px; width: 250px;">
        </div>
    </form>
</body>
</html>