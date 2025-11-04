<?php include 'header.php'; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php';
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_id'] = $user['id'];

            if ($user['role'] == 'admin') {
                header("Location: admin_index.php");
                exit;
            } else {
                echo "<script>
                alert('Welcome, " . $user['name'] . "!');
                window.location.href = 'index.php';
                </script>";
                exit;
            }

        } else {
            echo "<div class='alert alert-danger text-center'>Invalid password.</div>";
        }
    } else {
        echo "<div class='alert alert-danger text-center'>No user found with that email.</div>";
    }
}
?>


<div class="container py-5">
    <h2 class="text-center mb-4">Login</h2>
    <form method="POST" class="mx-auto" style="max-width: 500px;">
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
        <p class="mt-3 text-center">Don't have an account? <a href="signup.php">Sign up</a></p>
    </form>
</div>

<?php include 'footer.php'; ?>