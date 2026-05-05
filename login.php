<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_data";

$conn=mysqli_connect($servername,$username,$password,$dbname);

if (!$conn) {
    die("Connection failed: ".mysqli_connect_error);
}


if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $email = $_POST["email"]??'';
    $mobileno = $_POST["mobileno"]??'';

    if (!empty($email) && !empty($mobileno)) {

        $sql = "INSERT INTO log (Email, MobileNo) VALUES ('$email', '$mobileno')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Login Successful');
                  </script>";
                  localStorage.setItem("isLoggedIn", "true");
        } else {
            echo "Error: " . mysqli_error($conn);
        }

    } else {
        echo "<script>alert('Please fill all fields');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Rental Website</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    $("button").click(function(e){
        e.preventDefault(); // Stop the page from refreshing

        // 1. Grab the values from the inputs
        var email = $("input[name='email']").val();
        var mobile = $("input[name='mobileno']").val();

        // 2. Validation Check: If either is empty, show error and STOP
        if (email == "" || mobile == "") {
            alert("Error: Please enter both Email and Mobile Number");
            return false; // This prevents the code below from running
        }

        // 3. If validation passes, run the AJAX
        $.post("login.php", $("form").serialize(), function(data){
            localStorage.setItem("isLoggedIn", "true");
            alert("Login Successfully");
            window.location.href="details.html";
        });
    });
});

</script>
</head>

<style>
body {
    background-image:url("backimg3.jpg");
    font-family: Arial;
}

.head {
    text-align: center;
    font-size: 40px;
    margin-top: 80px;
    color:white;
    font-family: sans-serif;
}


.lbox {
    background-color: white;
    width: 300px; 
    height:250px;/* smaller box */
    padding:40px;
    margin:auto;
    border-radius: 10px;
    font-family: verdana,sans-serif;
    font-size:20px;

}

input[type=text] {
    width: 90%; 
    height:20px;/* smaller input */
    padding: 8px;
    margin: 8px 0;
    border: 1px solid black;
    border-radius: 4px;
    font-size: 14px;
}

button {
    width: 60%;
    padding: 10px;
    background-color: green;
    color: white;
    border: none;
    border-radius: 5px;
    margin-top: 10px;

}
}
</style>
</head>

<body>

<div class="head"><b>House Rental Website</b></div>

<div class="lbox">
    <div class="button">
    <form id="loginForm" method="POST">
        <label>Email:</label>
        <input type="text" name="email" placeholder="abc@gmail.com"><br><br>

        <label>Mobile No:</label>
        <input type="text"  name="mobileno" placeholder="8674940302">
        
        <center><button>Login</button></center>
    </form>
</div>
    
</div>

</body>
</html>