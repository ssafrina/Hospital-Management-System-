
<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "staff") {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST["add_appointment"])) {

    $patient_name = $_POST["patient_name"];
    $doctor_name = $_POST["doctor_name"];
    $date = $_POST["appointment_date"];
    $time = $_POST["appointment_time"];
    $reason = $_POST["reason"];

    $sql = "INSERT INTO appointments
            (patient_name, doctor_name, appointment_date, appointment_time, reason)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sssss",
        $patient_name, $doctor_name, $date, $time, $reason
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Appointment Added Successfully!";
    } else {
        $message = "Error adding appointment!";
    }
}

if (isset($_POST["update_status"])) {

    $id = (int) $_POST["appointment_id"];
    $status = $_POST["status"];

    if (in_array($status, ["Pending", "Approved", "Completed", "Cancelled"], true)) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE appointments SET status = ? WHERE appointment_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
    }

    header("Location: appointments.php");
    exit();
}

if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM appointments WHERE appointment_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: appointments.php");
    exit();
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM appointments ORDER BY appointment_id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Appointment Management</title>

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

        input, textarea, select {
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
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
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

<h1>Appointment Management</h1>

<div class="form-box">

    <h2>Add New Appointment</h2>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Patient Name</label>
        <input type="text" name="patient_name" required>

        <label>Doctor Name</label>
        <input type="text" name="doctor_name" required>

        <label>Appointment Date</label>
        <input type="date" name="appointment_date" required>

        <label>Appointment Time</label>
        <input type="time" name="appointment_time" required>

        <label>Reason</label>
        <textarea name="reason"></textarea>

        <button type="submit" name="add_appointment">
            Add Appointment
        </button>

    </form>

</div>

<div class="table-box">

    <h2>All Appointments</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?php echo $row["appointment_id"]; ?></td>

            <td><?php echo htmlspecialchars($row["patient_name"]); ?></td>

            <td><?php echo htmlspecialchars($row["doctor_name"]); ?></td>

            <td><?php echo htmlspecialchars($row["appointment_date"]); ?></td>

            <td><?php echo htmlspecialchars($row["appointment_time"]); ?></td>

            <td><?php echo htmlspecialchars($row["reason"] ?? ""); ?></td>

            <td>

                <form method="POST">

                    <input type="hidden" name="appointment_id"
                           value="<?php echo $row["appointment_id"]; ?>">

                    <select name="status">

                        <?php
                        $statuses = ["Pending", "Approved", "Completed", "Cancelled"];

                        foreach ($statuses as $s) {
                            $selected = ($row["status"] == $s) ? "selected" : "";
                            echo "<option value='" . htmlspecialchars($s) . "' $selected>" . htmlspecialchars($s) . "</option>";
                        }
                        ?>

                    </select>

                    <button type="submit" name="update_status">
                        Update
                    </button>

                </form>

            </td>

            <td>

                <a class="delete"
                   href="appointments.php?delete=<?php echo $row["appointment_id"]; ?>"
                   onclick="return confirm('Delete this appointment?')">
                   Delete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
