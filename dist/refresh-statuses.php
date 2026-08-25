<?php

function refresh_tasks_statuses($pdo, $ids, $status_name): void
{
    if ($status_name === 'Pending' || $status_name === 'Paused') {
        $stmt = $pdo->prepare("UPDATE tasks
            SET task_status_id = (
            SELECT task_status_id FROM task_statuses WHERE task_status_name = ?)
            ");
        $stmt->execute('');
    }
}
