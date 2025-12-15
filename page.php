<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
  <style>
    body{
    }
    /* Dropdown container */
.dropdown-parent {
    position: relative;
    display: inline-block;
    font-family: 'Segoe UI', sans-serif;
}

/* Dropdown menu */
.dropdown-menu {
    display: none;
    position: absolute;
    background-color: #fff;
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    border-radius: 8px;
    padding: 10px 0;
    margin-top: 8px;
    min-width: 220px;
    z-index: 1000;
    animation: fadeIn 0.3s ease-in-out;
}

/* Menu items */
.dropdown-menu li {
    list-style: none;
}

.dropdown-menu li a {
    padding: 12px 20px;
    display: block;
    color: #333;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s, color 0.3s;
}

.dropdown-menu li a:hover {
    background-color: #f0f0f0;
    color: #007BFF;
}

/* Show on hover */
.dropdown-parent:hover .dropdown-menu {
    display: block;
}

/* Smooth appearance */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

   .service-container {
        width: 100%;
        max-width: 600px; /* Adjust as needed */
        margin: 20px auto; /* Center the container */
        padding: 15px;
        background-color: #f9f9f9; /* Light background */
        border: 1px solid #ccc; /* Light border */
        border-radius: 8px; /* Rounded corners */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
    }
    
    .dropdown {
        list-style-type: none; /* Remove bullet points */
        padding: 0; /* Remove padding */
        margin: 0; /* Remove margin */
    }
    
    .dropdown li {
        margin: 10px 0; /* Space between items */
    }
    
    .dropdown a {
        text-decoration: none; /* Remove underline */
        color: #007BFF; /* Link color */
        font-weight: bold; /* Bold text */
        padding: 10px;
        display: block; /* Make links block elements */
        transition: background-color 0.3s; /* Smooth background transition */
    }
    
    .dropdown a:hover {
        background-color: #e9ecef; /* Light hover effect */
        border-radius: 4px; /* Rounded corners on hover */
    }
    
    
    .right {
        position: fixed;
        top: 50px;
        right: 55px;
    }
    /* /* .right {
        display: inline-block;
        padding: 12px 28px;
        margin-top: 20px;
        background: linear-gradient(135deg, #ff7e5f, #feb47b); /* Gradient colors */
        /* color: white;
        font-size: 18px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        border-radius: 30px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2); */
        /* transition: all 0.3s ease; */ 
    /* } */ 
    
    /* Hover Effect */
    .right:hover {
        background: linear-gradient(135deg, #feb47b, #ff7e5f); /* Reverse gradient colors */
        box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.3);
        transform: translateY(-3px);
    }
    
    button {
        background-color: rgb(50, 43, 43);
        color: white;
        padding: 7px;
        border-radius: 5px;
    }
    
    button:hover {
        cursor: pointer;
    }
    
    .left {
        position: fixed;
        top: 20px;
        left: 12px;
        padding: 0px;
    }
    
    .mid {
        position: fixed;
        top: 50px;
        left: 50%;
        transform: translateX(-50%);
    }
    
    .mid ul {
        margin: 0;
        padding: 0;
        list-style: none;
        font-size: 20px;
    }
    
    .mid ul li {
        display: inline-block;
        margin-right: 20px;
    
    }
    
    .mid ul li a {
        color: black;
        text-decoration: none;
        padding: 10px;
    }
    
    .mid ul li a:hover {
        cursor: pointer;
        background-color: rgba(17, 16, 16, 0.1);
        border-radius: 10px;
    }
    
    .left p {
        font-family: fantasy;
        font-size: 30px;
        color: black;
    }
    
    #login-container.show {
        display: block;
    }
    
    #login-container {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: transparent;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        width: 300px;
        z-index: 999;
    }
    
    
    
    .login-container {
        background-color: transparent;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        padding: 20px;
        width: 300px;
        display: none;
        justify-content: center;
        align-items: center;
        /* Hidden by default */
    }
    
    .login-container.show {
        display: block;
        /* Show when toggled */
        -webkit-animation: animatezoom 0.136s;
        animation: animatezoom 0.136s;
    }
    
    .login-container h2 {
        margin-bottom: 20px;
        text-align: center;
    }
    
    .login-container input[type="text"],
    .login-container input[type="password"] {
        width: calc(100% - 40px);
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    
    .login-container input[type="submit"] {
        width: calc(100% - 40px);
        padding: 10px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    
    .login-container input[type="submit"]:hover {
        background-color: #45a049;
    }
    
    .create {
        font-size: 15px;
        margin-bottom: 10px;
    }
    
    .create a {
        text-decoration: none;
        color: #73bd76
    }
    
    .admin {
        padding: 37px;
        font-size: 27px;
    }
    
    #home {
        display: inline-block;
        margin: 150px;
        color: #ae0b2f;
    }
    
    .rent {
        font-size: 37px;
    }
    
    .dream {
        font-size: 50px;
        text-decoration: solid;
        color: rgb(26, 103, 16);
    }
    
    .lines {
        font-size: 27px;
    }
    
    #services {
    
        margin: 120px;
    }
    
    #about {
    
        margin: 120px;
    }
    
    @keyframes animatezoom {
        from {
            transform: scale(0)
        }
    
        to {
            transform: scale(0)
        }
    }
    
    #navi {
        display: block;
        border: 2px solid rgb(17, 16, 16);
    }
    
    .sign {
        font-size: 20px;
    }
    
    #contact {
    
        height: 75%;
        background-color: white;
    
        margin-top: 50px;
    }
    
    .co {
        border: 2px solid violet;
        display: inline;
    }
    
    footer {
        background-color: #333;
        /* Change the background color */
        color: #fff;
        /* Change the text color */
        padding: 20px;
        /* Add padding for spacing */
        text-align: center;
        /* Align text to the center */
        position: fixed;
        /* Fixed positioning at the bottom */
        left: 0;
        bottom: 0;
        width: 100%;
    }
    
    /* Define animation for entering */
    @keyframes animateIn {
        from {
            opacity: 0;
            transform: translateY(50px);
            /* Adjust as needed */
        }
    
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Apply animation to specific elements */
    .animate-in {
        animation: animateIn 0.7s ease forwards;
    }
    
    
    footer div {
        font-size: 14px;
        /* Adjust font size */
    }
    
    footer a {
        color: white;
    }
    
    /* Optional: Add hover effect */
    footer:hover {
        background-color: #555;
    }
    * {
         margin: 0px;
         padding: 0;
         box-sizing: border-box;
     }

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
   


    #services {
        display: none;
        color: #ae0b2f;
        padding: 20px;
    }
    
    #services .service-box {
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        width: 300px;
        padding: 20px;
        margin: 10px;
        margin-bottom: 50px;
    }
    
    #services .service-box b {
        font-size: 29px;
        color:rgb(26, 103, 16);
    }
    
    #services .service-box span {
        font-size: 20px;
    }
    
    .service-container {
        display: flex;
    }
    .explore-button {
        display: inline-block;
        padding: 12px 28px;
        margin-top: 20px;
        background: linear-gradient(135deg, #ff7e5f, #feb47b); /* Gradient colors */
        color: white;
        font-size: 18px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        border-radius: 30px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    
    /* Hover Effect */
    .explore-button:hover {
        background: linear-gradient(135deg, #feb47b, #ff7e5f); /* Reverse gradient colors */
        box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.3);
        transform: translateY(-3px);
    }
}
</style>

</head>

<body>
   
    <div class="right">
        <button onclick="window.location.href='login.php'">LOGIN</button>
    </div>
    <div class="left">
        <p>Community Global</p>
    </div>
    <div class="mid">
        <nav>
        <ul>
            <li><a href="#" onclick="showSection('home')">HOME</a></li>
            <li class="dropdown-parent">
    <a href="#">FEATURES</a>
    <ul class="dropdown-menu">
        <li><a href="#" onclick="showSection('feature1')">Member Management
        <li><a href="#" onclick="showSection('feature2')">Maintenance & Billing</a></li>
        <li><a href="#" onclick="showSection('feature3')">Complaints / Feedback</a></li>
        <li><a href="#" onclick="showSection('feature3')">Notice Board</a></li>
        <li><a href="#" onclick="showSection('feature3')">Visitor Management</a></li>
        <li><a href="#" onclick="showSection('feature3')">Event Scheduling</a></li>
    </ul>
</li>

            <li><a href="#" onclick="showSection('contact')">CONTACT US</a></li>
        </ul>
    </nav>
    </div>
    <br><br><br><br>
 
    <div class="cont">
        <div id="home">
            <div class="rent">Welcome to </div>
            <div class="dream">Our Society Management System</div>
            <div class="lines">Your Community,Our Commitment...</div>
            <div class="lines">Empowering Communities Through Smart Management.</div>
            <div class="lines">Streamlining Community Living,One Click at a Time!</div>
        
            <a href="featuredetails.php" class="explore-button">Explore Features</a>
        </div>


        <div id="about" style="display: none;">


            <div>
                <center><b style="font-size: 35px; color: rgb(26, 103, 16);">About Us</b>
                </center><br>
                <hr><span style="font-size: 20px; color:  #ae0b2f;">At Visioncars, we're passionate about providing you with
                    the
                    ultimate car rental experience. Since
                    our inception in [Year Founded], we've been committed to offering top-notch service and unbeatable
                    convenience to our valued customers.</span>
            </div>
            <br>
            <div>
                <b style="font-size: 29px; color:rgb(26, 103, 16);">Our Mission</b><br><span
                    style="font-size: 20px; color:  #ae0b2f;">Our mission at Visioncars is simple: to make car rental easy,
                    affordable, and enjoyable for
                    everyone. We strive to exceed your expectations at every turn, providing you with the freedom to
                    explore the
                    world on your terms.</span>
            </div>
            <br>
            <div>
                <b style="font-size: 29px; color: rgb(26, 103, 16);">Our Values</b><br><span
                    style="font-size: 20px; color:  #ae0b2f;">Customer Satisfaction: Your satisfaction is our priority.
                    We go above and beyond to ensure every aspect of
                    your car rental experience is seamless and stress-free.
                    Reliability: You can count on us to deliver reliable vehicles and exception Visioncars you rent
                    with us.</span>
            </div>
            <br>
            <div>
                <b style="font-size: 29px; color: rgb(26, 103, 16);">Transparency</b><br><span
                    style="font-size: 20px; color:  #ae0b2f;">We believe in transparent pricing and clear communication,
                    so you'll never encounter any
                    surprises when you rent with us.</span>
            </div>
            <br>
            <div>
                <b style="font-size: 29px; color: rgb(26, 103, 16);">Our Team</b><br><span
                    style="font-size: 20px; color: #ae0b2f;">Behind Visioncars is a team of dedicated professionals who are
                    passionate about what they do. From
                    our founders to our customer support team, each member is committed to providing you with the best
                    possible
                    experience.</span>
            </div>
            <br>
            <div>
                <b style="font-size: 29px; color: rgb(26, 103, 16);">Our Commitment</b><br><span
                    style="font-size: 20px; color:  #ae0b2f;"> We're committed to providing you with a wide range of
                    vehicles to suit your needs, whether you're embarking
                    on a weekend getaway or a cross-country road trip. With our extensive fleet of well-maintained
                    vehicles, you
                    can trust that you'll always find the perfect ride with us.</span>
            </div>
            <br>
            <div>
                <b style="font-size: 29px; color: rgb(26, 103, 16);">Community Involvement</b><br><span
                    style="font-size: 20px; color:  #ae0b2f;"> At Visioncars, we believe in giving back to the communities we
                    serve. That's why we're proud to
                    support local charities and initiatives that make a positive impact on people's lives.</span>
            </div>
            <br>
            <div>
                <b style="font-size: 29px; color: rgb(26, 103, 16);">Future Goals</b><br><span
                    style="font-size: 20px; color:  #ae0b2f;"> As we look to the future, we're excited to continue
                    expanding our services and offerings to better serve
                    you. We're constantly innovating and exploring new ways to enhance your car rental
                    experience.</span>
            </div>
            <br>
            <hr>
        </div>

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
                    <form action="submit_contact.php" method="POST">
                        <h2>Send Message</h2>
                        <div class="inputBox">
                            <input type="text" name="fullname" required="required">
                            <span>Full Name</span>

                        </div>
                        <div class="inputBox">
                            <input type="text" name="email" required="required">
                            <span>Email</span>
                        </div>
                        <div class="inputBox">
                            <textarea name="message" required="required"></textarea>
                            <span>Type your Message...</span>
                        </div>
                        <div class="inputBox">
                            <input type="submit" name="submit" value="Submit">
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


        
    <footer>
        <div>
            &copy; 2025 Community Global. All rights reserved. |
            <a href="privacy-policy.php">Privacy Policy</a> |
            <a href="terms-of-service.php">Terms of Service</a> |
            <a href="contact.php">Contact Us</a>
       
        </div>
    </footer>

    <script>
        function toggleLogin() {
            var loginContainer = document.getElementById("login-container");
            loginContainer.classList.toggle("show");

            // Hide other sections
            var sections = document.querySelectorAll('section[id]:not(#login-container)');
            sections.forEach(section => {
                section.style.display = loginContainer.classList.contains("show") ? "none" : "block";
            });
        }

        function showSection(sectionId) {
            var sections = document.querySelectorAll('.cont > div');
            sections.forEach(section => {
                if (section.id === sectionId) {
                    section.style.display = "block";
                    section.classList.add("animate-in");
                } else {
                    section.style.display = "none";
                    section.classList.remove("animate-in");
                }
            });

            // If the services section is shown, display it
            if (sectionId === 'services') {
                var servicesSection = document.getElementById('services');
                servicesSection.style.display = "flex"; // Change to "flex" to match your CSS
            }
        }
    </script>


</body>

</html>