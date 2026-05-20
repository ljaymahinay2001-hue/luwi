<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Manager</title>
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
    include 'db.php';

    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validation
        if (empty($username) || empty($password) || empty($confirm_password)) {
            $error = 'All fields are required!';
        } elseif (strlen($username) < 3) {
            $error = 'Username must be at least 3 characters long!';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long!';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match!';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            try {
                $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->execute([$username, $hashed_password]);
                $success = 'Registration successful! Redirecting to login...';
                echo '<script>setTimeout(() => { window.location.href = "login.php"; }, 2000);</script>';
            } catch (PDOException $e) {
                if ($e->getCode() == '23000') {
                    $error = 'Username already exists! Please choose another.';
                } else {
                    $error = 'An error occurred. Please try again.';
                }
            }
        }
    }
    ?>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Create Account</h1>
                <p>Join to manage your tasks</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error show">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success show">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="registerForm">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-input" 
                           required placeholder="Choose a username" minlength="3">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" class="form-input" 
                               required placeholder="Create a strong password" minlength="6"
                               oninput="checkPasswordStrength()">
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">
                            👁️
                        </button>
                    </div>
                    <div id="strengthIndicator" class="password-strength">
                        <div id="strengthBar" style="height: 4px; background: #ddd; border-radius: 2px; margin-bottom: 4px;"></div>
                        <span id="strengthText">Password strength: </span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" 
                               required placeholder="Re-enter your password">
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('confirm_password')">
                            👁️
                        </button>
                    </div>
                </div>

                <label class="form-checkbox">
                    <input type="checkbox" name="terms" id="terms" required>
                    <span>I agree to the <a href="#" style="color: var(--primary);">terms of service</a></span>
                </label>

                <button type="submit" class="form-button">Create Account</button>
            </form>

            <div class="form-link">
                <p>Already have an account? <a href="login.php">Sign in</a></p>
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

    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const indicator = document.getElementById('strengthIndicator');
        const bar = document.getElementById('strengthBar');
        const text = document.getElementById('strengthText');
        
        if (password.length === 0) {
            indicator.classList.remove('show');
            return;
        }

        indicator.classList.add('show');

        let strength = 0;
        let strengthLevel = 'Weak';

        // Length check
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;

        // Complexity checks
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;

        if (strength <= 2) {
            strengthLevel = 'Weak';
            indicator.className = 'password-strength show strength-weak';
            bar.style.background = '#ff6b6b';
            bar.style.width = '30%';
        } else if (strength <= 4) {
            strengthLevel = 'Fair';
            indicator.className = 'password-strength show strength-fair';
            bar.style.background = '#ffd93d';
            bar.style.width = '60%';
        } else if (strength <= 5) {
            strengthLevel = 'Good';
            indicator.className = 'password-strength show strength-good';
            bar.style.background = '#51cf66';
            bar.style.width = '80%';
        } else {
            strengthLevel = 'Strong';
            indicator.className = 'password-strength show strength-strong';
            bar.style.background = '#51cf66';
            bar.style.width = '100%';
        }

        text.textContent = 'Password strength: ' + strengthLevel;
    }
    </script>
</body>
</html>