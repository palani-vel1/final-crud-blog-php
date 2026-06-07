<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validation
    if(empty($username) || empty($password)){

        $message = "Please fill all fields!";

    } else {

        // Prepared statement
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows > 0){

            $user = $result->fetch_assoc();

            // Verify password
            if(password_verify($password, $user['password'])){

                $_SESSION['username'] = $user['username'];

                $_SESSION['role'] = $user['role'];

                // Redirect to dashboard
                header("Location: dashboard.php");
                exit();

            } else {

                $message = "❌ Incorrect Password!";
            }

        } else {

            $message = "❌ User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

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
    background:linear-gradient(135deg,#141e30,#243b55);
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
    color:#ff6b6b;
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
    background:#7f5af0;
    color:white;
    font-size:18px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    opacity:0.9;
}

.register-link{
    text-align:center;
    margin-top:20px;
}

.register-link a{
    color:#7f5af0;
    text-decoration:none;
}

.register-link a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="container">

    <h1>🔐 Login</h1>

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
               minlength="3">

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required
               minlength="6">

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <div class="register-link">
        Don't have an account?
        <a href="register.php">Register</a>
    </div>

</div>

</body>

</html>