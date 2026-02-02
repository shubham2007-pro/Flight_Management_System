<?php include '../includes/header.php'; ?>
    <section class="dashboard">
        <h1>Dashboard</h1>
        <p>Welcome to the Flight Management Dashboard. Use the links below to manage the system.</p>
        <ul>
            <li><a href="add_flight.php">Manage Flights (Add/Edit/Delete)</a></li>
            <li><a href="book_flight.php">Book a Flight</a></li>
            <li><a href="my_bookings.php">View Bookings (List/Delete)</a></li>
            <li><a href="search.php">Search Flights</a></li>
        </ul>
        <!-- Simple summaries for dashboard feel -->
        <?php
        $flight_count = $pdo->query("SELECT COUNT(*) FROM flights")->fetchColumn();
        $booking_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
        ?>
        <h2>Quick Stats</h2>
        <p>Total Flights: <?php echo $flight_count; ?></p>
        <p>Total Bookings: <?php echo $booking_count; ?></p>
    </section>
<?php include '../includes/footer.php'; ?>