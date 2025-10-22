<?php
session_start();
session_unset();   // hapus semua session
session_destroy(); // destroy session

// balikkan ke index
header("Location: index.php");
exit;
