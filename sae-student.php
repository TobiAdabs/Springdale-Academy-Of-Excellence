<?php
session_start();
$usersFile = __DIR__ . '/userFile.json';
$users = [];
if (file_exists($usersFile)) {
    $users = json_decode(file_get_contents($usersFile), true);
}

$name = $_POST['username'];
$password = $_POST['password'];

$found = false;
foreach ($users as $user) {
    if ($user['Name'] === strtolower(str_replace(" ", "-", $name)) && isset($user['Password']) && $user['Password'] === $password) {
        $_SESSION['name'] = $user['Name'];
        echo "<script>window.location.href='portal.php'</script>";
        $found = true;
        break;
    }
    // For backward compatibility: allow login if password is not set in the json file
    if ($user['Name'] === strtolower(str_replace(" ", "-", $name)) && !isset($user['password'])) {
        $_SESSION['name'] = $user['Name'];
        echo "<script>window.location.href='portal.php'</script>";
        $found = true;
        break;
    }
}

if (!$found) {
    echo "Username not recognized, please contact admin for assistance";
}