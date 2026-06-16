<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h1>Login Successful</h1>";
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Connect to the database
    $host = "localhost";
    $dbname = "shp";
    $username_db = "root";
    $password_db = "";

    try {
        $db = new PDO(
            "mysql:host=$host;dbname=$dbname",
            $username_db,
            $password_db
        );
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Check if the user exists in the database
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verify the password
            if ($password == $user["password"]) {
                $_SESSION["user"] = $user;
                $_SESSION["username"] = $username;

                echo '<script type="text/javascript">
    window.onload = function () {
        alert("Welcome to GFG shopping website");
        window.location.href = "shop.php"; 
    };
</script>
';
                exit();
            } else {
                echo "<h2 style='color:red;'>Login Failed</h2>";
                echo "<p>Invalid username or password.</p>";
                echo "<p><a href='login.html'>Go Back</a></p>";
            }
        } else {
            echo "<h2 style='color:red;'>Login Failed</h2>";
            echo "<p>User doesn't exist. Please register first.</p>";
            echo "<p><a href='register.html'>Register Here</a></p>";
        }
    } catch (PDOException $e) {
        echo "<h2 style='color:red;'>Connection Error</h2>";
        echo "<p>Error: " . $e->getMessage() . "</p>";
        echo "<p><a href='login.html'>Go Back</a></p>";
    }
} else {
    header("Location: login.html");
    exit();
}
?>