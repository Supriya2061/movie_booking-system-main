<?php
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit;
}

$booking_success = false;
$booked_seats_display = '';
$booked_total_display = 0;
$movie_name_display = '';
$show_datetime_display = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'] ?? null;
    $movie_id = (int)($_POST['movie_id'] ?? 0);
    $seat_numbers = trim($_POST['seat_numbers'] ?? '');
    $show_date = $_POST['show_date'] ?? null;
    $show_time = $_POST['show_time'] ?? null;

    if (!$user_id || $movie_id <= 0 || $seat_numbers === '' || !$show_date || !$show_time) {
        echo "<script>alert('Please select seats and show time.'); window.location='user.php';</script>";
        exit;
    }

    // Requested seats array
    $requested = array_values(array_filter(array_map('trim', explode(',', $seat_numbers))));

    // Fetch already booked seats for this movie & show
    $stmt = $pdo->prepare("SELECT seat_numbers FROM bookings WHERE movie_id = ? AND show_date = ? AND show_time = ?");
    $stmt->execute([$movie_id, $show_date, $show_time]);
    $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $booked = [];
    foreach ($rows as $r) {
        if ($r === '') continue;
        $booked = array_merge($booked, array_map('trim', explode(',', $r)));
    }
    $booked = array_unique($booked);

    // Check conflicts
    $conflict = array_intersect($requested, $booked);
    if ($conflict) {
        echo "<script>alert('Seats (" . implode(', ', $conflict) . ") are already booked. Please choose others.'); window.location='user.php';</script>";
        exit;
    }

    // Tier pricing
    $tierPrices = ['A'=>150,'B'=>250,'C'=>350,'D'=>500,'E'=>700];
    $total = 0;
    foreach ($requested as $s) {
        $row = strtoupper(substr($s,0,1));
        $total += $tierPrices[$row] ?? 150;
    }

    // Fetch movie name
    $stmt = $pdo->prepare("SELECT name FROM movies WHERE id = ?");
    $stmt->execute([$movie_id]);
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);
    $movie_name_display = $movie['name'] ?? 'Unknown Movie';
    $show_datetime_display = date('d M Y, h:i A', strtotime("$show_date $show_time"));

    try {
        $seats_count = count($requested);
        $stmt = $pdo->prepare("
            INSERT INTO bookings (user_id, movie_id, show_date, show_time, seats, seat_numbers, total_amount, booking_time)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$user_id, $movie_id, $show_date, $show_time, $seats_count, implode(',', $requested), $total]);

        $booking_success = true;
        $booked_seats_display = implode(', ', $requested);
        $booked_total_display = $total;

    } catch (Exception $e) {
        error_log("Booking insert failed: " . $e->getMessage());
        echo "<script>alert('Failed to book seats. Try again.'); window.location='user.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmation</title>
<style>
body { font-family: "Segoe UI", Roboto, Arial, sans-serif; background: rgba(0,0,0,0.6); margin:0; }
.modal { display:flex; align-items:center; justify-content:center; height:100vh; }
.modal-content { background:#fff; border-radius:12px; width:90%; max-width:500px; padding:30px; text-align:center; position:relative; box-shadow:0 8px 20px rgba(0,0,0,0.3); }
h2 { color:#28a745; margin-bottom:10px; }
p { color:#444; margin:8px 0; }
.btn { display:inline-block; padding:10px 20px; background:#007bff; color:white; border-radius:6px; text-decoration:none; transition:0.2s; }
.btn:hover { background:#0056b3; }
.close-btn { position:absolute; right:16px; top:16px; background:linear-gradient(135deg,#ff4d4d,#b30000); border:none; color:#fff; padding:8px 12px; border-radius:50%; font-size:16px; cursor:pointer; box-shadow:0 3px 6px rgba(0,0,0,0.2); transition:0.2s ease; }
.close-btn:hover { transform:scale(1.1); background:linear-gradient(135deg,#ff1a1a,#990000); }
</style>
</head>
<body>
<div class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="window.location='user.php'">&times;</button>
        <?php if ($booking_success): ?>
            <canvas id="confettiCanvas" style="position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;"></canvas>
            <h2>🎉 Booking Successful!</h2>
            <p><strong>Movie:</strong> <?= htmlspecialchars($movie_name_display) ?></p>
            <p><strong>Show Date & Time:</strong> <?= htmlspecialchars($show_datetime_display) ?></p>
            <p><strong>Seats:</strong> <?= htmlspecialchars($booked_seats_display) ?></p>
            <p><strong>Total Price:</strong> Rs. <?= number_format($booked_total_display, 2) ?></p>
            <a href="user.php" class="btn">Back to Dashboard</a>
        <?php else: ?>
            <h2 style="color:red;">Booking Failed</h2>
            <p>Something went wrong. Please try again.</p>
            <a href="user.php" class="btn">Try Again</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($booking_success): ?>
<script>
const canvas = document.getElementById('confettiCanvas');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;
const confetti = [];
for (let i=0;i<150;i++){
    confetti.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height- canvas.height,r:Math.random()*6+3,dx:Math.random()*2-1,dy:Math.random()*4+2,color:`hsl(${Math.random()*360},100%,60%)`});
}
function draw(){ctx.clearRect(0,0,canvas.width,canvas.height); confetti.forEach(c=>{ctx.beginPath(); ctx.arc(c.x,c.y,c.r,0,2*Math.PI); ctx.fillStyle=c.color; ctx.fill();});}
function update(){confetti.forEach(c=>{c.x+=c.dx; c.y+=c.dy; if(c.y>canvas.height) c.y=-10;});}
function animate(){draw(); update(); requestAnimationFrame(animate);}
animate();
</script>
<?php endif; ?>
</body>
</html>
