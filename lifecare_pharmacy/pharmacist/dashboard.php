<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
ensure_pharmacist();
require_once __DIR__ . '/pharmacist_header.php';
?>

<div class="hero">
    <h1>Welcome, Pharmacist!</h1>
    <p>Manage prescriptions, track stock, and view orders efficiently.</p>
</div>

<div class="grid">
    <a href="#" class="card">
        <div class="img"><img src="../assets/images/orders.png" alt="Orders"></div>
        <div class="content">
            <h3>View Orders</h3>
            <p>See all customer orders and verify prescriptions quickly.</p>
            <span class="badge">New</span>
        </div>
    </a>

    <a href="#" class="card">
        <div class="img"><img src="../assets/images/prescriptions.png" alt="Prescriptions"></div>
        <div class="content">
            <h3>Verify Prescriptions</h3>
            <p>Check prescriptions for accuracy before dispensing medicine.</p>
            <span class="stock in-stock">In Stock</span>
        </div>
    </a>

    <a href="#" class="card">
        <div class="img"><img src="../assets/images/stock.png" alt="Stock"></div>
        <div class="content">
            <h3>Update Stock</h3>
            <p>Manage inventory and update medicine availability in real-time.</p>
            <span class="stock limited-stock">Limited</span>
        </div>
    </a>

    <a href="#" class="card">
        <div class="img"><img src="../assets/images/reports.png" alt="Reports"></div>
        <div class="content">
            <h3>Reports</h3>
            <p>View sales and inventory reports for insights and planning.</p>
            <span class="stock out-stock">Out of Stock</span>
        </div>
    </a>
</div>

<a class="btn" href="logout.php">Logout</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
