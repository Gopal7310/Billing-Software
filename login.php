<?php
session_start();
include "includes/db.php";

// अगर पहले से login है
if(isset($_SESSION['admin_id'])){
    header("Location: dashboard.php");
    exit;
}

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    $sql = "SELECT * FROM admin WHERE email='$email' LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if(!$result){
        die("SQL Error : ".mysqli_error($conn));
    }

    if(mysqli_num_rows($result) > 0){

        $admin = mysqli_fetch_assoc($result);

        // Plain Text Password Check
        if($password == $admin['password']){

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];

            header("Location: dashboard.php");
            exit;

        }else{

            $error = "Invalid Password";

        }

    }else{

        $error = "Invalid Email";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Admin Login</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{

font-family:Arial, sans-serif;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;

}

.login-box{

width:380px;
background:#fff;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,.2);

}

.login-box h2{

text-align:center;
margin-bottom:20px;

}

input{

width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:5px;
font-size:15px;

}

button{

width:100%;
padding:12px;
background:#007bff;
color:#fff;
border:none;
border-radius:5px;
cursor:pointer;
font-size:16px;

}

button:hover{

background:#0056b3;

}

.error{

background:#ffdede;
color:red;
padding:10px;
margin-bottom:15px;
border-radius:5px;
text-align:center;

}

</style>

</head>

<body>

<div class="login-box">

<h2>Admin Login</h2>

<?php
if($error!=""){
    echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit" name="login">
Login
</button>

</form>

</div>

</body>
</html>