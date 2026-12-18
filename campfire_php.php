<?php
<?php
// show exact errors instead of a blank 500 page
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "infinityfree.com"; // check MySQL Databases page to confirm sql306
$username   = "if0_43719796";
$password   = "YOUR_INFINITYFREE_PASSWORD"; // put your exact hosting password here
$dbname     = "if0_43719796_campfire";

try {
    // connect to infinityfree database
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $firstName   = trim($_POST["first_name"] ?? "");
        $lastName    = trim($_POST["last_name"] ?? "");
        $gender      = trim($_POST["gender"] ?? "");
        $ageGroup    = trim($_POST["age_group"] ?? "");
        $phoneNumber = trim($_POST["phone_number"] ?? "");

        if (
            empty($firstName) ||
            empty($lastName) ||
            empty($gender) ||
            empty($ageGroup) ||
            empty($phoneNumber)
        ) {
            echo "<h2 style='color: red;'>Error: All fields are required!</h2>";
            echo "<p>Please go back and fill in every field before submitting.</p>";
        } else {
            $firstName = ucfirst(strtolower($firstName));
            $lastName  = ucfirst(strtolower($lastName));
            $fullName  = $firstName . " " . $lastName;

            $stmt = $conn->prepare(
                "INSERT INTO attendance (first_name, last_name, gender, age_group, phone_number) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssss", $firstName, $lastName, $gender, $ageGroup, $phoneNumber);

            if ($stmt->execute()) {
                echo "<h2 style='color: green;'>Registration Successful & Saved to Database!</h2>";
                echo "<p>Thank you, <strong>" . htmlspecialchars($fullName) . "</strong>. Your attendance has been recorded.</p>";
                echo "<ul>";
                echo "<li><strong>Gender:</strong> " . htmlspecialchars($gender) . "</li>";
                echo "<li><strong>Age Group:</strong> " . htmlspecialchars($ageGroup) . "</li>";
                echo "<li><strong>Phone Number:</strong> " . htmlspecialchars($phoneNumber) . "</li>";
                echo "</ul>";
            }
            $stmt->close();
        }
    } else {
        echo "<h2 style='color: red;'>Invalid Request</h2>";
        echo "<p>Please submit the attendance form first.</p>";
    }

    $conn->close();

} catch (mysqli_sql_exception $e) {
    // prints the exact reason instead of HTTP 500
    echo "<h2 style='color: red;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</h2>";
}
?>
