<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = htmlspecialchars($_POST['firstName']);
    $lastName = htmlspecialchars($_POST['lastName']);
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['pwd'], PASSWORD_DEFAULT);
    $carModel = htmlspecialchars($_POST['carModel']);
    $year = htmlspecialchars($_POST['year']);
    $idNumber = htmlspecialchars($_POST['idNumber']);
    $phoneNumber = htmlspecialchars($_POST['phoneumber']);
    $subscription = htmlspecialchars($_POST['subscription']);


    echo "<h2>Registration Successful!</h2>";
    echo "<p>Welcome, Your account has been created.</p>";
    echo "<br>";
    echo $firstName;
    echo "<br>";
    echo $lastName;
    echo "<br>";
    echo $username;
    echo "<br>";
    echo $carModel;
    echo "<br>";
    echo $phoneNumber;
    echo "<br>";
    echo  $subscription;

    header("location:../login.html");
} else{
     header("location:../login.html");
}
?>