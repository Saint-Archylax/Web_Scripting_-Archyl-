<?php
include "db-connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm-password'];
    $gender = $_POST['gender'] ?? "";
    $country = $_POST['countries'];
    $hobbies = $_POST['hobbies'] ?? [];

    if (is_array($hobbies)) {
        $hobbies = implode(", ", $hobbies);
    }

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->prepare("SELECT * FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already registered!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, gender, hobbies, country) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $fullname, $email, $hashed_password, $gender, $hobbies, $country);

            if ($stmt->execute()) {
                $message = "<span style='color:green;'>Registration successful! Go back to Login page.</span>";
            } else {
                $message = "<span style='color:red;'>Error: " . $stmt->error . "</span>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="loginReg.css">
</head>
<body>
    <div class="regBox" id="Registerform">
        <form method="POST" action="">
            <h2>Register</h2>

            <?php if (!empty($message)) { ?>
                <p style="text-align:center;"><?= $message; ?></p>
            <?php } ?>
            <div class="divide">
                <div class="name-email">
                    <p class="lbl">Name and Email</p>
                    <div class="paddingleft">
                        <input type="text" name="fullname" placeholder="Fullname" required>
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                </div>
                <div class="pass-confirm">
                    <p class="lbl">Password</p>
                    <div class="paddingleft">
                        <input type="password" name="password" placeholder="Password" required>
                        <input type="password" name="confirm-password" placeholder="Confirm Password" required>
                    </div>
                </div>
            </div>
            
            <div class="container-gender-country">
                <div class="radio-container">
                    <p class="lbl">Gender</p>
                    <div class="paddingleft">
                        <input type="radio" name="gender" id="male" value="Male"> <label for="male" class="radio-btn">Male</label>
                        <input type="radio" name="gender" id="female" value="Female"> <label for="female" class="radio-btn">Female</label>
                    </div>
                </div>
                <div class="select-container">
                    <p class="lbl">Country</p>
                    <div class="paddingleft">
                        <select name="countries" required>
                            <option value="">-- Select your country --</option>
                            <option value="argentina">Argentina</option>
                            <option value="australia">Australia</option>
                            <option value="austria">Austria</option>
                            <option value="bangladesh">Bangladesh</option>
                            <option value="belgium">Belgium</option>
                            <option value="brazil">Brazil</option>
                            <option value="canada">Canada</option>
                            <option value="chile">Chile</option>
                            <option value="china">China</option>
                            <option value="colombia">Colombia</option>
                            <option value="denmark">Denmark</option>
                            <option value="egypt">Egypt</option>
                            <option value="finland">Finland</option>
                            <option value="france">France</option>
                            <option value="germany">Germany</option>
                            <option value="greece">Greece</option>
                            <option value="hongkong">Hong Kong</option>
                            <option value="india">India</option>
                            <option value="indonesia">Indonesia</option>
                            <option value="ireland">Ireland</option>
                            <option value="italy">Italy</option>
                            <option value="japan">Japan</option>
                            <option value="kenya">Kenya</option>
                            <option value="malaysia">Malaysia</option>
                            <option value="mexico">Mexico</option>
                            <option value="netherlands">Netherlands</option>
                            <option value="newzealand">New Zealand</option>
                            <option value="nigeria">Nigeria</option>
                            <option value="norway">Norway</option>
                            <option value="pakistan">Pakistan</option>
                            <option value="philippines">Philippines</option>
                            <option value="poland">Poland</option>
                            <option value="portugal">Portugal</option>
                            <option value="singapore">Singapore</option>
                            <option value="southafrica">South Africa</option>
                            <option value="southkorea">South Korea</option>
                            <option value="spain">Spain</option>
                            <option value="sweden">Sweden</option>
                            <option value="switzerland">Switzerland</option>
                            <option value="thailand">Thailand</option>
                            <option value="turkey">Turkey</option>
                            <option value="uae">United Arab Emirates</option>
                            <option value="uk">United Kingdom</option>
                            <option value="usa">United States</option>
                            <option value="vietnam">Vietnam</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <p class="lbl">Hobbies</p>
            <div class="checkboxes">
                <p class="checklbl"><input type="checkbox" id="reading" name="hobbies[]" value="Reading"><label for="reading">Reading</label></p>
                <p class="checklbl"><input type="checkbox" id="hiking" name="hobbies[]" value="Hiking"><label for="hiking">Hiking</label></p>
                <p class="checklbl"><input type="checkbox" id="sports" name="hobbies[]" value="Sports"><label for="sports">Sports</label></p>
                <p class="checklbl"><input type="checkbox" id="music" name="hobbies[]" value="Music"><label for="music">Music</label></p>
                <p class="checklbl"><input type="checkbox" id="gaming" name="hobbies[]" value="Gaming"><label for="gaming">Gaming</label></p>
                <p class="checklbl"><input type="checkbox" id="drawing" name="hobbies[]" value="Drawing"><label for="drawing">Drawing</label></p>
                <p class="checklbl"><input type="checkbox" id="movies" name="hobbies[]" value="Movies"><label for="movies">Movies</label></p>
            </div>

            <div class="btn-reg">
                <div class="btn-reg1">
                    <button type="submit">Register</button>
                </div>
            </div>
            
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
<script src="script.js"></script>
</body>
</html>
