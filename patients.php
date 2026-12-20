
<?php
require_once "database.php";
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "staff") {
    header("Location: index.php");
    exit();
}

if (isset($_POST["add_patient"])) {

    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $address = $_POST["address"];

    $sql = "INSERT INTO patients (name, age, gender, phone, email, address)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sissss",
        $name, $age, $gender, $phone, $email, $address
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Patient Added Successfully!";
    } else {
        $message = "Error adding patient!";
    }
}

if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];

    $stmt = mysqli_prepare($conn, "DELETE FROM patients WHERE patient_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: patients.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM patients ORDER BY patient_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Management</title>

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

        input, select, textarea {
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
            min-width: 700px;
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

<h1>Patient Management</h1>

<div class="form-box">

    <h2>Add New Patient</h2>

    <?php if (isset($message)) { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Patient Name</label>
        <input type="text" name="name" required>

        <label>Age</label>
        <input type="number" name="age" min="0" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label>Phone Number</label>
        <input type="text" name="phone">

        <label>Email</label>
        <input type="email" name="email">

        <label>Address</label>
        <textarea name="address"></textarea>

        <button type="submit" name="add_patient">
            Add Patient
        </button>

    </form>

</div>

<div class="table-box">

    <h2>All Patients</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row["patient_id"]; ?></td>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo $row["age"]; ?></td>
            <td><?php echo htmlspecialchars($row["gender"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($row["phone"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($row["email"] ?? ""); ?></td>

            <td>
                <a class="delete"
                   href="patients.php?delete=<?php echo $row["patient_id"]; ?>"
                   onclick="return confirm('Delete this patient?')">
                   Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
