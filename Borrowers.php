<?php
session_start();
// Database Configuration
$servername = "localhost";
$username = "root";
$password = "";
// CONNECTED TO: data_chemistry
$database = "data_chemistry"; 

// Create Connection
$connection = new mysqli($servername, $username, $password, $database);

// Check Connection
if($connection->connect_error){
    die("Connection Failed: " . $connection->connect_error);
}

$sql = "SELECT c.*, i.quantity AS item_quantity FROM clients c LEFT JOIN items i ON c.Item_Borrowed = i.item ORDER BY c.Date DESC";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Borrowers - StoChem</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    
    <style>
        :root { --stochem-navy: #001d3d; --stochem-blue: #003566; --stochem-accent: #0077b6; }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .bg-stochem-dark { background-color: var(--stochem-navy) !important; }
        .sb-sidenav-dark { background: linear-gradient(180deg, var(--stochem-navy) 0%, #000814 100%); }
        .custom-glass-card { background: #ffffff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; }
        .nav-link.active { background-color: rgba(255, 255, 255, 0.1); border-left: 4px solid var(--stochem-accent); }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-stochem-dark shadow">
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <a class="navbar-brand ps-3 d-flex align-items-center fw-bold fs-4" href="Dashboard.php">
    <img src="assets\img\stochem logo.png" alt="Logo" width="30" height="30" class="d-inline-block align-top me-2">
    <span>StoChem <span class="text-info">System</span></span>
        
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading text-white-50">Core</div>
                        <a class="nav-link" href="Dashboard.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-line text-info"></i></div>DASHBOARD
                        </a>
                        <a class="nav-link" href="Available_items.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-vials text-info"></i></div>EQUIPMENTS
                        </a>
                        <a class="nav-link active text-white" href="Borrowers.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-tag text-info"></i></div>BORROWERS
                        </a>
                        <a class="nav-link" href="charts.php"><div class="sb-nav-link-icon"><i class="fas fa-file-alt text-info"></i></div>REPORTS</a>
                        <a class="nav-link" href="Aboutus.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-info-circle text-info"></i></div>ABOUT US
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <span class="text-info fw-bold"><?php echo isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Admin'; ?></span>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4 fw-bold" style="color: var(--stochem-navy);">Client Borrow Records</h1>
                    <hr class="mb-4">

                    <div class="card custom-glass-card mb-4">
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Section</th> <th>Age</th>
            <th>Item Borrowed</th>
            <th>Qty</th>
            <th>Date Borrowed</th>
            <th>Return Date</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT * FROM clients ORDER BY Date DESC";
        $result = $connection->query($query);

        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['First_Name'] . "</td>";
            echo "<td>" . $row['Last_Name'] . "</td>";
            echo "<td>" . $row['Section'] . "</td>"; // <--- I-display ang Section dito
            echo "<td>" . $row['Age'] . "</td>";
            echo "<td>" . $row['Item_Borrowed'] . "</td>";
            echo "<td>" . $row['quantity_borrowed'] . "</td>";
            echo "<td>" . $row['Date'] . "</td>";
            echo "<td>" . $row['returnDate'] . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <footer class="py-4 bg-white mt-auto border-top">
                <div class="container-fluid px-4 text-center small text-muted">
                    Copyright &copy; StoChem Inventory 2026
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                });
            }
            const datatablesSimple = document.getElementById('datatablesSimple');
            if (datatablesSimple) {
                new simpleDatatables.DataTable(datatablesSimple);
            }
        });
    </script>
</body>
</html>