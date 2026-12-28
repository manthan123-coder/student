
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="form.css">
</head>

<body class="registration-page">

    <form id="registrationForm" action="save.php" method="post" autocomplete="on">
        <div class="form">

            <h1>Student Registration</h1>

            <label>Name:</label><br>
            <input type="text" name="name" required id="name" autocomplete="given-name"><br>

            <label>Surname:</label><br>
            <input type="text" name="surname" required id="sname" autocomplete="family-name"><br>

            <label>Email:</label><br>
            <input type="email" name="email" required id="ename" autocomplete="username"><br>

            <label>Password:</label><br>
            <div class="password-input">
                <input type="password" name="password" required id="password" autocomplete="new-password">
                <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="password" data-password-toggle>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Zm10-3a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/><path class="password-slash" d="m4 4 16 16"/></svg>
                    <span class="visually-hidden">Show password</span>
                </button>
            </div><br>

            <label>Gender:</label><br>
            <input type="radio" value="male" name="gender" required> Male
            <input type="radio" value="female" name="gender"> Female
            <br>

            <label>Course:</label><br>
            <select name="course" required>
                <option value="">Select your course</option>
                <option value="BCA">BCA</option>
                <option value="MCA">MCA</option>
            </select><br>

            <label>city:</label><br>
            <textarea name="city" rows="3" cols="30" required></textarea>
            <br>

            <button type="submit">Submit</button>
            <p class="form-link">Already registered? <a href="login.html">Log in</a></p>

        </div>
    </form>

    <script src="password-toggle.js"></script>
</body>
</html>
