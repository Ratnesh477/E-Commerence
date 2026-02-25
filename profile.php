<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.html");
    exit();
}

require_once 'db_config.php';

// Fetch user details from database
try {
    $stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    // Handle error
    $user = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile - Blackclove</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
    <section class="profile-section">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar">
                    <div class="avatar-circle">
                        <?php echo strtoupper(substr($user['name'] ?? 'User', 0, 1)); ?>
                    </div>
                    <h2><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></h2>
                </div>
            </div>
            
            <div class="profile-details">
                <div class="detail-item">
                    <span><i class="fas fa-envelope"></i> Email:</span>
                    <p><?php echo htmlspecialchars($user['email'] ?? 'Not provided'); ?></p>
                </div>
                <div class="detail-item">
                    <span><i class="fas fa-phone"></i> Phone:</span>
                    <p><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                </div>
                
                <div class="profile-actions">
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Log Out
                    </a>
                </div>
            </div>
        </div>
    </section>

    <style>
        .profile-section {
            padding: 50px 0;
            background-color: #f9f9f9;
        }
        .profile-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .avatar-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #ff6f91;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            margin: 0 auto 15px;
        }
        .detail-item {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .detail-item span {
            font-weight: 600;
            color: #555;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .detail-item p {
            margin-top: 5px;
            font-size: 16px;
        }
        .logout-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #ff6f91;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s;
            margin-top: 20px;
        }
        .logout-btn:hover {
            background-color: #ff4e7a;
        }
    </style>
</body>
</html>