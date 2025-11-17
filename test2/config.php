<?php
session_start();

$servername = "MySQL-8.0";
$username = "root";
$password = "";
$dbname = "diary";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserStats($conn, $user_id) {
    // Количество дней ведения дневника
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT DATE(time)) as days FROM thoughts WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $days = $result->fetch_assoc()['days'];
    
    // Максимальная серия дней подряд
    $stmt = $conn->prepare("SELECT time FROM thoughts WHERE user_id = ? ORDER BY time");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $dates = [];
    while ($row = $result->fetch_assoc()) {
        $dates[] = $row['time'];
    }
    
    $maxStreak = 0;
    $currentStreak = 0;
    $prevDate = null;
    
    foreach ($dates as $date) {
        $currentDate = date('Y-m-d', strtotime($date));
        if ($prevDate === null) {
            $currentStreak = 1;
        } else {
            $diff = (strtotime($currentDate) - strtotime($prevDate)) / (60 * 60 * 24);
            if ($diff == 1) {
                $currentStreak++;
            } elseif ($diff > 1) {
                $currentStreak = 1;
            }
        }
        $maxStreak = max($maxStreak, $currentStreak);
        $prevDate = $currentDate;
    }
    
    // Количество символов
    $stmt = $conn->prepare("SELECT SUM(LENGTH(text)) as chars FROM thoughts WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $chars = $result->fetch_assoc()['chars'] ?: 0;
    
    return [
        'days' => $days,
        'max_streak' => $maxStreak,
        'chars' => $chars
    ];
}
?>