<?php
$count_file = 'count.txt';
$ip_file = 'ips.txt';

if (!file_exists($count_file)) {
    file_put_contents($count_file, '0');
}
if (!file_exists($ip_file)) {
    file_put_contents($ip_file, '');
}

$user_ip = $_SERVER['REMOTE_ADDR'];

$logged_ips = file($ip_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if (!in_array($user_ip, $logged_ips)) {

    $current_count = (int)file_get_contents($count_file);
    $new_count = $current_count + 1;
    file_put_contents($count_file, $new_count);
    file_put_contents($ip_file, $user_ip . PHP_EOL, FILE_APPEND);
}

$visitor_count = file_get_contents($count_file);
