<?php
require "extra.php";
require "WP0r.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Users</title>
    <link rel="stylesheet" href="poppins-webfont/style.css">
    <style>
        * {
            font-family: Poppins Regular;
        }

        body {
            background: #f0f0f0;
        }

        .admin-container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 8px #0002;
        }

        h2 {
            margin-bottom: 20px;
        }

        input[type=text],
        input[type=password],
        button,
        select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
            width: 100%;
        }

        button {
            background: #303fe1;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type=button] {
            background: #f0ad4e;
            border: none;
            border-radius: 10px;
            padding: 10px;
        }

        button:hover {
            background: #11d1e6;
        }

        .users-list {
            margin: 20px 0;
        }

        .msg {
            color: green;
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <h2>Admin: Add, Remove, or Edit Users</h2>
        <?php if (isset($message)) echo "<p class='msg'>$message</p>"; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="username" placeholder="Enter new username" required>
            <input type="password" name="password" placeholder="Enter password" required>
            <select name="class">
                <option value="<?php echo "SS1"; ?>"><?php echo "SS1"; ?></option>
                <option value="<?php echo "SS2"; ?>"><?php echo "SS2"; ?></option>
                <option value="<?php echo "SS3"; ?>"><?php echo "SS3"; ?></option>
            </select>
            <select name="dep">
                <option value="<?php echo $science ?>"><?php echo $science ?></option>
                <option value="<?php echo $art ?>"><?php echo $art ?></option>
            </select>
            <form method="post">
                <div>
                    <h4>Pick an optional subject</h4>
                    <select name="opt">
                        <option value="None">None</option>
                        <?php
                        foreach ($optional as $key) {
                            echo "<option value=$key>$key</option>";
                        }
                        ?>
                        <option value="<?php echo "Both" ?>">Both</option>
                    </select>
                </div>
                <p>Which Department are you in?</p>
                <input type="button" id="science" title="science" value="Science" name="science">
                <input type="button" id="art" title="art" value="Art" name="art">
                <input type="button" id="hide" title="Hide Subjects" value="Hide">
                <div style="display: none;" id="div">
                    <div>
                        <?php
                        echo "<h4>Compulsory Subjects In Science</h4>";
                        foreach ($compulsoryScience as $key) {
                            echo $key . "<br>";
                        }
                        ?>
                    </div>
                    <div>
                        <?php
                        echo "<h4>General Compulsory Subjects</h4>";
                        foreach ($compulsoryGeneral as $key) {
                            echo $key . "<br>";
                        }
                        ?>
                    </div>
                    <div>
                        <?php
                        echo "<h4>Optional Subjects</h4>";
                        foreach ($optional as $key) {
                            echo $key . "<br>";
                        }
                        ?>
                    </div>
                </div>
                <div style="display: none;" id="div2">
                    <div>
                        <?php
                        echo "<h4>Compulsory Subjects In Art</h4>";
                        foreach ($compulsoryArt as $key) {
                            echo $key . "<br>";
                        }
                        ?>
                    </div>
                    <div>
                        <?php
                        echo "<h4>General Compulsory Subjects</h4>";
                        foreach ($compulsoryGeneral as $key) {
                            echo $key . "<br>";
                        }
                        ?>
                    </div>
                    <div>
                        <?php
                        echo "<h4>Optional Subjects</h4>";
                        foreach ($optional as $key) {
                            echo $key . "<br>";
                        }
                        ?>
                    </div>
                </div>
                <br>
                <br>
                <button type="submit" name="add_user">Add User</button>
                <a href="m.php"><button>Subject Editor</button></a>
            </form>
            <div class="users-list">
                <h3>Current Users:</h3>
                <ul>
                    <?php foreach ($users as $user) {
                        echo  "<li>" . htmlspecialchars($user['Name']) . (isset($user['Password']) ?  '  (Has Password)  ' : '  (No Password)  ') . "</li>";
                    }
                    ?>
                </ul>
            </div>
            <form method="post">
                <select name="remove_username" required>
                    <option value=<?php echo $optional[0] ?>>Select user to remove</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= htmlspecialchars($user['Name']) ?>"><?= htmlspecialchars($user['Name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" name="remove_user" style="background:#e13030;">Remove User</button>
            </form>
            <form method="post">
                <select name="edit_username" required>
                    <option value=<?php echo $optional[0] ?>>Select user to change password</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= htmlspecialchars($user['Name']) ?>"><?= htmlspecialchars($user['Name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="new_password" placeholder="Enter new password" required>
                <button type="submit" name="change_password" style="background:#f0ad4e;">Change Password</button>
            </form>
            <a href="sae.html" onclick="alert('Successfully Logged Out')"><button>Log Out</button></a>
    </div>
</body>
<script>
    const div = document.getElementById('div');
    const science = document.getElementById("science");
    const div2 = document.getElementById('div2');
    science.addEventListener('click', function m() {
        div2.style.display = "none";
        div.style.display = "block";
    });

    const art = document.getElementById("art");
    art.addEventListener('click', function n() {
        div.style.display = "none";
        div2.style.display = "block";
    });

    const hide = document.getElementById("hide");
    hide.addEventListener('click', function n() {
        div.style.display = "none";
        div2.style.display = "none";
    })
</script>

</html>