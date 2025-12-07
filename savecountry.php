<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $_SESSION['selected_country'] = [
        'country_name' => $_POST['country_name'],
        'ticket_price' => $_POST['ticket_price'],
        'country_id' => $_POST['country_id'],
    ];

    
    header('Location: book.php');
    exit();
}
?>