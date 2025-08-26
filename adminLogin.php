<?php
$userFile = __DIR__ . "/admin.json";
$admins = json_decode(file_get_contents($userFile), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S. A. E. • Admin Login</title>
    <link rel="stylesheet" href="poppins-webfont/style.css">
    <style>
        * {
            padding: 0;
            margin: 0;
            font-family: Poppins Regular;
        }

        header nav {
            margin-left: auto;
        }

        form {
            justify-self: center;
            justify-content: center;
            border: 1px solid black;
            padding: 14px;
            border-radius: 10px;
        }

        form button {
            width: 255px;
            padding: 10px;
        }

        form input {
            width: 230px;
            padding: 10px;
            margin-bottom: 10px;
        }

        form h3 {
            margin-bottom: 10px;
        }
    </style>
</head>
<header>
    <nav>
        <button>

        </button>
    </nav>
</header>

<body>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <h3>S. A. E. Admin Login</h3>
        <input type="text" name="username" placeholder="Username"><br>
        <input type="text" name="password" placeholder="Password"><br>
        <button type="submit" name="btn">Submit</button>
    </form>
</body>

</html>
<?php
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    if (isset($_POST['btn'])) {
        # code...
        $name = $_POST['username'];
        $pass = $_POST['password'];
        foreach ($admins as $admin) {
            if ($name == $admin["Name"] && $pass == $admin["Password"]) {
                echo "<script>window.location.href='admin.php';</script>";
            }
        }
    }
} else {
    echo "";
}
?>