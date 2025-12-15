<?php 
  
  session_start();
  
$_SESSION['user_email'] = 'pdhruvi2005@gmail.com'; // TEMPORARY for testing

  

    include("db.php");

    if($_SERVER['REQUEST_METHOD'] == "POST")
    {
        $email = $_POST["email"];
        $password = $_POST["password"];

        if(!empty($email) && !empty($password) && !is_numeric($email))
        {
            $query = "SELECT * FROM register_form WHERE email = '$email' LIMIT 1";
            $result = mysqli_query($con, $query);

            if($result)
            {
                if(mysqli_num_rows($result) > 0)
                {
                    $user_data = mysqli_fetch_assoc($result);

                    if($user_data['password'] == $password)
{
    $_SESSION['user_id'] = $user_data['id'];  // Or use 'email' or 'name'
    $_SESSION['user_email'] = $user_data['email'];
    $_SESSION['role'] = $user_data['role'];

    // Redirect based on the user's role
    if($user_data['role'] == 'admin')
    {
        header("Location: admin_dashboard.php");
        die;
    }
    elseif($user_data['role'] == 'user')
    {
        header("Location: user_dashboard.php");
        die;
    }
    elseif($user_data['role'] == 'watchman')
    {
        header("Location: watchman_dashboard.php");
        die;
    }
    else
    {
        echo "<script type='text/javascript'> alert('Invalid role assigned. Please contact admin.')</script>";
    }
}
                }
            }
        }
        else
        {
            echo "<script type='text/javascript'> alert('Wrong username or password')</script>";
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
        body {
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
            overflow: hidden;
            font-family: Arial, sans-serif;
           
        }

        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #594c4f, #584c54);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            /* Align items to the left */
            justify-content: flex-start;
            /* Align items to the top */
            color: white;
            position: relative;
            overflow: hidden;
            padding: 20px;
            /* Added padding for spacing */
            animation: slideIn 1s forwards;
            background: url('../images/register_image.jpg') no-repeat center center/cover;

        }

        @keyframes shine {
            0% {
                background-position: -200%;
            }

            100% {
                background-position: 200%;
            }
        }

        .logo,
        .slogan {
            background: linear-gradient(270deg,rgb(11, 11, 11), #ffffff,rgb(14, 14, 14));
            background-size: 200%;
            -webkit-background-clip:text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s infinite linear;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.2;
            z-index: 1;
        }

        .logo {
            font-size: 64px;
            font-weight: bold;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
            z-index: 2;
            margin-bottom: 20px;
        }

        .slogan {
            font-size: 24px;
            text-align: left;
            /* Align text to the left */
            z-index: 2;
            margin-bottom: 30px;
            animation: fadeIn 2s forwards;
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
            }

            to {
                transform: translateX(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .back {
            top: 20px;
            right: 20px;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
            color: white;
            transition: 0.4s ease;
            position: fixed;
            padding: 7px;
            z-index: 999;
        }

        .back a {
            text-decoration: none;
            color: black;
            font-weight: bold;
        }

        #login-container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            padding: 20px;
            width: 300px;
            z-index: 999;
            backdrop-filter: blur(10px);
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5);
            padding: 20px;
            width: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .login-container:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }

        .login-container h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #ae0b2f;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: calc(100% - 40px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }

        .login-container input[type="text"]:focus,
        .login-container input[type="password"]:focus {
            border-color: #ae0b2f;
            outline: none;
            box-shadow: 0 0 5px rgba(174, 11, 47, 0.5);
        }

        .sign {
            font-size: 16px;
            color: #ae0b2f;
        }

        .login-container input[type="submit"] {
            width: calc(100% - 40px);
            padding: 10px;
            background-color: #ae0b2f;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .login-container input[type="submit"]:hover {
            background-color: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .create {
            text-align: center;
            margin-top: 15px;
            color: white;
        }

        .create a {
            color: #ae0b2f;
            text-decoration: none;
        }

        .create a:hover {
            text-decoration: underline;
        }
        .form-content form .pass-link a, .form-content form .signup-link a{
  color: #053e6d;
  text-decoration: none;
  font-family: Verdana, Geneva, Tahoma, sans-serif;
  font-style: oblique;
}
.form-content form .pass-link a:hover, .form-content form .signup-link a:hover{
  text-decoration: underline;
}
.form-content form .pass-link{
  margin-top: 20px;
}
    
    </style>
   
</head>

<body>

    <div class="left-panel">
        <div class="logo">Community Global</div>
        <div class="slogan">Manage Your Community Effortlessly</div>
    </div>
    <button class="back"><a href="page.php">Back</a></button>
    <div id="login-container" class="login-container" align="center">
        <div class="bod">
            <h2>Login</h2>
            <form method="POST" onsubmit="handleLogin(event)">
                <input type="text" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <div class="pass-link">
                <a href="forget_password.php">Forgot password?</a></div>
                <br><br>
                <input type="submit" value="Login">
                <br><br>
                <div class="create">
                    <span>Don't have an account?</span><br>
                    <span><a href="register.php" class="sign">Sign up</a> here</span>
                </div>
                <br>
            </form>
        </div>
    </div>
</body>

</html>