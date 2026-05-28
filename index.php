<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f4f4f4;
        color: #222;
        font-family: Arial, sans-serif;
    }

    .wrapper {
        max-width: 900px;
        margin: 40px auto;
    }

    .card-box {
        background: #ffffff;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    h2 {
        font-weight: 600;
        color: #222;
        margin-bottom: 10px;
    }

    hr {
        border: none;
        height: 1px;
        background: #ddd;
        margin: 15px 0 25px;
    }

    .form-control {
        border: none;
        border-bottom: 1px solid #bbb;
        border-radius: 0;
        background: transparent;
        box-shadow: none !important;
    }

    .form-control:focus {
        border-bottom: 1px solid #000;
    }

    label {
        font-size: 13px;
        color: #666;
        margin-bottom: 2px;
    }

    .btn-primary {
        background: #111;
        border: none;
    }

    .btn-primary:hover {
        background: #333;
    }

    .btn-secondary {
        background: #777;
        border: none;
    }

    table {
        background: white;
    }

    th {
        background: #f0f0f0;
        color: #333;
        font-weight: 600;
    }

    td, th {
        vertical-align: middle !important;
    }

    .btn-warning {
        background: #444;
        border: none;
        color: white;
    }

    .btn-warning:hover {
        background: #666;
    }

    .btn-danger {
        background: #222;
        border: none;
    }

    .btn-danger:hover {
        background: #000;
    }
</style>
</head>

<body>

<?php require "db.php"; ?>

<div class="wrapper">

<div class="card-box">

    <h2>Registration System</h2>
    <hr>

    <?php
    $Id = "";
    $Fullname = "";
    $Email = "";
    $Username = "";
    $Password = "";

    if (isset($_GET['edit_Id'])) {
        $Id = $_GET['edit_Id'];

        $sql = "SELECT * FROM info WHERE Id=$Id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            $Fullname = $row['Fullname'];
            $Email = $row['Email'];
            $Username = $row['Username'];
            $Password = $row['Password'];
        }
    }
    ?>

    <!-- FORM -->
    <form action="process.php" method="POST">

        <input type="hidden" name="Id" value="<?php echo $Id; ?>">

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" class="form-control" name="Fullname" value="<?php echo $Fullname; ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="text" class="form-control" name="Email" value="<?php echo $Email; ?>" required>
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" class="form-control" name="Username" value="<?php echo $Username; ?>" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="text" class="form-control" name="Password" value="<?php echo $Password; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <?php echo $Id ? "Update" : "Add User"; ?>
        </button>

        <?php if ($Id): ?>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>

    </form>

    <hr>

    <!-- TABLE -->
    <div class="table-responsive">
    <table class="table table-hover table-bordered">

        <tr>
            <th>Fullname</th>
            <th>Email</th>
            <th>Username</th>
            <th>Password</th>
            <th>Action</th>
        </tr>

        <?php
        $sql = "SELECT * FROM info";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['Fullname']}</td>";
            echo "<td>{$row['Email']}</td>";
            echo "<td>{$row['Username']}</td>";
            echo "<td>{$row['Password']}</td>";

            echo "<td>
                    <a href='index.php?edit_Id={$row['Id']}' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='process.php?delete_Id={$row['Id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this record?\")'>Delete</a>
            </td>";

            echo "</tr>";
        }
        ?>

    </table>
    </div>

</div>

</div>

</body>
</html>
