<?php
include("../include/config.php");

// Return: all activities of one user
function getActivityTable($db, $id) {
    $sql = "SELECT *, TIME_TO_SEC(max_time) AS max_seconds FROM apk_activity WHERE user_id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Return: hmtl of one activity card, including its progress bar
function buildActivityCard($activityInfo) {
    // 15 Handle and save info of current activity to variables
    $id = $activityInfo['activity_id'];
    $max = $activityInfo['max_seconds'];
    // Prevent from inserting html code
    $name = htmlspecialchars($activityInfo['activity_name']);
    $cat = htmlspecialchars($activityInfo['category']);
    $period = htmlspecialchars($activityInfo['period']);
    $time = htmlspecialchars($activityInfo['max_time']);

    // Decide the type, 1 = positive, 0 = negative
    if ($activityInfo['type']) {
        $type = "Positive";
    }
    else {
        $type = "Negative";
    }
    // Structure of one card with progress bar
    return '<div class="card">
                <h3>'.$name.'</h3>
                <span>Category: '.$cat.'</span>
                <span>Type: '.$type.'</span>
                <span>Period: '.$period.'</span>
                <span>Max time: '.$time.'</span>
                <div class="bar-row">
                    <button type="button">Start</button>
                    <div class="track"><div class="fill"></div></div>
                    <span class="clock"></span>
                </div>
                <script>
                    initProgressBar(document.currentScript.closest(".card").querySelector(".bar-row"), '.$max.', '.$id.');
                </script>
            </div>';
}

// Return: HTML of all activity cards
function renderCards($userActivities) {
    // If user doesn't have any activities yet
    if (empty($userActivities)) {
        return '<p>No activities yet.</p>';
    }
    // Create container for all cards
    $output = '<div class="card-grid">';
    foreach ($userActivities as $activity) {
        // Call function for each card
        $output .= buildActivityCard($activity);
    }
    return $output . '</div>';
}
?>