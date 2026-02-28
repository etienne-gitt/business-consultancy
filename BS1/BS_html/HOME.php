<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<!-- home body css -->
<style>
    .main-body{
        margin-top: 15px;
        margin-bottom: 15px;
        border-bottom-left-radius: 15px;
        border-bottom-right-radius: 15px;
}
    
    * {
        font-family: Arial, sans-serif;
    }

    .container {
        font-family: Arial, sans-serif;
        background-color: rgba(0, 0, 0, 0.5);
        background-image: url('../BSimages/BSCeo.png');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center center;
        background-attachment: fixed;
        background-blend-mode: overlay;
        align-items: center;
        text-align: center;
        padding: 2rem;
    }

    .section-text {
        font-weight: bold;
        font-size: 30px;
        text-align: center;
        color: white;
    }

    .p {
        font-size: 15px;
    }

    .botton {
        width: 250px;
        height: 65px;
        font-size: 44px;
        background-color: #032B44;
        color: white;
        border-radius: 100px;
        cursor: pointer;
        border: none;
    }

    .container1 {
        background-color: rgb(255, 255, 255);
        text-align: left;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        margin-left: 10px;
        margin-right: 10px;
        gap: 150px;
        text-align: center;
        

        h3 {
            font-weight: bold;
            font-size: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: black;

        }

        h3 i {
            font-size: 50px;
            color: #032B44;
            color: black;
        }

        .text {
            font-size: 28px;
            color: black;

        }

        margin-bottom: 20px;
    }

    .container2 {
        background-color: #032B44;
        text-align: center;
        padding: 20px;
        border-bottom-left-radius: 15px;
        border-bottom-right-radius: 15px;


    }

    .rating-box {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-direction: column;

    }

    .container2 h2 {
        color: white;
    }


    .rating-card {
        display: flex;
        align-items: center;
        flex-direction: column;
        border-radius: 8px;
        background-color: rgb(255, 255, 255);
        padding: 20px;
        flex-basis: 100px;
        color: rgb(0, 0, 0);
        margin-bottom: 10px;
    }

    .profile {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 20px;
    }

    .profile img {
        height: 60px;
        width: 60px;
        border-radius: 50px;
        object-fit: cover;
        margin-bottom: 20px;
    }

    .client-name {
        font-weight: bold;
        color: black;
    }

    .time-ago {
        color: black;
        font-size: 3px;
    }

    .stars {
        color: gold;
        margin: 10px;
    }

    .container3 {
        background-color: #032B44;
        text-align: center;
        padding: 20px;
        display: flex;
        justify-content: space-between;

    }

    .rating-box {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-direction: column;

    }

    .container2 h2 {
        color: white;
    }


    .rating-card {
        display: flex;
        align-items: center;
        flex-direction: column;
        border-radius: 8px;
        background-color: rgb(255, 255, 255);
        padding: 20px;
        flex-basis: 100px;
        color: rgb(0, 0, 0);
        margin-bottom: 10px;
    }

    .profile {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 20px;
    }

    .profile img {
        height: 60px;
        width: 60px;
        border-radius: 50px;
        object-fit: cover;
        margin-bottom: 20px;
    }

    .client-name {
        font-weight: bold;
        color: black;
    }

    .time-ago {
        color: black;
        font-size: 3px;
    }

    .stars {
        color: gold;
        margin: 10px;
    }

    @media (max-width: 480px) {
        .container1 {
            background-color: rgb(255, 255, 255);
            text-align: left;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            margin-left: 10px;
            margin-right: 10px;
            gap: 150px;
            text-align: center;

            h3 {
                font-weight: bold;
                font-size: 40px;
                display: flex;
                flex-direction: column;
                align-items: center;

            }

            h3 i {
                font-size: 50px;
                color: #032B44;
            }

            .text {
                font-size: 28px;

            }

            margin-bottom: 20px;
        }

        .container3 {
            background-color: #032B44;
            text-align: center;
            padding: 20px;
            display: flex;
            flex-direction: row;
            justify-content: space-between;

        }

    }
</style>
<!-- header css -->
<style>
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
    <div class="main-body">
        <div class="container">
            <div class="section-text">
                <h1>Find the best solutions<br>
                    for each of your business
                </h1>
                <p>Schedule your free consultation today and<br> discover how we can help you reach your goals.</p>
                <button class="botton"><a href="..\BS_html\BSlogin.php">log in</a></button>
            </div>
        </div>

        <div class="container1">
            <div>

                <h3><i class="fas fa-briefcase"></i>
                    OUR SERVICES
                </h3>
                <p class="text">
                    we offer a range of services
                    we believe in modern approach
                    to your business challenges.
                    we can help you with all aspects of your
                    business from marketing to operations.
                </p>
            </div>
            <div class="choice">
                <h3><i class="fas fa-award"></i>Why Choose Us</h3>
                <p class="text">
                    we listen, we adapt, and we deliver solutions tailored to your unique goals.
                    team of industry veterans and forward-thinking strategists.
                    Track record of helping businesses achieve measurable growth.
                    We work alongside your team every step of the way.</p>

            </div>

        </div>
        <div class="container2">
            <h2>What Our Clients Says</h2>
            <div class="container3">
                <div class="rating-box">
                    <div class="rating-card">
                        <div class="profile">
                            <img src="..\BSimages\profile.png">
                            <div class="profile-info">
                                <p class="client-name">nkono, ceo of businesCorp</p>
                                <p class="time ago" style="color: black;"> a month ago </p>

                            </div>
                        </div>
                        <div class="stars">
                            <i class="fas fa-star fa-2xl" style="color: gold;"></i>
                            <i class="fas fa-star" style="color: gold;"></i>
                            <i class="fas fa-star" style="color: gold;"></i>
                            <i class="fas fa-star" style="color: gold;"></i>
                            <i class="fas fa-star" style="color: gold;"></i>
                        </div>
                        <p style="color: black;">this company has been a game changer for my business</p>

                    </div>

                </div>

                <div class="rating-box">
                    <div class="rating-card">
                        <div class="profile">
                            <img src="..\BSimages\profile.png">
                            <div class="profile-info">
                                <p class="client-name">precious, ceo of businesCorp</p>
                                <p class="time ago" style="color: black;"> 3 months ago </p>

                            </div>
                        </div>
                        <div class="stars">
                            <i class="fas fa-star" style="color: gold;"></i>
                            <i class="fas fa-star" style="color: gold;"></i>
                            <i class="fas fa-star" style="color: gold;"></i>
                            <i class="fas fa-star" style="color: gold;"></i>
                            <i class="fas fa-star" style="color: gold;"></i>
                        </div>
                        <p style="color: black;">this company has been a game changer for my business</p>

                    </div>

                </div>

            </div>
        </div>
    </div>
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