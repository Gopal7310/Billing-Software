<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {

    header("Location: /Traders%20Billing%20Software/login.php");
    exit();

}

?>