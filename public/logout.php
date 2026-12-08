<?php
require_once __DIR__ . '/../config/bootstrap.php';
if (is_post()) { verify_csrf(); logout_user(); }
redirect('login.php');
