<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <script>
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.go(1);
    };
    </script>

    <?php
    session_start();
    include 'db.php';

    $error = '';
    $username_saved = '';

    // Check for remember me cookie
    if (isset($_COOKIE['remember_user'])) {
        $username_saved = htmlspecialchars($_COOKIE['remember_user']);
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        
        if (empty($username) || empty($password)) {
            $error = 'Username and password are required!';
        } else {
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Handle remember me
                if (isset($_POST['remember'])) {
                    setcookie('remember_user', $username, time() + (86400 * 30), '/');
                } else {
                    setcookie('remember_user', '', time() - 3600, '/');
                }
                
                header("Location: dashboard.php");
                exit;
            } else {
                $error = 'Invalid username or password!';
            }
        }
    }
    ?>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Welcome Back</h1>
                <p>Sign in to your account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error show">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="loginForm">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-input" 
                           value="<?= $username_saved ?>" required placeholder="Enter your username">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" class="form-input" 
                               required placeholder="Enter your password">
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">
                            👁️
                        </button>
                    </div>
                </div>

                <label class="form-checkbox">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Remember me</span>
                </label>

                <button type="submit" class="form-button">Sign In</button>
            </form>

            <div class="form-link">
                <p>Don't have an account? <a href="register.php">Create one</a></p>
            </div>
        </div>
    </div>

    <script>
    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
        const button = event.target;
        if (field.type === 'password') {
            field.type = 'text';
            button.textContent = '🙈';
        } else {
            field.type = 'password';
            button.textContent = '👁️';
        }
    }
    </script>
</body>
</html>