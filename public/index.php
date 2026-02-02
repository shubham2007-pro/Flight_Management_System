<?php
// public/index.php
require_once '../includes/functions.php';
require_once '../config/db.php';

include '../includes/header.php';
?>

<div class="hero">
    <div>
        <h1>Welcome to Bird FMS</h1>
        <p>Book flights to beautiful destinations across Nepal</p>
    </div>
</div>

<div class="card" style="margin-top: -50px; position: relative; z-index: 10; padding: 30px;">
    <h2>Find Floors</h2>
    <form action="search.php" method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        
        <div class="form-group" style="flex: 1; min-width: 200px; position: relative;">
            <label>From</label>
            <input type="text" id="source_input" name="source_name" placeholder="Departure Airport" autocomplete="off">
            <input type="hidden" id="source_id" name="source_id">
            <div id="source_list" class="autocomplete-items"></div>
        </div>

        <div class="form-group" style="flex: 1; min-width: 200px; position: relative;">
            <label>To</label>
            <input type="text" id="dest_input" name="dest_name" placeholder="Destination Airport" autocomplete="off">
            <input type="hidden" id="dest_id" name="destination_id">
            <div id="dest_list" class="autocomplete-items"></div>
        </div>

        <div class="form-group" style="flex: 1; min-width: 150px;">
            <label>Date</label>
            <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary" style="height: 48px; margin-bottom: 0;">Search Flights</button>
        </div>
    </form>
</div>

<div class="container" style="margin-top: 50px;">
    <h2>Featured Destinations</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
        <!-- Static placeholders for now -->
        <div class="card">
            <h3>Pokhara</h3>
            <p>Experience the city of lakes.</p>
        </div>
        <div class="card">
            <h3>Lukla</h3>
            <p>Gateway to Everest.</p>
        </div>
        <div class="card">
            <h3>Mustang</h3>
            <p>Hidden kingdom of the Himalayas.</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
