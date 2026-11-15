<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard Demo</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

/* Sidebar */
.sidebar {
    width: 240px;
    height: 100vh;
    background: #1e293b;
    color: #fff;
    position: fixed;
    padding: 20px;
}

.sidebar h2 {
    margin-bottom: 30px;
    font-size: 22px;
}

.sidebar a {
    display: block;
    color: #cbd5e1;
    text-decoration: none;
    margin: 12px 0;
    padding: 10px;
    border-radius: 6px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #334155;
    color: #fff;
}

/* Main */
.main {
    margin-left: 260px;
    padding: 20px;
}

/* Header */
.header {
    background: #fff;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

/* Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 20px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    margin: 0;
    font-size: 16px;
    color: #64748b;
}

.card p {
    font-size: 28px;
    margin: 10px 0 0;
    font-weight: bold;
}

/* Table */
.table-container {
    margin-top: 30px;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

table th {
    background: #f1f5f9;
}

/* Button */
.btn {
    padding: 6px 12px;
    background: #3b82f6;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="#">Dashboard</a>
    <a href="#">Doctors</a>
    <a href="#">Appointments</a>
    <a href="#">Services</a>
    <a href="#">Settings</a>
</div>

<!-- Main -->
<div class="main">

    <!-- Header -->
    <div class="header">
        <h2>Dashboard Overview</h2>
        <span>👤 Admin</span>
    </div>

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            <h3>Total Doctors</h3>
            <p>12</p>
        </div>

        <div class="card">
            <h3>Total Appointments</h3>
            <p>58</p>
        </div>

        <div class="card">
            <h3>Total Patients</h3>
            <p>120</p>
        </div>

        <div class="card">
            <h3>Pending Requests</h3>
            <p>7</p>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container">
        <h3>Recent Appointments</h3>

        <table>
            <tr>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <tr>
                <td>Rahul Sharma</td>
                <td>Dr. Mehta</td>
                <td>2026-04-02</td>
                <td>Confirmed</td>
                <td><a href="#" class="btn">View</a></td>
            </tr>

            <tr>
                <td>Anjali Verma</td>
                <td>Dr. Singh</td>
                <td>2026-04-03</td>
                <td>Pending</td>
                <td><a href="#" class="btn">View</a></td>
            </tr>

            <tr>
                <td>Rohit Kumar</td>
                <td>Dr. Patel</td>
                <td>2026-04-01</td>
                <td>Completed</td>
                <td><a href="#" class="btn">View</a></td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>