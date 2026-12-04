<?php
session_start();
include('db.php');

$isLoggedInAdmin = isset($_SESSION['admin']);
$currentAdmin = $isLoggedInAdmin ? $_SESSION['admin'] : '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentUsername = trim($_POST['current_username'] ?? '');
    $newUsername = trim($_POST['new_username'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($currentUsername === '' || $newUsername === '' || $currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $error = "All fields are required.";
    } elseif (strlen($newUsername) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "New password and confirm password do not match.";
    } elseif (strlen($newPassword) < 6) {
        $error = "New password must be at least 6 characters.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
        if (!$stmt) {
            $error = "Unable to process request.";
        } else {
            $stmt->bind_param("s", $currentUsername);
            $stmt->execute();
            $res = $stmt->get_result();
            $adminRow = $res ? $res->fetch_assoc() : null;
            $stmt->close();

            if (!$adminRow) {
                $error = "Current admin account not found.";
            } else {
                $storedPassword = $adminRow['password'];
                $currentPasswordOk = (hash('sha256', $currentPassword) === $storedPassword) || password_verify($currentPassword, $storedPassword);

                if (!$currentPasswordOk) {
                    $error = "Current password is incorrect.";
                } else {
                    $usernameTaken = false;
                    if (strcasecmp($newUsername, $currentUsername) !== 0) {
                        $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
                        if (!$checkStmt) {
                            $error = "Unable to validate username.";
                        } else {
                            $checkStmt->bind_param("s", $newUsername);
                            $checkStmt->execute();
                            $checkRes = $checkStmt->get_result();
                            $usernameTaken = $checkRes && $checkRes->num_rows > 0;
                            $checkStmt->close();
                        }
                    }

                    if ($error === '' && $usernameTaken) {
                        $error = "Username is already taken.";
                    } elseif ($error === '') {
                        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                        $updateStmt = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE id = ? LIMIT 1");
                        if (!$updateStmt) {
                            $error = "Unable to update credentials.";
                        } else {
                            $updateStmt->bind_param("ssi", $newUsername, $newPasswordHash, $adminRow['id']);
                            if ($updateStmt->execute()) {
                                $_SESSION['admin'] = $newUsername;
                                $currentAdmin = $newUsername;
                                $isLoggedInAdmin = true;
                                $success = "Admin username and password updated successfully.";
                            } else {
                                $error = "Failed to update credentials.";
                            }
                            $updateStmt->close();
                        }
                    }
                }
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
    <title>Change Credentials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #04338f, #0648d5);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .panel {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.22);
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
    </style>
    <link rel="stylesheet" href="assets/star-theme.css">
</head>
<body>
    <div class="panel">
        <img class="card-logo" src="assets/star-logo.jpg" alt="STAR logo">
        <h3 class="mb-3">Update Admin Credentials</h3>
        <p class="text-muted mb-4">
            <?= $isLoggedInAdmin ? 'Signed in as' : 'Verify your current admin credentials to continue:' ?>
            <?php if ($isLoggedInAdmin): ?>
                <strong><?= htmlspecialchars($currentAdmin, ENT_QUOTES, 'UTF-8') ?></strong>
            <?php endif; ?>
        </p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <label class="form-label" for="current_username">Current Username</label>
                <input class="form-control" id="current_username" name="current_username" required value="<?= htmlspecialchars($currentAdmin, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="new_username">New Username</label>
                <input class="form-control" id="new_username" name="new_username" required value="<?= htmlspecialchars($currentAdmin, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="current_password">Current Password</label>
                <input class="form-control" type="password" id="current_password" name="current_password" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="new_password">New Password</label>
                <input class="form-control" type="password" id="new_password" name="new_password" required>
            </div>
            <div class="mb-4">
                <label class="form-label" for="confirm_password">Confirm New Password</label>
                <input class="form-control" type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <div class="actions">
                <button class="btn btn-primary" type="submit">Save Changes</button>
                <a class="btn btn-outline-secondary" href="<?= $isLoggedInAdmin ? 'dashboard.php' : 'login.php' ?>">
                    <?= $isLoggedInAdmin ? 'Back to Dashboard' : 'Back to Login' ?>
                </a>
            </div>
        </form>
    </div>
</body>
</html>
