<?php

    $User = $Password = $Status = "";
    $userErr = $passwordErr = $statusErr = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (empty($_POST['User'])) {
            $userErr = "User belum di isi";
        } else {
            $User = test_input($_POST['User']);
        }

        if (empty($_POST['Password'])) {
            $passwordErr = "Password belum di isi";
        } else {
            $Password = test_input($_POST['Password']);
        }

         if (empty($_POST['Status'])) {
            $statusErr = "Status belum di isi";
        } else {
            $Status = test_input($_POST['Status']);
        }

        if ($User && $Password && $Status) {
            isrt($User, $Password, $Status);
        }
    }

    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    function isrt($kode, $kompetensi,$Status) {
        include "Insert_kategori.php";
    }

?>

<form method="POST" action="" enctype="multipart/form-data">

    User:
    <input type="text" name="User" value="<?php echo $User; ?>">
    <span class="error"><?php echo $userErr; ?></span>

    <br><br>

    Password:
    <input type="text" name="Password" value="<?php echo $Password; ?>">
    <span class="error"><?php echo $passwordErr; ?></span>

    <br><br>

     Status:
    <input type="text" name="Status" value="<?php echo $Status; ?>">
    <span class="error"><?php echo $statusErr; ?></span>

    <br><br>

    <input type="submit" name="submit" value="submit">

</form>

<?php

    echo "<h2>Your Input:</h2>";
    echo $User;
    echo "<br>";
    echo $Password;
    echo "<br>";
     echo $Status;
    echo "<br>";

?>