<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = strip_tags(trim($_POST['name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $subject = strip_tags(trim($_POST['subject'] ?? ""));
    $subject = strip_tags(trim($_POST['message'] ?? ""));

    if(!$name || !$email ||!$subject ||!$message){
        header('Location: contact.php?sent=0');
        exit;
    }

    $entry = "[".date('Y-m-d H:i:s')."]
    Name: $name
    Email: $email
    Subject: $subject
    Message: $message
    ---
    ";

    file_put_contents('message.txt', $entry, FILE_APPEND | LOCK_EX);

    header('Location: contact.php?sent=1');
    exit;
}

header('Location: contact.php');
exit;
?>

