<?php

$allowedTransitions = [
    'intern_statuses' => [
        'Pending' => [
            'Completed' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Failed' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Canceled' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Paused' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled',
                    'Paused'
                ]
            ]
        ],
        'In Progress' => [
            'Pending' => [
                'assigned_task_statuses' => [
                    'Assigned',
                    'Completed',
                    'Failed',
                    'Canceled',
                    'Paused'
                ]
            ],
            'Completed' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Failed' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Canceled' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Paused' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled',
                    'Paused'
                ]
            ]
        ]
    ],
    'task_statuses' => [
        'Pending' => [
            'Completed' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Failed' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Canceled' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Paused' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled',
                    'Paused'
                ]
            ]
        ],
        'Assigned' => [
            'Pending' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled',
                    'Paused'
                ]
            ],
            'Completed' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Failed' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Canceled' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled'
                ]
            ],
            'Paused' => [
                'assigned_task_statuses' => [
                    'Completed',
                    'Failed',
                    'Canceled',
                    'Paused'
                ]
            ]
        ]
    ]
];


function canTransition($table, $from, $to, $otherStatuses)
{
    global $allowedTransitions;

    // If no rule exists for this transition, allow it
    if (!isset($allowedTransitions[$table][$from][$to])) {
        return [
            'allowed' => true,
            'extra_status_ids' => []
        ];
    }

    $conditions = $allowedTransitions[$table][$from][$to];

    foreach ($conditions as $requiredTable => $requiredStatuses) {

        // If the required table is not provided in $otherStatuses, allow transition
        if (!isset($otherStatuses[$requiredTable])) {
            return [
                'allowed' => true,
                'extra_status_ids' => []
            ];
        }

        // Collect extra status IDs
        $notMatchingIds = [];
        foreach ($otherStatuses[$requiredTable] as $status) {
            if (!in_array($status['status_name'], $requiredStatuses, true)) {
                $notMatchingIds[] = $status['status_id'];
            }
        }

        // If there are extra statuses, block transition and return IDs
        if (!empty($notMatchingIds)) {
            return [
                'allowed' => false,
                'extra_status_ids' => $notMatchingIds
            ];
        }
    }

    // All checks passed
    return [
        'allowed' => true,
        'extra_status_ids' => []
    ];
}
