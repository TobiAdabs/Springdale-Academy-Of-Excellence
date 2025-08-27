<?php
require "WP0r.php";
session_start();
$user = $_SESSION['name'] ?? null;
$users1 = __DIR__ . '/userFile.json';
$users = json_decode(file_get_contents($users1), true);

function calcGrade($num){
    if ($num < 50) {
        echo "[F] - Failed";
    } elseif ($num >= 50 && $num <= 59) {
        echo "[E] - Borderline";
    } elseif ($num >= 60 && $num <= 69) {
        echo "[D] - Pass";
    } elseif ($num >= 70 && $num <= 79) {
        echo "[C] - Fair";
    } elseif ($num >= 80 && $num <= 89) {
        echo "[B] - Good";
    } elseif ($num >= 90 && $num <= 96) {
        echo "[A] - Excellent";
    } elseif ($num >= 97 && $num <= 100) {
        echo "[A+] - Exceptional";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal • <?php echo $_SESSION['name']; ?></title>
    <link rel="stylesheet" href="poppins-webfont/style.css">
    <style>
        * {
            padding: 0;
            margin: 0;
            font-family: Poppins Regular;
        }

        h3 {
            color: black;
        }

        .nav {
            padding: 20px;
            display: flex;
        }

        .gradient {
            background-image: linear-gradient(210deg, #87e3f5, #11d1e6, #303fe1, #8300ee);
        }

        .navDark {
            background-image: linear-gradient(to right, #4c8894ff, #11e6a6ff, #303fe1, #a300eeff);
        }

        .input {
            border-radius: 10px;
            padding: 10px;
            border: none;
            width: 300px;
        }

        .sideBar {
            display: flex;
            flex-direction: column;
            background-color: #768e907d;
            width: 150px;
            padding: 23px;
            padding-bottom: auto;
            justify-content: center;
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        button {
            padding: 10px;
            width: 160px;
            border: none;
            border-radius: 10px;
            margin-bottom: 5px;
        }

        div:first-child h3:last-child {
            display: none;
        }

        div:first-child h3 {
            padding-right: 40px;
            padding-top: 8px;
        }

        header nav div:last-child {
            justify-content: center;
        }

        header nav div:last-child input {
            margin-left: auto;
        }

        @media (max-width:730px) {
            div:first-child h3:first-child {
                display: none;
            }

            div:first-child h3:last-child {
                display: block;
            }
        }

        .container {
            display: flex;
            gap: 20px;
        }

        footer {
            padding: 10px;
            color: white;
            text-align: center;
            background-color: black;
        }

        .container2 {
            display: flex;
            justify-content: center;
        }

        a {
            text-decoration: none;
            color: white;
        }

        .div {
            padding: 60px;
        }

        .div p em {
            display: none;
        }

        @media (max-width:636px) {
            .container2 {
                flex-direction: column-reverse;
            }

            .div h1 span {
                position: fixed;
                display: none;
            }

            .div p span {
                display: none;
            }

            .div p em {
                display: block;
            }
        }

        .border {
            background-image: linear-gradient(106deg, #765676, rgb(208, 57, 208), rgb(107, 25, 195));
            padding: 20px;
            border-radius: 20px;
            display: flex;
        }

        table,
        table thead th,
        table tr td {
            margin: 19px;
            border: 1px solid black;
            border-collapse: collapse;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<header>
    <nav class="nav gradient">
        <div>
            <h3>Springdale Academy Of Excellence</h3>
            <h3>S. A. E.</h3>
        </div>
        <div>
            <input type="text" placeholder="Search" class="input">
        </div>
    </nav>
</header>
<body>
    <div class="container">
        <div class="sideBar">
            <div>
                <?php
                if (isset($_SESSION['name'])) {
                    foreach ($users as $user) {
                        if ($user['Name'] === $_SESSION['name']) {
                            echo "<h3>Subjects</h3><br>";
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

                            foreach ($columnData as $data) {
                                echo "<button onclick=\"alert('You clicked on $data')\">" . $data . "</button>" . "<br>";
                            };
                        }
                    }
                }
                ?>
            </div>
        </div>
        <div>
            <div class="div">
                <h1>Welcome <span>to the Student Portal, </span><?php echo strtoupper(str_replace("-", " ", $_SESSION['name'])) ?></h1>
                <p><span>Here you can access</span><em>Access</em> your courses <span>and resources.</span></p>
            </div>
            <div class="border">
                <div>
                    <img src="uploads/icon (1).png" alt="">
                </div>
                <div style="border: 1px solid grey;margin-top:-20px;margin-left:30px;height: 188px;margin-bottom: -70px;">
                </div>
                <div style="padding: 20px;">
                    <?php
                    foreach ($users as $user) {
                        if ($user["Name"] == $_SESSION['name']) {
                            echo "<b>Name</b>: " . strtoupper(str_replace("-", " ", $_SESSION['name'])) . "<br>";
                            echo "<b>Department</b>: " . $user['Department'] . "<br>";
                            echo "<b>Class</b>: " . $user['Class'];
                        }
                    }
                    ?>
                </div>
            </div><br><br><br>
            <table>
                <tr>
                    <th>Subjects</th>
                    <th>Scores</th>
                    <th>Remarks</th>
                </tr>
                <tr>
                    <td>
                        <?php
                        if (isset($_SESSION['name'])) {
                            foreach ($users as $user) {
                                if ($user['Name'] === $_SESSION['name']) {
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

                                    foreach ($columnData as $data) {
                                        echo $data . "<br>";
                                    };
                                }
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        if (isset($_SESSION['name'])) {
                            foreach ($users as $user) {
                                if ($user['Name'] === $_SESSION['name']) {
                                    $sqll = "SELECT `Scores` FROM  `" . $user['Name'] . "`;";
                                    $result = $conn->query($sqll);
                                    $columnData2 = array();

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $columnData2[] = $row['Scores'];
                                        }
                                    } else {
                                        echo "No results";
                                    }

                                    foreach ($columnData2 as $data) {
                                        echo $data . "<br>";
                                    }
                                    // Output remarks with line breaks
                                    echo "</td><td>";
                                    foreach ($columnData2 as $key) {
                                        calcGrade($key);
                                        echo "<br>";
                                    }
                                }
                            }
                        }
                        ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>