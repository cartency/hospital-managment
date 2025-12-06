<?php
require __DIR__ . '/../includes/config.php';
session_unset();
session_destory();
header('location:index.php');