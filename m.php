<?php
require("WP0r.php");
$userFile = __DIR__ . "/userFile.json";
$users = json_decode(file_get_contents($userFile), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        @font-face {
            font-family: Poppins Regular;
            src: url(poppins-webfont/Poppins-Regular.woff);
        }

        * {
            font-family: Poppins Regular;
        }

        form {
            border: 1px solid black;
            padding: 20px;
            justify-content: center;
            justify-self: center;
        }

        select,
        input[type=button] {
            width: 340px;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 10px;
            outline: none;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>
    <form action="" method="post">
        <input type="text" name="named"><br>
        <input type="submit" name="sub" value="Submit">
        <?php
        $select = $_POST['sub'];
        $name = $_POST['named'];
        foreach ($users as $user) {
            if ($name == $user['Name']) {
                echo "<h2>" . strtoupper($name) . "</h2>";
            }
        }
        ?>
        <?php
        $sqll = "SELECT `Subjects` FROM  `" . $user['Name'] . "`;";
        $result = $conn->query($sqll);
        $columnData = array();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $columnData[] = $row['Subjects'];
            }
        } else {
            echo "No results";
        }
        ?>
        <?php foreach ($columnData as $data): ?>
            <?= $data ?>:
            <input type="hidden" name="subject" value='<?= $data ?>'>:
            <input type="number" name="score[]" min="0" max="100" maxlength="3"><br>
        <?php endforeach; ?>
        <?php
        if (isset($_POST['btn']) && isset($_POST['score'])) {
            foreach ($_POST['score'] as $index => $value) {
                $subject = $columnData[$index];
                $safeTable = mysqli_real_escape_string($conn, strtolower(str_replace(" ", "-", $user['Name'])));
                $safeSubject = mysqli_real_escape_string($conn, $subject);
                $safeValue = intval($value);
                $conn->query("UPDATE `$safeTable` SET `Scores` = $safeValue WHERE `Subjects` = '$safeSubject'");
            }
        }
        ?>
        <input type="submit" name="btn" value="Submit">
    </form>
</body>
</html>