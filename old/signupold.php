<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="css/singup.css">
</head>
<body>

   
    <div class="form-wrapper">
       
        <div id="globalFormErrors" class="error-container" aria-live="polite"></div>

       
        <div class="form">
            <div class="registration">
                <h2>Done Your Registration First</h2>
            </div>

            <form id="signupForm" action="#" method="POST">
                <div class="formcon">
                    <div class="name">
                        <input type="text" name="FirstName" placeholder="First Name" required>
                        
                        <input type="text" name="LastName" placeholder="Last Name" required>
                    </div>
                    <div class="contact">
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="text" name="PhoneNumber" placeholder="Phone Number" required>
                    </div>
                    <div class="Country">
                        <select id="country" name="country" onchange="updateStates()">
                            <option value="">--Select Country--</option>
                            <option value="Sri Lanka">Sri Lanka</option>
                            <option value="India">India</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="United States">United States</option>
                            <option value="Australia">Australia</option>
                            <option value="Canada">Canada</option>
                            <option value="Indonesia">Indonesia</option>
                        </select>
                        <select id="state" name="state">
                            <option value="">-- Select State --</option>
                        </select>
                    </div>
                    <div class="password">
                        <input type="password" name="password" id="password" placeholder="Create Password" required>
                        <input type="password" name="confirmpassword" placeholder="Confirm Password" required>
                    </div>
                </div>

                <input type="submit" value="Sign Up" class="singup">
            </form>
            <div class="nxtlog">
                Already have an Account. <a href="singIn.html">Log In</a>
            </div>
        </div>
    </div>

    <!-- JQuery file -->
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.validate.min.js"></script>
    <script src="js/signup.js"></script>

    
    <script>
        if (typeof jQuery === 'undefined') {
            alert("❌ jQuery failed to load. Check js/jquery.min.js exists.");
            document.getElementById('signupForm').addEventListener('submit', function(e) {
                e.preventDefault();
                alert("Form blocked — jQuery not loaded.");
            });
        }
    </script>
</body>
</html>