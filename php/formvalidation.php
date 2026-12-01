
<?php
$name = $email = $phone = $password = "";
$nameErr = $emailErr = $phoneErr = $passwordErr = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Name validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = htmlspecialchars(trim($_POST["name"]));
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only letters and spaces are allowed";
        }
    }

    // Email validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    // Phone validation
    if (empty($_POST["phone"])) {
        $phoneErr = "Phone number is required";
    } else {
        $phone = trim($_POST["phone"]);
        if (!preg_match("/^[0-9]{10}$/", $phone)) {
            $phoneErr = "Enter a valid 10-digit phone number";
        }
    }

    // Password validation
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 8) {
            $passwordErr = "Password must contain at least 8 characters";
        }
    }

    // Success message
    if (empty($nameErr) && empty($emailErr) &&
        empty($phoneErr) && empty($passwordErr)) {
        $success = "Form submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Validation</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        form {
            background: white;
            width: 350px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            background: green;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        .success {
            color: green;
            text-align: center;
        }
    </style>
</head>
<body>

<form method="POST" action="">
    <h2>Registration Form</h2>

    Name:
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($name); ?>">
    <span class="error"><?php echo $nameErr; ?></span>

    Email:
    <input type="text" name="email"
           value="<?php echo htmlspecialchars($email); ?>">
    <span class="error"><?php echo $emailErr; ?></span>

    Phone Number:
    <input type="text" name="phone"
           value="<?php echo htmlspecialchars($phone); ?>">
    <span class="error"><?php echo $phoneErr; ?></span>

    Password:
    <input type="password" name="password">
    <span class="error"><?php echo $passwordErr; ?></span>

    <br><br>
    <button type="submit">Submit</button>

    <p class="success"><?php echo $success; ?></p>
</form>

</body>
</html>