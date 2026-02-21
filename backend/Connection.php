<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db = "exam";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Get data from the form
$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure hash

// 3. Insert data into the table
$sql = "INSERT INTO Sign_up (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $password);

if ($stmt->execute()) {
    echo "Sign up successful!";
    // Optionally redirect: header("Location: login.html");
} else {
    echo "Error: " . $stmt->error;
}
header("Location: login.html?error=1"); // Redirect back to the sign-up page with an error

$stmt->close();
$conn->close();
?>
