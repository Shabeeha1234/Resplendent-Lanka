<?php
// contact-process.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';
    
    // Sanitize inputs
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    $notes = htmlspecialchars($_POST['notes'] ?? '');
    $guests = intval($_POST['guests'] ?? 0);
    $month = htmlspecialchars($_POST['month'] ?? '');
    $topic = htmlspecialchars($_POST['topic'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    
    if ($formType === 'holiday' && $guests < 1) {
        $errors[] = "Number of guests must be at least 1";
    }
    
    if ($formType === 'inquiry' && empty($message)) {
        $errors[] = "Message is required for inquiries";
    }
    
    if (empty($errors)) {
        // Log the contact
        $logEntry = date('Y-m-d H:i:s') . " - Contact form: $formType\n";
        $logEntry .= "Name: $name\n";
        $logEntry .= "Email: $email\n";
        $logEntry .= "Phone: $phone\n";
        if ($formType === 'holiday') {
            $logEntry .= "Guests: $guests\n";
            $logEntry .= "Month: $month\n";
            $logEntry .= "Notes: $notes\n";
        } else {
            $logEntry .= "Topic: $topic\n";
            $logEntry .= "Message: $message\n";
        }
        $logEntry .= "------------------------\n";
        
        file_put_contents('contacts.log', $logEntry, FILE_APPEND);
        
        $_SESSION['contact_success'] = true;
        header('Location: contact.php?status=success');
        exit();
    } else {
        $_SESSION['contact_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header('Location: contact.php?status=error');
        exit();
    }
}

header('Location: contact.php');
exit();
?>