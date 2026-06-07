<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validation
    if(empty($username) || empty($password)){

        $message = "Please fill all fields!";

    }
    elseif(strlen($password) < 6){

        $message = "Password must be at least 6 characters!";

    }
    else{

        // Hash Password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Default role
        $role = "user";

        // Prepared Statement
        $stmt = $conn->prepare("INSERT INTO users(username, password, role) VALUES (?, ?, ?)");

        $stmt->bind_param("sss", $username, $hashed_password, $role);

        if($stmt->execute()){

            $message = "✅ Registration Successful! Redirecting to Login...";

            // Redirect after 2 seconds
            echo "
            <script>
                setTimeout(function(){
                    window.location.href='login.php';
                },2000);
            </script>
            ";

        } else {

            $message = "❌ Username already exists!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
}

.container{
    width:400px;
    padding:40px;
    border-radius:20px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    color:white;
}

h1{
    text-align:center;
    margin-bottom:25px;
}

.message{
    text-align:center;
    margin-bottom:15px;
    color:#00ffb3;
}

input{
    width:100%;
    padding:14px;
    margin:12px 0;
    border:none;
    border-radius:10px;
    outline:none;
    font-size:16px;
}

button{
    width:100%;
    padding:14px;
    margin-top:10px;
    border:none;
    border-radius:10px;
    background:#00c6ff;
    color:white;
    font-size:18px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    opacity:0.9;
}

.login-link{
    text-align:center;
    margin-top:20px;
}

.login-link a{
    color:#00c6ff;
    text-decoration:none;
}

.login-link a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="container">

    <h1> Create Account</h1>

    <?php
    if($message != ""){
        echo "<div class='message'>$message</div>";
    }
    ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Enter Username"
               required
               minlength="3"
               maxlength="20">

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required
               minlength="6"
               maxlength="20">

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

</body>

</html>
