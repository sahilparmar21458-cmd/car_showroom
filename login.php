<?php
// Step 1: Start the session and connect to the database first.
require_once 'includes/db.php';
$error = '';

// Step 2: Handle the entire login process.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $username);
        
        if ($stmt->execute()) {
            $stmt->store_result();
            
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($id, $username, $hashed_password, $role);
                if ($stmt->fetch()) {
                    if (password_verify($password, $hashed_password)) {
                        // Password is correct, set session variables
                        $_SESSION['loggedin'] = true;
                        $_SESSION['user_id'] = $id;
                        $_SESSION['username'] = $username;
                        $_SESSION['role'] = $role;
                        
                        // Redirect user based on their role
                        if ($role == 'admin') {
                            header("location: admin/index.php");
                        } else {
                            header("location: index.php");
                        }
                        exit; // Stop the script after redirect
                    } else {
                        $error = 'The password you entered was not valid.';
                    }
                }
            } else {
                $error = 'No account found with that username.';
            }
        } else {
            $error = "Oops! Something went wrong. Please try again later.";
        }
        $stmt->close();
    }
}

// Step 3: Now that all logic is done, include the header to display the page.
include 'includes/header.php';
?>

<div class="form-container">
    <h2>Login</h2>
    
    <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
    
    <form action="login.php" method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type of="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    
    <p>Don't have an account? <a href="register.php">Register now</a></p>
</div>

<?php include 'includes/footer.php'; ?>