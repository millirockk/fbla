    <?php
    // register.php
    $servername = "localhost";
    $user = "your_username";
    $password = "your_password";
    $dbname = "user_login_info";


    // Create connection
    $conn = new mysqli($servername, $user, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user = $_POST['username'];
        $password = $_POST['password'];

        // Hash the password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $stmt->bind_param("ss", $user, $password_hash);

        if ($stmt->execute()) {
            echo "New user registered successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
    $conn->close();
    ?>