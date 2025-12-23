<?php
require 'config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header('Location: login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $id = (int)$_POST['id'];

    // ✅ Check if bookings exist
    $check = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE movie_id = ?");
    $check->execute([$id]);

    if($check->fetchColumn() > 0){
        echo "<script>
            alert('❌ Cannot delete movie. Bookings already exist.');
            window.location='admin.php';
        </script>";
        exit;
    }

    // Delete image
    $stmt = $pdo->prepare("SELECT image FROM movies WHERE id=?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if($row && $row['image'] && file_exists('images/'.$row['image'])){
        unlink('images/'.$row['image']);
    }

    // Delete movie
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id=?");
    $stmt->execute([$id]);

    header('Location: admin.php');
    exit;
}
