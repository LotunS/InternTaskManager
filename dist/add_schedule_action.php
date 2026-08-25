<?php
    $insert_schedule = $pdo->prepare("INSERT INTO `schedules`(`schedule_day_of_week`, `intern_id`) VALUES (?, ?);");
    $days = ['MON', 'TUE', 'WED', 'THU', 'FRI'];
    foreach($days as $day){
        $insert_schedule->execute([$day, $intern_id]);
    }

?>