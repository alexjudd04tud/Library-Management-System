<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="stylesheet" href="style.css">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register</title>
    </head>
    <body>

    <?php

$servername = "localhost"; 
$username = "root";        
$password = "";          
$dbname = "web_dev"; 


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";


if (isset($_POST['register'])) {
    
    $username = mysqli_real_escape_string($conn, $_POST['UserName']);
    $password = mysqli_real_escape_string($conn, $_POST['Password']);
    $password_repeat = mysqli_real_escape_string($conn, $_POST['password_repeat']);
    $FirstName = mysqli_real_escape_string($conn, $_POST['FirstName']);
    $surname = mysqli_real_escape_string($conn, $_POST['SurName']);
    $addressLine1 = mysqli_real_escape_string($conn, $_POST['AddressLine1']);
    $addressLine2 = mysqli_real_escape_string($conn, $_POST['AddressLine2']);
    $city = mysqli_real_escape_string($conn, $_POST['City']);
    $telephone = mysqli_real_escape_string($conn, $_POST['Telephone']);
    $mobile = mysqli_real_escape_string($conn, $_POST['Mobile']);

    // Validate that passwords match
    if ($password !== $password_repeat) {
        $message = "Passwords do not match!";
        exit;
    }

    // Validate password length (minimum 6 characters)
    if (strlen($password) < 6) {
        $message = "Password must be at least 6 characters long!";
        exit;
    }

    // Validate telephone and mobile numbers (must be numeric and exactly 10 digits)
    if (!preg_match('/^\d{10}$/', $telephone)) {
        $message = "Telephone number must be 10 digits long and numeric!";
        exit;
    }

    if (!preg_match('/^\d{10}$/', $mobile)) {
        $message = "Mobile number must be 10 digits long and numeric!";
        exit;
    }

    // Hash the password before inserting it into the database
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if username already exists
    $sqlCheck = "SELECT * FROM users WHERE UserName = '$username'";
    $resultCheck = $conn->query($sqlCheck);

    if ($resultCheck->num_rows > 0) {
        $message = "Username already exists. Please choose a different one.";
    } else {
    
        $sql = "INSERT INTO users (UserName, Password, FirstName, SurName, AddressLine1, AddressLine2, City, Telephone, Mobile) 
                VALUES ('$username', '$hashedPassword', '$FirstName', '$surname', '$addressLine1', '$addressLine2', '$city', '$telephone', '$mobile')";

        if ($conn->query($sql) === TRUE) {
            $message = "Registration successful! You can now <a href='login.php'>log in</a>.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}


$conn->close();
?>

        <header>
            <?php include 'header.php'?>
        </header>

        <form action="register.php" method="POST">
            <h1> Register Here:</h1>
            <p>Please fill in this form to become a library member.</p>
            <hr>

            <label for="username"><b>Username</b></label>
            <input type="text" placeholder="Enter Username" name="UserName" id="UserName" required>
            <br>

            <label for="psw"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="Password" id="Password" required minlength="6">
            <br>

            <label for="psw-repeat"><b>Repeat Password</b></label>
            <input type="password" placeholder="Repeat Password" name="password_repeat" id="password_repeat" required>
            <br>

            <label for="FirstName"><b>First Name</b></label>
            <input type="text" placeholder="Enter First Name" name="FirstName" id="FirstName" required>
            <br>

            <label for="Surname"><b>Surname</b></label>
            <input type="text" placeholder="Enter Surname" name="SurName" id="SurName" required>
            <br>

            <label for="AddressLine1"><b>Address Line 1</b></label>
            <input type="text" placeholder="Enter Address Line 1" name="AddressLine1" id="AddressLine1" required>
            <br>

            <label for="AddressLine2"><b>Address Line 2</b></label>
            <input type="text" placeholder="Enter Address Line 2" name="AddressLine2" id="AddressLine2" required>
            <br>

            <label for="City"><b>City</b></label>
            <input type="text" placeholder="Enter City" name="City" id="City" required>
            <br>

            <label for="Telephone"><b>Telephone</b></label>
            <input type="text" placeholder="Enter Telephone" name="Telephone" id="Telephone" required pattern="\d{10}">
            <br>

            <label for="Mobile"><b>Mobile</b></label>
            <input type="text" placeholder="Enter Mobile Number" name="Mobile" id="Mobile" required pattern="\d{10}">
            <hr>

            <p>Already have an account? <a href="login.php">Sign in</a>.</p>

            <button type="submit" name="register">Register</button>
        </form>

        <div class="connection_success">
            <?php if ($message != ""): ?>
                <p style="color: white; font-weight: bold; text-align: center; font-size: 18px; background-color: #28a745; padding: 10px; margin-top: 10px;">
                    <?php echo $message; ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="register_images">
            <h1>Alex’s Top Picks:</h1>
            <p>These are some of my favourite titles over the past few years, available for reservation in the library</p>

            <table border="1">
                <tr>
                    <td class="image-container">
                        <img src="it.png" alt="Image 1" width="100" height="100">
                        <span class="tooltip">IT by Stephen King: A group of children in a small town confronts a terrifying, shape-shifting entity that preys on their fears and returns decades later to haunt them as adults.</span>
                    </td>
                    <td class="image-container">
                        <img src="wotw.png" alt="Image 2" width="100" height="100">
                        <span class="tooltip">The Gunslinger by Stephen King: In a desolate, fantastical world, the last gunslinger, Roland, embarks on a relentless quest to find the Dark Tower, a mystical place that holds the key to the world's fate.</span>
                    </td>
                    <td class="image-container">
                        <img src="attenborough.png" alt="Image 3" width="100" height="100">
                        <span class="tooltip">Living Planet by David Attenborough: An exploration of Earth’s diverse ecosystems, showcasing the incredible adaptations of plants and animals that allow them to thrive in a wide range of habitats.</span>
                    </td>
                    <td class="image-container">
                        <img src="cujo.png" alt="Image 4" width="100" height="100">
                        <span class="tooltip">Cujo by Stephen King: A rabid dog traps a mother and her son in their car, turning an ordinary day into a harrowing battle for survival in a small Maine town.</span>
                    </td>
                    <td class="image-container">
                        <img src="rp1.png" alt="Image 5" width="100" height="100">
                        <span class="tooltip">Ready Player One by Ernest Cline: In a dystopian future, teenager Wade Watts immerses himself in a virtual reality world to compete in a high-stakes treasure hunt that promises unimaginable power and wealth.</span>
                    </td>
                    <td class="image-container">
                        <img src="gunslinger2.png" alt="Image 6" width="100" height="100">
                        <span class="tooltip">The Gunslinger by Stephen King: In a desolate, fantastical world, the last gunslinger, Roland, embarks on a relentless quest to find the Dark Tower, a mystical place that holds the key to the world's fate.</span>
                    </td>
                </tr>
            </table>
        </div>
        <br><br><br><br><br><br><br>
        <footer>
                <?php include 'footer.php'?>
            </footer>
    </body>
</html>
