<?php
session_start();
session_destroy();
redirect('index.php', 'You have been logged out successfully!');
?>