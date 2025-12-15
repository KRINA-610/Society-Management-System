<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Forget Password</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", Verdana, Helvetica, Arial, sans-serif;
      font-size: 16px;
      transition: all 500ms ease;
    }

    body {
      background-color: #f4f7fc;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .row {
      background-color: #fff;
      color: #333;
      text-align: center;
      padding: 2em;
      width: 90%;
      max-width: 400px;
      margin: 0 auto;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      position: relative;
    }

    .row h1 {
      font-size: 2.2em;
      margin-bottom: 0.5em;
      color: #033258;
    }

    .row h6 {
      color: #777;
      margin-bottom: 1em;
    }

    .row .form-group {
      margin: 1.5em 0;
    }

    .row .form-group label {
      display: block;
      color: #333;
      font-weight: 600;
      margin-bottom: 0.5em;
    }

    .row .form-group input,
    .row .form-group button {
      display: block;
      width: 100%;
      padding: 0.75em;
      margin-top: 0.5em;
      margin-bottom: 1em;
      border-radius: 5px;
      border: 1px solid #ccc;
      color: #333;
      background-color: #fff;
      transition: border 0.3s, background-color 0.3s, box-shadow 0.3s;
    }

    .row .form-group input:focus,
    .row .form-group button:focus {
      border-color: #033258;
      background-color: #f9f9f9;
      box-shadow: 0 0 8px rgba(3, 50, 88, 0.2);
    }

    .row .form-group button {
      font-weight: 700;
      cursor: pointer;
      border: none;
      background-color: #033258;
      color: #fff;
      font-size: 1.1em;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .row .form-group button:hover {
      background-color: #025085;
      transform: translateY(-2px);
    }

    .row .form-group button:active {
      background-color: #023e6a;
      transform: translateY(1px);
    }

    .spinner {
      border: 3px solid #fff;
      border-top: 3px solid #033258;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      animation: spin 1s linear infinite;
      display: inline-block;
      vertical-align: middle;
      margin-left: 10px;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .message {
      margin-top: 20px;
      color: lightgreen;
      font-weight: bold;
    }

    .error {
      color: red;
      margin-top: 10px;
    }

    .footer h5 {
      margin-top: 1em;
      font-size: 0.9em;
      color: #333;
    }

    .footer h5 a {
      color: #033258;
      text-decoration: none;
      font-weight: 600;
    }

    .footer h5 a:hover {
      text-decoration: underline;
    }

    .information-text {
      color: #777;
    }

    @media screen and (max-width: 320px) {
      .row {
        padding: 1em;
      }

      .row h1 {
        font-size: 1.7em !important;
      }
    }
  </style>
</head>
<body>
  <div class="row">
    <h1>Forgot Password ?</h1>
    <h6 class="information-text">Enter your registered email to reset your password.</h6>

    <div class="form-group">
      <input type="email" name="user_email" id="user_email" placeholder="Enter your email" />
      <button onclick="resetPassword()">Reset Password</button>
      <div class="message" id="message"></div>
      <div class="error" id="error"></div>
    </div>

    <div class="footer">
      <h5>Not a member? <a href="register.php">Sign Up.</a></h5>
      <h5>Already have an account? <a href="login.php">Sign In.</a></h5>
    </div>
  </div>

  <script>
    function resetPassword() {
      const email = document.getElementById("user_email").value.trim();
      const messageBox = document.getElementById("message");
      const errorBox = document.getElementById("error");
      const button = document.querySelector("button");

      messageBox.innerHTML = "";
      errorBox.innerHTML = "";

      if (!email) {
        errorBox.textContent = "Please enter your email.";
        return;
      }

      // Show spinner
      const spinner = document.createElement("span");
      spinner.classList.add("spinner");
      button.appendChild(spinner);
      button.disabled = true;

      // Simulate server request
      setTimeout(() => {
        spinner.remove();
        button.disabled = false;
        messageBox.textContent = `A reset link has been sent to ${email}`;
        document.getElementById("user_email").value = "";
      }, 2000);
    }
  </script>
</body>
</html>
