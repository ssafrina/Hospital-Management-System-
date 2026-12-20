
<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "staff") {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST["add_doctor"])) {

    $name = $_POST["name"];
    $specialization = $_POST["specialization"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $experience = $_POST["experience"];

    $sql = "INSERT INTO doctors (name, specialization, phone, email, experience)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssssi",
        $name, $specialization, $phone, $email, $experience
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Doctor Added Successfully!";
    } else {
        $message = "Error adding doctor!";
    }
}

if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $stmt = mysqli_prepare($conn, "DELETE FROM doctors WHERE doctor_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: doctors.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_id DESC");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Doctor Management</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial;
            background-color: #f5f0ff;
            margin: 0;
            padding: 25px;
        }

        h1, h2 {
            color: purple;
        }

        .form-box, .table-box {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            background-color: purple;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: purple;
            color: white;
        }

        .table-box {
            overflow-x: auto;
        }

        .delete {
            color: red;
        }

        .back {
            color: purple;
            text-decoration: none;
        }
    </style>

</head>

<body>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<h1>Doctor Management</h1>

<div class="form-box">

    <h2>Add New Doctor</h2>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Doctor Name</label>
        <input type="text" name="name" required>

        <label>Specialization</label>
        <input type="text" name="specialization" placeholder="Example: Cardiologist" required>

        <label>Phone Number</label>
        <input type="text" name="phone">

        <label>Email</label>
        <input type="email" name="email">

        <label>Experience (Years)</label>
        <input type="number" name="experience" min="0" required>

        <button type="submit" name="add_doctor">Add Doctor</button>

    </form>

</div>

<div class="table-box">

    <h2>All Doctors</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Specialization</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Experience</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row["doctor_id"]; ?></td>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["specialization"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($row["phone"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($row["email"] ?? ""); ?></td>
            <td><?php echo $row["experience"]; ?> Years</td>

            <td>
                <a class="delete"
                   href="doctors.php?delete=<?php echo $row["doctor_id"]; ?>"
                   onclick="return confirm('Delete this doctor?')">
                   Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
