<?php
require "db.php";


// DELETE
if (isset($_GET['delete_Id'])) {

    $Id = $_GET['delete_Id'];

    $sql = "DELETE FROM info WHERE Id=$Id";
    $conn->query($sql);

    header("Location: index.php");
    exit();
}


// INSERT / UPDATE
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Id = $_POST['Id'] ?? '';
    $Fullname = $_POST['Fullname'];
    $Email = $_POST['Email'];
    $Username = $_POST['Username'];
    $Password = $_POST['Password'];

    if (!empty($Id)) {

        // UPDATE
        $sql = "UPDATE info
            SET Fullname='$Fullname',
            Email='$Email',
            Username='$Username',
            Password='$Password'
            WHERE Id=$Id";

    } else {
        $sql = "INSERT INTO info (Fullname, Email, Username, Password)
                VALUES ('$Fullname', '$Email', '$Username', '$Password')";
    }

    $conn->query($sql);

    header("Location: index.php");
    exit();
}
$conn->close();
?>
