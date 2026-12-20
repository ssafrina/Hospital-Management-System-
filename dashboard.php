
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "staff") {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Dashboard - MediCare</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background-color: #f5f0ff;
        }

        .navbar {
            background-color: purple;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            padding: 30px;
        }

        .welcome {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: purple;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px #ddd;
        }

        .card h3 {
            color: purple;
        }

        .card p {
            color: gray;
        }

        .card a {
            display: inline-block;
            background-color: purple;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
        }

        .card a:hover {
            background-color: #6a0dad;
        }

        .logout {
            color: white;
            text-decoration: none;
            background-color: #8e44ad;
            padding: 10px 18px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>MediCare Hospital</h2>

        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="container">

        <div class="welcome">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h2>
            <p>Staff Dashboard - Hospital Management System</p>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Patient Management</h3>
                <p>Manage patient details.</p>
                <a href="patients.php">View Patients</a>
            </div>

            <div class="card">
                <h3>Doctor Management</h3>
                <p>Manage doctor information.</p>
                <a href="doctors.php">View Doctors</a>
            </div>

            <div class="card">
                <h3>Appointments</h3>
                <p>Manage patient appointments.</p>
                <a href="appointments.php">View Appointments</a>
            </div>

            <div class="card">
                <h3>Staff Management</h3>
                <p>Manage hospital staff.</p>
                <a href="staff.php">View Staff</a>
            </div>

            <div class="card">
                <h3>Billing Management</h3>
                <p>Manage patient bills.</p>
                <a href="#">View Bills</a>
            </div>

            <div class="card">
                <h3>Reports</h3>
                <p>View hospital reports.</p>
                <a href="#">View Reports</a>
            </div>

        </div>

    </div>

</body>
</html>
