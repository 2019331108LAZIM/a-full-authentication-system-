<?php
require_once 'includes/config_session.inc.php';
require_once 'includes/signup_view.inc.php';
require_once 'includes/login_view.inc.php';
require_once 'includes/update_view.inc.php'; 
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Authentication System</title>
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/main.css">
</head>
<body>

    <div class="wrapper">
        
        <div class="status-header">
            <?php output_username(); ?>
        </div>

        <?php if (!isset($_SESSION['user_id'])) { ?>
            <div class="forms-container">
                <div class="auth-card">
                    <h3>Login</h3>
                    <form action="includes/login.inc.php" method="post">
                        <input type="text" name="username" placeholder="Username">
                        <input type="password" name="pwd" placeholder="Password">
                        <button type="submit" class="btn-primary">Login</button>
                    </form>
                    <?php check_login_error(); ?>
                </div>

                <div class="auth-card">
                    <h3>Signup</h3>
                    <form action="includes/signup.inc.php" method="post">
                        <?php signup_inputs(); ?>
                        <button type="submit" class="btn-primary">Signup</button>
                    </form>
                    <?php check_signup_error(); ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="forms-container">
                
                <div class="auth-card">
                    <h3>Update Profile</h3>
                    <form action="includes/update.inc.php" method="post">
                        <input type="text" name="username" placeholder="New Username" value="<?php echo $_SESSION['user_username']; ?>">
                        <input type="email" name="email" placeholder="New Email">
                        <input type="password" name="new_pwd" placeholder="New Password (Leave blank to keep current)">
                        
                        <p style="font-size: 0.85rem; color: #718096; margin-top: 10px;">Confirm changes with current password:</p>
                        <input type="password" name="current_pwd" placeholder="Current Password" required>
                        
                        <button type="submit" class="btn-primary">Save Changes</button>
                    </form>
                    <?php check_update_messages(); ?>
                </div>

                <div class="auth-card" style="border-top: 4px solid #e53e3e;">
                    <h3 style="color: #e53e3e;">Danger Zone</h3>
                    <p style="font-size: 0.9rem; color: #4a5568; margin-bottom: 15px;">
                        Deleting your account is permanent. All data will be wiped out instantly.
                    </p>
                    <form action="includes/delete.inc.php" method="post">
                        <input type="password" name="current_pwd" placeholder="Enter Current Password to Confirm" required>
                        <button type="submit" class="btn-danger" style="width: 100%; max-width: 100%;">Delete My Account</button>
                    </form>
                </div>

            </div>

            <div style="margin-top: 30px;">
                <form action="includes/logout.inc.php" method="post">
                    <button type="submit" name="logout" class="btn-danger" style="background-color: #718096;">Logout</button>
                </form>
            </div>
        <?php } ?>

    </div>

</body>
</html>