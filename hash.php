<?php
$plain = 'password123';
$hash = password_hash($plain, PASSWORD_DEFAULT);
echo 'Use this hash: ' . $hash;