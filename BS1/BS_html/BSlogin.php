<!DOCTYPE html>
<html lang="en">
<?php
require 'db_connect.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST["password"] ?? '';
    $email = $_POST["email"] ?? '';

    
    $stmt1 = $connect->prepare("SELECT * FROM admin_users WHERE email=?");
    $stmt1->bind_param("ss", $email, $password);
    $stmt1->execute();
    $lecturer = $stmt1->get_result()->fetch_assoc();

    $stmt2 = $connect->prepare("SELECT * FROM users WHERE email =?");
    $stmt2->bind_param("s", $email);
    $stmt2->execute();
    $student = $stmt2->get_result()->fetch_assoc();

    if ($lecturer && password_verify($password, $lecturer['password'])) {
        
        $_SESSION['email'] = $lecturer['email'];
        header("location: BSadmin-dashboard.php");
    } elseif ($student && password_verify($password, $student['password'])) {
        $_SESSION['email'] = $student['email'];
        header("location: BSuserdashboard.php");
    } else {
        echo "invalid email or password";
    }
    echo" email entered: $email";
    if ($lecturer) {
        echo"lecturer found. <br>";
        echo"password verify result: ". (password_verify($password, $lecturer["password"]) ? 'true': 'false');
    }elseif ($student) {
        echo"studentb ffoound. <br>";
    }else{
        echo "no user found";
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Stylesheet" href="style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>sign in </title>
</head>
<!-- body css -->
<style>
    .welcome {
        font-style: italic;
        font-weight: bolder;
        font-size: 72px;
        color: black;
    }

    section {
        margin-top: 10px;
        margin-left: 50px;
        margin-right: 50px;
        margin-bottom: 50px;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .tag {
        font-style: italic;
        font-size: 20px;
        margin-top: 0%;
        color: #032B44;
    }

    .broad {
        text-align: center;
    }

    .log {
        display: inline-block;
        margin-top: -100px;

        input {
            margin-bottom: 25px;
            color: black;
            width: 518px;
            height: 62px;
            border-radius: 15px;
            border: 1px solid black;
        }

        label {
            font-size: 20px;
            color: #032B44;
        }
    }

    .ifot div button {
        border: none;
        width: 20px;
        height: 20px;
        border: 1px solid black;
        margin-right: 4px;
        border-radius: 30px;
    }

    .ifot {
        display: flex;
        align-items: center;
        margin-top: -30px;
    }

    .forget {
        margin-left: 270px;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .checkbox {
        cursor: pointer;
    }

    .div {
        display: flex;
        align-items: center;
    }

    .button:hover {
        background-color: #032B44;
        cursor: pointer;
    }

    .login-button {
        border: none;
        width: 518px;
        text-align: center;
        height: 64px;
        color: white;
        border-radius: 15px;
        background-color: #032B44;
        cursor: pointer;

        a {
            text-decoration: none;
            color: white;
            font-size: 32px;
        }
    }

    .gnt {
        width: 200px;
        border: 1px solid;
        height: 30px;
        cursor: pointer;
    }

    .tag {
        color: blue;
    }

    .gn {
        width: 200px;
        border: 1px solid;
        height: 30px;
        margin-left: 50px;
        cursor: pointer;
    }

    .gn:hover {
        background-color: #032B44;
        color: white;
    }

    .gnt:hover {
        background-color: #032B44;
        color: white;
    }

    .pic {
        background-color: #032B44;
        width: 670px;
        height: 600px;
        border-radius: 100px;
        border-radius: 15px;
        border-image: inherit;
        background-image: url(./apple.jpg);
        background-size: cover;
    }

    .forget {
        color: blue;
    }

    @media (max-width: 480px) {
        section {
            margin-top: 100px;
            margin-left: 50px;
            margin-right: 50px;
            margin-bottom: 50px;
            display: flex;
            flex-direction: column-reverse;
            justify-content: space-around;
            align-items: center;
        }

    }
</style>
<!-- header css -->
<style>
    * {
        color: black;
        font-family: Arial, sans-serif;

    }

    .logo {
        background-image: url(../header/image/logo.jpg);
        width: 59px;
        height: 59px;
        background-size: cover;
    }

    .top-bar {
        width: 100%;
        height: 86px;
        display: none;
        background-color: rgba(0, 123, 224, 0.17);
        border-radius: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;

    }

    .left {
        display: flex;
        flex-direction: row;
        align-items: center;
        margin-left: 30px;

        .logo_name {
            margin-left: 5px;
            font-weight: bold;
        }
    }

    .right {
        margin-right: 50px;
        display: flex;
        flex-direction: row;
        align-items: center;

        a {
            margin-right: 15px;
            text-decoration: none;
            color: black;
            font-weight: bold;
            font-size: 24px;
        }
       
    }
</style>
<!-- footer css -->
<style>
    * {
        color: white;
    }

    footer {
        width: cover;
        height: 314;
        padding-left: 95px;
        padding-right: 95px;
        padding-bottom: 56px;
        padding-top: 56px;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        background-color: black;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;

        .detail_footer {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
    }

    .get-to {
        margin-left: 265px;

        .social-medai {
            display: flex;
            flex-direction: row;
            align-items: center;
            margin-top: 25px;

            a {
                margin-right: 30px;
            }
        }
    }
</style>

<body>
    <header>

        <div class="top-bar">
            <div class="left">
                <p class="logo_name">Business <br> consultancy</p>
            </div>
            <div class="right">
                <a href="..\BS_html\HOME.php">Home</a>
                <a href="#">About-us</a>
                <a href="..\BS_html\BSservice.php">Service</a>
                <a href="..\BS_html\BScontact.php">Contact</a>

            </div>
        </div>


    </header>
    <section>
        <div>
            <form  method="post">
                <h1 class="welcome">Hi,<br>Welcome Back<p class="tag">Put the required info to login</p><br></h1>

                <div class="log">
                    <label for="email">Email</label><br>
                    <input type="email" id="email" name="email" required><br>
                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="ifot">
                    <div>
                        <label style="color: black;">
                            <input type="checkbox">Remember me
                        </label>
                    </div>
                    <p class="forget">forget password?</p>
                </div>
                <button class="login-button" type="submit" value="login"><!--<a href="..\BS_html\BSuserdashboard.php">-->login</button>
                    </form>
                <div class="broad">
                    <p style="color: black;">or login with</p>
                    <div style="margin-top: -5px;">
                      <a href="https://accounts.google.com/v3/signin/accountchooser?service=mail&flowName=GlifWebSignIn&flowEntry=AccountChooser&dsh=S-704033830%3A1755602245210535"><button class="gnt"><i class="fa-brands fa-google" style="color: #000000;"></i>Google</button></a>  
                      <a href="https://account.apple.com/"><button class="gn"><i class="fa-brands fa-apple"
                                style="color: #000000;"></i>Apple</button><br><br></a>
                    </div>
                    <p style="color: black;">don't have an account. <a style="color: black;"
                            href="..\BS_html\choice.php">sign-up</a></p>
                </div>
        </div>
        <div class="pic"></div>

    </section>
</body>

<footer>
    <div>
        <img src="..\BSimages\BSlogo.jpg" alt="logo" width="116" height="116">
        <p style=" font-size: 24px; font-weight: bold;">2025 design by ppef team<br>Security privacy/policies </p>
    </div>
    <div class="detail_footer">
        <div class="quick-menu">
            <p style=" font-size: 24px; font-weight: bolder; opacity: 0.71;">Quick menu</p>
            <ul style=" list-style: none;">
                <li><a style=" font-size: 24px; font-weight: bold; text-decoration: none; color: white;"
                        href="#">log-in</a></li>
                <li><a style=" font-size: 24px; font-weight: bold; text-decoration: none; color: white;"
                        href="#">sign-in</a></li>
                <li><a style=" font-size: 24px; font-weight: bold; text-decoration: none; color: white;"
                        href="#">home</a></li>
                <li><a style=" font-size: 24px; font-weight: bold; text-decoration: none; color: white;"
                        href="#">contact-us</a></li>
                <li><a style=" font-size: 24px; font-weight: bold; text-decoration: none; color: white;"
                        href="#">about-us</a></li>
            </ul>
        </div>
        <div class="get-to">
            <p style=" font-size: 24px; font-weight: bolder; opacity: 0.71;">Get to us</p>
            <a style="font-size: 24px; font-weight: bold;" href="mailto:tekogmanain@gmail.com">tekogmanain@gmail.com</a>
            <div class="social-medai">
                <a href="https://linkedin.com">
                    <i class="fa-brands fa-square-linkedin fa-2xl" style="color: #ffffff;"></i>
                </a>
                <a href="https://x.com">
                    <i class="fa-brands fa-x-twitter fa-2xl" style="color: #ffffff;"></i>
                </a>
                <a href="https://instagram.com">
                    <i class="fa-brands fa-square-instagram fa-2xl" style="color: #ffffff;"></i>
                </a>
                <a href="https://youtube.com">
                    <i class="fa-brands fa-youtube fa-2xl" style="color: #ffffff;"></i>
                </a>
            </div>
        </div>
    </div>
</footer>

</html>