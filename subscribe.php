<?php
// subscribe.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Save to file (or database in production)
        $logEntry = date('Y-m-d H:i:s') . " - Newsletter subscription: $email\n";
        file_put_contents('subscriptions.log', $logEntry, FILE_APPEND);
        
        $_SESSION['subscribe_success'] = true;
        header('Location: index.php?subscribe=success');
        exit();
    } else {
        header('Location: index.php?subscribe=error');
        exit();
    }
}

header('Location: index.php');
exit();
?>