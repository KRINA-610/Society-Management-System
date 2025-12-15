<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
    body{
        .contact {
        position: relative;
        min-height: 100vh;
        padding: 50px 100px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        background-size: cover;
    }
    
    .contact .content {
        max-width: 800px;
        text-align: center;
        margin-top: 0px;
    }
    
    .contact .content h1 {
        font-size: 36px;
        font-weight: 900;
        color: rgb(110, 83, 33);
        margin-top: -100px;
        size: 10px 20px;
    }
    
    .contact .content p {
        font-size: 36px;
        font-weight: 500;
        color: #fff;
    }
    
    .container {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .container .contactInfo {
        width: 50%;
        display: flex;
        flex-direction: column;
    }
    
    .container .contactInfo .box {
        position: relative;
        padding: 20px 0;
        display: flex;
        margin-left: 200px;
        margin-top: -5px;
    }
    
    .container .contactInfo .box .icon {
        min-width: 60px;
        height: 60px;
        background:  rgb(26, 103, 16);
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        font-size: 22px;
    }
    
    .container .contactInfo .box .text {
        display: flex;
        margin-left: 20px;
        font-size: 16px;
        margin-top: 5px;
        flex-direction: column;
        font-weight: 300;
    }
    
    .container .contactInfo .box .text h3 {
        font-weight: 600;
        color: white;
    }
    
    .container .contactInfo .box .text p {
        font-weight: 600;
        color:  #ae0b2f;
    }
    
    .contactForm {
        width: 40%;
        padding: 40px;
        background: #fff;
        border-radius: 10px;
        margin-left: 350px;
    }
    
    .contactForm h2 {
        font-size: 30px;
        color:  #ae0b2f;
        font-weight: 700;
    }
    
    .contactForm .inputBox {
        position: relative;
        width: 100%;
        margin-top: 10px;
    }
    
    .contactForm .inputBox input,
    .contactForm .inputBox textarea {
        width: 100%;
        padding: 5px 0;
        font-size: 16px;
        margin: 10px 0;
        border: none;
        border-bottom: 2px solid #333;
        outline: none;
        resize: none;
    }
    
    .contactForm .inputBox span {
        position: absolute;
        left: 0;
        padding: 10px 0;
        font-size: 16px;
        margin: 10px 0;
        pointer-events: none;
        transition: 0.5s;
        color: #ae0b2f;
    }
    
    
    .contactForm .inputBox input:focus~span,
    .contactForm .inputBox input:valid~span {
        color: #e91e63;
        font-size: 12px;
        transform: translateY(-20px);
    }
    
    .contactForm .inputBox textarea:focus~span,
    .contactForm .inputBox textarea:valid~span {
        color: #e91e63;
        font-size: 12px;
        transform: translateY(-20px);
    }
    
    .contactForm .inputBox input[type="submit"] {
        width: 100px;
        background:  rgb(26, 103, 16);
        color: #fff;
        border: none;
        cursor: pointer;
        padding: 10px;
        font-size: 20px;
    }
   
    }
    </style>
</head>
<body>
<div id="contact" class="contact" style="display: none;">
            <center>
                <h1 style="color:  #ae0b2f;"><b>CONTACT US</b></h1>
            </center>
            <div class="content">

            </div>
            <div class="container">

                <div class="contactInfo">
                    <!-- <h1><b>CONTACT US</b></h1> -->
                    <div class="box">
                        <div class="icon"><i class="fas fa-map-marker" aria-hidden="true"></i></div>
                        <div class="text">
                            <h3>Address</h3>
                            <p>India<br></p>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon"><i class="fas fa-phone-alt" aria-hidden="true"></i></div>
                        <div class="text">
                            <h3>Tel.</h3>
                            <p>+91 8976312430</p>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                        <div class="text">
                            <h3>Email</h3>
                            <p>communityglobal@gmail.com</p>
                        </div>
                    </div>
                </div>
                <div class="contactForm">
                    <form>
                        <h2>Send Message</h2>
                        <div class="inputBox">
                            <input type="text" name="" required="required">
                            <span>Full Name</span>

                        </div>
                        <div class="inputBox">
                            <input type="text" name="" required="required">
                            <span>Email</span>
                        </div>
                        <div class="inputBox">
                            <textarea required="required"></textarea>
                            <span>Type your Message...</span>
                        </div>
                        <div class="inputBox">
                            <input type="submit" name="" value="Submit">
                            <span><button class="btn" style="
                                width: 150px;
                                background:  rgb(26, 103, 16);
                                color: #fff;
                                border: none;
                                cursor: pointer;
                                padding: 10px;
                                font-size: 18px;
                                margin:10px 0px 0px 150px;
                            "><a href="page.php" style="
                        text-decoration: none;
                        color: #fff;">Go To Home</a></button></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>