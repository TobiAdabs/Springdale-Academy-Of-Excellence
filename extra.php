<?php
require "WP0r.php";
$science = "Science";
$art = "Art";
$compulsoryScience =  ["Biology", "Chemistry", "Physics"];
$compulsoryArt = ["Literature-In-Art", "Government", "Yoruba"];
$optional = ["Technical-Drawing", "Geography"];
$compulsoryGeneral = ["Mathematics", "English", "Data Processing", "Civic Education", "Further Mathematics", "Economics"];

$opt1 = ["Mathematics", "English", "Data Processing", "Civic Education", "Further Mathematics", "Economics", "Technical Drawing"];
$opt2 = ["Mathematics", "English", "Data Processing", "Civic Education", "Further Mathematics", "Economics", "Geography"];
$opt3 = array_merge($compulsoryGeneral, $optional);
$id = 0;
$opt = $_POST['opt'];
$class = $_POST['class'];
$department = $_POST['dep'];
$ps = [];

$usersFile = __DIR__ . '/userFile.json';
// Load users
$users = json_decode(file_get_contents($usersFile), true);

// Add user
if (isset($_POST['add_user'])) {
    $newUser = trim($_POST['username']);
    $userreplace = strtolower(str_replace(" ", "-", $newUser));
    $newPass = trim($_POST['password']);
    $exists = false;
    foreach ($users as $user) {
        if ($user['Name'] === $newUser) {
            $exists = true;
            break;
        }
    };

    if ($newUser !== "" && $newPass !== "" && !$exists) {
        $id++;
        $users[] = ["id" => $id, "Name" => $userreplace, "Password" => $newPass, "Department" => $department, "Class" => $class];
        $stmt = $conn->prepare("CREATE TABLE `student subjects` . `" . $userreplace . "` ( `Subjects` VARCHAR(234) NOT NULL, `Scores` INT(3) NOT NULL) ENGINE = InnoDB;");
        $stmt->execute();
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
        $message = "User added!";
    } else {
        $message = "User already exists or invalid input.";
    };

    if ($department == $science) {
        if ($opt == $optional[0]) {
            $optTd = array_merge($compulsoryScience, $opt1);
            $ps = $optTd;
            foreach ($ps as $k) {
                $sql = "INSERT INTO `$userreplace`(`Subjects`) VALUES ('$k');";
                $conn->query($sql);
            }
        } elseif ($opt == $optional[1]) {
            $optgeo = array_merge($compulsoryScience, $opt2);
            $ps = $optgeo;
            foreach ($ps as $l) {
                $sql = "INSERT INTO `$userreplace`(`Subjects`) VALUES ('$l');";
                $conn->query($sql);
            }
        } elseif ($opt == "Both") {
            $opt5 = array_merge($compulsoryScience, $opt3);
            $ps = $opt5;
            foreach ($ps as $m) {
                $sql = "INSERT INTO `$userreplace`(`Subjects`) VALUES ('$m');";
                $conn->query($sql);
            }
        } elseif ($opt == "None") {
            $sci = array_merge($compulsoryScience, $compulsoryGeneral);
            $ps = $sci;
            foreach ($ps as $n) {
                $sql = "INSERT INTO `$userreplace`(`Subjects`) VALUES ('$n');";
                $conn->query($sql);
            }
        };
    } elseif ($department == $art) {
        if ($opt == $optional[0]) {
            $optd = array_merge($compulsoryArt, $opt1);
            $ps = $optd;
            foreach ($ps as $o) {
                $sql = "INSERT INTO `$userreplace`(`Subjects`) VALUES ('$o');";
                $conn->query($sql);
            }
        } elseif ($opt == $optional[1]) {
            $opt4 = array_merge($compulsoryArt, $opt2);
            $ps = $opt4;
            foreach ($ps as $p) {
                $sql = "INSERT INTO `$userreplace`(`Subjects`) VALUES ('$p');";
                $conn->query($sql);
            }
        } elseif ($opt == "Both") {
            $opt6 = array_merge($compulsoryArt, $opt3);
            $ps = $opt6;
            foreach ($ps as $q) {
                $sql = "INSERT INTO `$userreplace`(`Subjects`) VALUES ('$q');";
                $conn->query($sql);
            }
        } elseif ($opt == "None") {
            $art = array_merge($compulsoryArt, $compulsoryGeneral);
            $ps = $art;
            foreach ($ps as $r) {
                $sql = "INSERT INTO `$userreplace`(`Subjects`) VALUES ('$r');";
                $conn->query($sql);
            }
        } else {
            echo "";
        }
    } else {
        echo "";
    }
}

// Remove user
if (isset($_POST['remove_user'])) {
    $removeUser = $_POST['remove_username'];
    $users = array_filter($users, function ($u) use ($removeUser) {
        return $u['Name'] !== $removeUser;
    });
    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
    $message = "User removed!";
    $conn->query("DROP TABLE `student subjects` . `$removeUser`;");
}

// Change password
if (isset($_POST['change_password'])) {
    $editUser = $_POST['edit_username'];
    $newPassword = trim($_POST['new_password']);
    $userFound = false;
    foreach ($users as $user) {
        if ($user['Name'] === $editUser) {
            $user['Password'] = $newPassword;
            $userFound = true;
            break;
        }
    }
    if ($userFound) {
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
        $message = "Password updated!";
    } else {
        $message = "User not found.";
    }
}
