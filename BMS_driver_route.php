<?php 
session_start();
include 'BMS_header.php'; 
include 'conn.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'driver') {
    header('Location: index.php');
    exit;
}

date_default_timezone_set('Asia/Kuala_Lumpur');

$driver_id = $_SESSION['user_id'];

// Get current time and date
$current_time = date('H:i:s');
$current_date = date('Y-m-d');

// Get driver's assigned bus
$bus_query = "SELECT bus_id FROM bus WHERE driver_id = '$driver_id'";
$bus_result = mysqli_query($con, $bus_query);
$bus = mysqli_fetch_assoc($bus_result);
$bus_id = $bus['bus_id'] ?? null;

// Variables for display
$from_station = '';
$to_station = '';
$route_id = null;
$schedule_id = null;
$roads = [];
$total_distance = 0;
$eta = '';
$students_on_board = 0;
$max_capacity = 44;

// If driver has a bus, find the current/upcoming schedule
if ($bus_id) {
    // Find the closest schedule within next 30 minutes or currently active
    $query = "SELECT * FROM bus_schedule 
              WHERE bus_id = '$bus_id' 
              AND date = '$current_date' 
              AND (
                (time <= '$current_time' AND TIME_TO_SEC(TIMEDIFF('$current_time', time)) <= 1800) -- Within last 30 min
                OR 
                (time > '$current_time' AND TIME_TO_SEC(TIMEDIFF(time, '$current_time')) <= 1800) -- Within next 30 min
              )
              ORDER BY ABS(TIME_TO_SEC(TIMEDIFF(time, '$current_time')))
              LIMIT 1";
    
    $schedule_result = mysqli_query($con, $query);
    
    if (mysqli_num_rows($schedule_result) > 0) {
        $schedule = mysqli_fetch_assoc($schedule_result);
        $schedule_id = $schedule['schedule_id'];
        $from_station = $schedule['initial_station'];
        $to_station = $schedule['terminal_station'];
        
        // Find the route for this schedule
        $route_query = "SELECT * FROM route 
                       WHERE initial_station = '$from_station' 
                       AND terminal_station = '$to_station'
                       AND status = 'Active' 
                       LIMIT 1";
        $route_result = mysqli_query($con, $route_query);
        
        if (mysqli_num_rows($route_result) > 0) {
            $route = mysqli_fetch_assoc($route_result);
            $route_id = $route['route_id'];
            
            // Get roads for this route
            $roads_query = "SELECT rr.road_id, r.road_name, r.road_length 
                           FROM `route-road` rr 
                           JOIN road r ON rr.road_id = r.road_id 
                           WHERE rr.route_id = $route_id 
                           ORDER BY rr.road_order";
            $roads_result = mysqli_query($con, $roads_query);
            
            while ($road = mysqli_fetch_assoc($roads_result)) {
                $roads[] = $road;
                $total_distance += $road['road_length'];
            }
            
            // Calculate ETA (assuming average speed of 40 km/h)
            $average_speed = 40; // km/h
            if ($total_distance > 0) {
                $travel_time_hours = $total_distance / $average_speed;
                $travel_time_minutes = round($travel_time_hours * 60);
                
                // Add travel time to current time
                $eta_timestamp = strtotime($current_time) + ($travel_time_minutes * 60);
                $eta = date('h:i a', $eta_timestamp);
            }
            
            // Count students on board for this schedule
            $students_query = "SELECT COUNT(*) as count FROM `seat-student` 
                              WHERE schedule_id = $schedule_id 
                              AND status = 'Attend'";
            $students_result = mysqli_query($con, $students_query);
            $students_data = mysqli_fetch_assoc($students_result);
            $students_on_board = $students_data['count'];
        }
    }
}

// Handle student ID entry
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['student_id']) && $schedule_id) {
    $student_id = mysqli_real_escape_string($con, $_POST['student_id']);
    
    // Check if student exists
    $student_check = "SELECT * FROM student WHERE student_id = '$student_id'";
    $student_result = mysqli_query($con, $student_check);
    
    if (mysqli_num_rows($student_result) == 0) {
        $message = "Error: Student ID does not exist.";
    } else {
        // Check if student is already on board
        $on_board_check = "SELECT * FROM `seat-student` 
                          WHERE student_id = '$student_id' 
                          AND schedule_id = $schedule_id 
                          AND status = 'Attend'";
        $on_board_result = mysqli_query($con, $on_board_check);
        
        if (mysqli_num_rows($on_board_result) > 0) {
            $message = "Error: Student is already on board.";
        } else {
            // Check for reserved seats first
            $reserved_query = "SELECT * FROM `seat-student` 
                              WHERE schedule_id = $schedule_id 
                              AND status = 'reserved' 
                              AND student_id = '$student_id' 
                              LIMIT 1";
            $reserved_result = mysqli_query($con, $reserved_query);
            
            if (mysqli_num_rows($reserved_result) > 0) {
                // Update reserved seat to on_board
                $update_query = "UPDATE `seat-student` 
                                SET status = 'Attend' 
                                WHERE schedule_id = $schedule_id 
                                AND student_id = '$student_id' 
                                AND status = 'reserved' 
                                LIMIT 1";
                mysqli_query($con, $update_query);
                $message = "Success: Reserved student marked as on board.";
            } else {
                // Check if there are available seats
                $total_on_board = "SELECT COUNT(*) as count FROM `seat-student` 
                                  WHERE schedule_id = $schedule_id 
                                  AND status IN ('Attend', 'reserved')";
                $total_result = mysqli_query($con, $total_query);
                $total_data = mysqli_fetch_assoc($total_result);
                $total_occupied = $total_data['count'];
                
                if ($total_occupied >= $max_capacity) {
                    $message = "Error: Bus is at full capacity.";
                } else {
                    // Find available seat (simple implementation - in real app you'd track specific seats)
                    $insert_query = "INSERT INTO `seat-student` (student_id, schedule_id, status) 
                                    VALUES ('$student_id', $schedule_id, 'Attend')";
                    mysqli_query($con, $insert_query);
                    $message = "Success: Student added to bus.";
                }
            }
            
            // Refresh students count
            $students_query = "SELECT COUNT(*) as count FROM `seat-student` 
                              WHERE schedule_id = $schedule_id 
                              AND status = 'Attend'";
            $students_result = mysqli_query($con, $students_query);
            $students_data = mysqli_fetch_assoc($students_result);
            $students_on_board = $students_data['count'];
            
            // Refresh page after successful entry
            if (strpos($message, 'Success') !== false) {
                header("Location: BMS_driver_route.php");
                exit();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Route Preview</title>

<style>
*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#08b7f0;
}

/* ===== Layout ===== */
.container{
    display:flex;
    gap:30px;
    padding:30px;
}

/* ===== Main Card ===== */
.main{
    flex:3;
    background:#fff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

/* ===== Return Button ===== */
.back-btn{
    font-weight:bold;
    text-decoration:none;
    color:#333;
    margin-bottom:10px;
    display:inline-block;
    font-size:14px;
}

/* ===== Route Info ===== */
.route-info {
    background: #f0f8ff;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: bold;
    text-align: center;
    border-left: 4px solid #00c8ff;
}

.route-info span {
    color: #0056b3;
}

h2{
    margin-bottom:10px;
}

/* ===== Form ===== */
.form-row{
    display:flex;
    gap:40px;
    margin-bottom:20px;
    align-items:center;
}

label{
    font-weight:bold;
    margin-right:10px;
}

select{
    padding:6px 10px;
    border-radius:6px;
}

/* ===== Map Area ===== */
.map{
    display:flex;
    border:2px dashed #ccc;
    border-radius:16px;
    padding:20px;
    margin-top:10px;
}

.diagram{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
}

.caption{
    display: flex;
    align-items: center;
    flex-direction: column;
    justify-content: center;
    flex: 1;
    font-size: 100%;
}

.capwords{
    margin:2px;
    font-size:14px;
    font-weight:bold;
}

/* ===== Triangle Diagram ===== */
.triangle-container{
    position:relative;
    width:300px;
    height:260px;
}

/* Destinations */
.destination{
    position:absolute;
    font-weight:bold;
    background:#fff;
    padding:5px 10px;
    border-radius:5px;
    border: 1px solid #ccc;
    z-index: 10;
}

.top-destination{
    top:0;
    left:50%;
    transform:translateX(-50%);
}

.left-destination{
    bottom:0;
    left:0;
    transform:translateX(-50%);
}

.right-destination{
    bottom:0;
    right:0;
    transform:translateX(50%);
}

/* ===== Road Buttons ===== */
.road{
    width: 100px;
    height: 5px;
    margin: 0;
    border-radius: 3px;
    border: none;
    background: #d9d9d9;
    font-weight:bold;
    cursor:pointer;
    position: absolute;
    transform-origin: 0 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: #333;
    z-index: 5;
    transition: all 0.3s ease;
}

.road.active {
    background: #00c8ff !important;
    box-shadow: 0 0 5px rgba(0, 200, 255, 0.5);
}

.road.g {top: 127px;left: 97px;transform: rotate(-60deg);}
.road.h {top: 130px;left: 100px;transform: rotate(0deg);}
.road.i {top: 41px;left: 155px;transform: rotate(60deg);}
.road.c {top: 224px;left: 42px;transform: rotate(-60deg);}
.road.d {top: 135px;left: 100px;transform: rotate(60deg);}
.road.e {top: 221px;left: 150px;transform: rotate(-60deg);}
.road.f {top: 135px;left: 208px;transform: rotate(60deg);}
.road.a {top: 225px;left: 46px;transform: rotate(0deg);}
.road.b {top: 225px;left: 155px;transform: rotate(0deg);}

/* ===== Student Entry Form ===== */
.student-entry {
    background: #fff;
    border-radius: 20px;
    padding: 20px;
    margin-top: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,.2);
}

.student-entry h3 {
    margin-bottom: 15px;
    color: #0056b3;
}

.student-form {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.student-form input {
    flex: 1;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
}

.student-form button {
    background: #5cff00;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
}

.student-form button:hover {
    background: #52e600;
}

/* ===== Messages ===== */
.message {
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
    font-weight: bold;
}

.message.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.message.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* ===== Info Card ===== */
.info-card{
    background:#fff;
    border-radius:20px;
    padding:20px;
    margin-top:20px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

.info-card h3{
    margin-bottom:10px;
    color: #0056b3;
}

.info-card h2 {
    color: #00c8ff;
    font-size: 36px;
    margin: 10px 0;
}

/* =========================
   DRIVER MOBILE VIEW FIX
   ========================= */

@media screen and (max-width: 1024px) {
    /* Map becomes vertical */
    .map{
        flex-direction:column;
        gap:20px;
    }
}

@media screen and (max-width: 768px){
    /* Force single-column layout */
    .container{
        flex-direction:column !important;
        padding:15px !important;
    }

    .main{
        width:100% !important;
        padding:20px !important;
    }

    /* Center and scale triangle */
    .diagram{
        justify-content:center;
    }

    .triangle-container{
        transform:scale(0.85);
    }
    
    .student-form {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main">
        <a href="BMS_driver_home.php" class="back-btn">← Return to Main Menu</a>
        <h2>Route Preview</h2>
        
        <?php if ($bus_id && $from_station && $to_station): ?>
            <div class="route-info">
                Current Route: <span><?= htmlspecialchars($from_station) ?> → <?= htmlspecialchars($to_station) ?></span>
                <?php if ($schedule_id): ?>
                    <div style="font-size: 14px; color: #666; margin-top: 5px;">
                        Schedule ID: #<?= $schedule_id ?> | Time: <?= date('h:i A', strtotime($current_time)) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php elseif ($bus_id): ?>
            <div class="route-info" style="background: #fff3cd; border-color: #ff9900;">
                No active route found. Next schedule starts in more than 30 minutes.
            </div>
        <?php else: ?>
            <div class="route-info" style="background: #f8d7da; border-color: #dc3545;">
                No bus assigned. Please contact administrator.
            </div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'Success') !== false ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- ===== MAP ===== -->
        <div class="map">
            <div class="diagram">
                <div class="triangle-container">
                    <div class="destination top-destination">Fortune</div>
                    <div class="destination left-destination">APU</div>
                    <div class="destination right-destination">LRT</div>

                    <?php
                    // Road mapping
                    $road_mapping = [
                        'A' => 'road a',
                        'B' => 'road b',
                        'C' => 'road c',
                        'D' => 'road d',
                        'E' => 'road e',
                        'F' => 'road f',
                        'G' => 'road g',
                        'H' => 'road h',
                        'I' => 'road i'
                    ];
                    
                    // Check which roads are active
                    $active_roads = [];
                    foreach ($roads as $road) {
                        $road_name = strtoupper($road['road_name']);
                        if (isset($road_mapping[$road_name])) {
                            $active_roads[] = $road_mapping[$road_name];
                        }
                    }
                    
                    // Output all road buttons
                    foreach ($road_mapping as $letter => $class) {
                        $active_class = in_array($class, $active_roads) ? 'Active' : '';
                        echo "<button class='road $class $active_class'>$letter</button>";
                    }
                    ?>
                </div>
            </div>

            <div class="caption">
                <p class="capwords">A: Jalan Wangi</p>
                <p class="capwords">B: Jalan Melati</p>
                <p class="capwords">C: Jalan Mawar</p>
                <p class="capwords">D: Jalan Kenanga</p>
                <p class="capwords">E: Jalan Dahlia</p>
                <p class="capwords">F: Jalan Teratai</p>
                <p class="capwords">G: Jalan Anggerik</p>
                <p class="capwords">H: Jalan Cempaka</p>
                <p class="capwords">I: Jalan Seroja</p>
            </div>
        </div>
    </div>

    <!-- ===== SIDEBAR ===== -->
    <div style="width: 300px;">
        <?php include 'BMS_driver_sidebar.php'; ?>

        <div class="info-card">
            <h3>ETA: <?= $eta ?: '--:--' ?></h3>
            <p><?= round($travel_time_minutes ?? 0) ?> min &nbsp;&nbsp; <?= round($total_distance, 1) ?> km</p>
            <br>
            <h2><?= $students_on_board ?> / <?= $max_capacity ?></h2>
            <p>Students On Board</p>
        </div>
        
        <?php if ($schedule_id): ?>
        <div class="student-entry">
            <h3>Student Boarding</h3>
            <form method="POST" class="student-form">
                <input type="text" name="student_id" placeholder="Enter Student ID" required 
                       maxlength="5" pattern="[A-Z0-9]{5}" title="5 character ID">
                <button type="submit">Add</button>
            </form>
            <p style="font-size: 12px; color: #666; text-align: center;">
                Enter student ID to mark as on board
            </p>
        </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>