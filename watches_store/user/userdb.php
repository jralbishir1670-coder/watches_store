<?php include 'user_inc/user_header.php';



?>

<!-- side nav -->
<?php include 'user_inc/user_nav.php'; ?>


<main class="main-content">
    <h2>Welcome to Your Dashboard</h2>
    <p>
        <strong>Username:</strong>
        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
    </p>
    <p>
        <strong>Email:</strong>
        <?php echo htmlspecialchars($_SESSION['user_email']); ?>
    </p>
</main>


</body>

</html>