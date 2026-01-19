<?php
  // This part handles the form submission
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $trip_type = $_POST['trip_type'];
      $from = $_POST['from'];
      $to = $_POST['to'];
      $depart_date = $_POST['depart_date'];
      $adult = $_POST['adult'];
      $class = $_POST['class'];
      
      // Redirect to booked.php with POST data
      // Since action is booked.php, it will go there
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="passengerHome.css">
</head>
<body>

<div class="search-container">
    <form action="booked.php" method="POST" class="search-bar">
        <div class="trip-type">
            <label for="trip_type">Trip Type</label>
            <select name="trip_type" id="trip_type">
                <option value="one-way">One way</option>
                <option value="return">Return</option>
            </select>
        </div>

        <div class="input-group">
            <label>From</label>
            <input type="text" name="from" placeholder="Country, city " required>
        </div>
        
        <div class="input-group">
            <label>To</label>
            <input type="text" name="to" placeholder="Country, city " required>
        </div>

        <div class="input-group">
            <label>Depart</label>
            <input type="text" name="depart_date" placeholder="Add date" onfocus="(this.type='date')" required>
        </div>

       
        <div class="input-group">
    <label>Travellers and cabin class</label>

    <!-- Adults (18+) -->
    <input type="number" name="adults" placeholder="Adults (18+)" min="0" max="20" value="1" required>

    <!-- Children (under 18) -->
    <input type="number" name="children" placeholder="Children (under 18)" min="0" max="20" value="0" required>

    <!-- Cabin Class -->
    <select name="class" required>
        <option value="">Cabin Class</option>
        <option value="Economy">Economy</option>
        <option value="Business">Business</option>
    </select>
</div>


        <button type="submit" class="search-btn">Search</button>
    </form>
</div>

</body>
</html>