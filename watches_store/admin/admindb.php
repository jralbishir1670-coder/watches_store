<?php include 'admin_inc/admin_header.php'; ?>


<!-- Sidebar Navigation -->
<?php include 'admin_inc/admin_nav.php'; ?>

<!-- Main Content -->
<main class="dashboard-main">
    <h2>Welcome to Your Dashboard</h2>
    <p>
        <strong>Username:</strong>
        <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
    </p>
    <p>
        <strong>Email:</strong>
        <?php echo htmlspecialchars($_SESSION['admin_email']); ?>
    </p>
</main>



</body>

</html>