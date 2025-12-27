<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In Page</title>
    <link rel="stylesheet" href="css/SingIn.css">
</head>

<body>

    <div class="formcon">
        <div class="heading">
            <h2>Sing In</h2>
        </div>
        <div class="form">
            <form action="post">
                <div class="input">
                    <!-- <label for="email">email</label> -->
                    <input type="email" name="email" placeholder="Enter Email" required>
                    <!-- <label for="password">password</label> -->
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>
                <input type="submit" value="Log In" class="submit-btn">

            </form>
        </div>
        <div class="singup">
            Don't have an account. <a href="singup.html">Sign Up</a>
        </div>
    </div>


</body>

</html>