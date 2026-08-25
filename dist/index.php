<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo '<script>window.location.href="login.php"</script>';
}
?>
<?php include 'common/header.php'; ?>

<main class="app-main">
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!--begin::Small Box Widget 1-->
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <div id="activeInterns" class="fs-2 fw-bold text-white">...</div>
                            <span class="d-block small">Active Interns</span>

                        </div>
                        <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z" />
                            <path d="M4 20v-1c0-2.21 3.58-4 8-4s8 1.79 8 4v1H4z" />
                        </svg>
                        <a href="interns.php"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            More info <i class="bi bi-link-45deg"></i>
                        </a>
                    </div>
                    <!--end::Small Box Widget 1-->
                </div>
                <div class="col-lg-3 col-6">
                    <!--begin::Small Box Widget 2-->
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <div id="doneInterns" class="fs-2 fw-bold text-white">...</div>

                            <span class="d-block small">Done Interns</span>
                        </div>
                        <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z" />
                            <path
                                d="M6 18v-1c0-3.31 5.69-6 12-6v1c0 2.21-4.48 4-10 4s-10-1.79-10-4v-1c6.31 0 12 2.69 12 6v1H6z" />
                        </svg>
                        <a href="interns.php"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            More info <i class="bi bi-link-45deg"></i>
                        </a>
                    </div>
                    <!--end::Small Box Widget 2-->
                </div>
                <!--end::Col-->
                <div class="col-lg-3 col-6">
                    <!--begin::Small Box Widget 3-->
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <div id="activeTasks" class="fs-2 fw-bold">...</div>

                            <span class="d-block small">Active Tasks</span>
                        </div>
                        <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M3 6h18v2H3V6zm0 5h12v2H3v-2zm0 5h6v2H3v-2z" />
                        </svg>

                        <a href="interns_tasks.php"
                            class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                            More info <i class="bi bi-link-45deg"></i>
                        </a>
                    </div>
                    <!--end::Small Box Widget 3-->
                </div>
                <!--end::Col-->
                <div class="col-lg-3 col-6">
                    <!--begin::Small Box Widget 4-->
                    <div class="small-box text-bg-danger">
                        <div class="inner">
                            <div id="assignedTasks" class="fs-2 fw-bold text-white">...</div>

                            <span class="d-block small">Pending Assigned Tasks</span>
                        </div>
                        <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10
           10-4.48 10-10S17.52 2 12 2zm1 15l-5-5 1.41-1.41L13 14.17l4.59-4.58L19 11l-6 6z" />
                        </svg>
                        <a href="interns_tasks.php"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            More info <i class="bi bi-link-45deg"></i>
                        </a>
                    </div>
                    <!--end::Small Box Widget 4-->
                </div>
                <!--end::Col-->
            </div>

            <div class="row row-gap-3">
                <div class="col-lg-6 col-12">
                    <div class="chart-container" style="position: relative; width: 100%; height: auto;">
                        <canvas id="internsTasksChart"></canvas>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="chart-container" style="position: relative; width: 100%; height: auto;">
                        <canvas id="internsSchedulesChart"></canvas>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="chart-container" style="position: relative; width: 100%; height: auto;">
                        <canvas id="topInternsBubbleChart"></canvas>
                    </div>
                </div>
                <div class="table-responsive col-lg-6 col-12">
                    <table id="tasksByStatusTable" class="table table-hover table-striped table-bordered w-100">
                        <thead class="table-dark">
                            <tr>
                                <th>Departments Tasks</th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                            <tr>
                                <th>#</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Tasks Count</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="table-responsive col-lg-6 col-12">
                    <table id="supervisorsTable" class="table table-hover table-striped table-bordered w-100">
                        <thead class="table-dark">
                            <tr>
                                <th>Supervisors Interns</th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                            <tr>
                                <th>#</th>
                                <th>Supervisor</th>
                                <th>Active Interns</th>
                                <th>Overall Tasks</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="table-responsive col-lg-6 col-12">
                    <table id="internTasksTable" class="table table-hover table-striped table-bordered w-100">
                        <thead class="table-dark">
                            <tr>
                                <th>Interns Tasks</th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                            <tr>
                                <th>#</th>
                                <th>Intern</th>
                                <th>Status</th>
                                <th>Tasks Count</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
<script>
    // <select id="internsStatusFilter" class="form-select form-select-sm ms-2"
    //     style="width: auto; display: inline-block;">
    //     <!-- options will be populated dynamically -->
    // </select>
    $(document).ready(function() {
        $.ajax({
            url: 'dashboard_data.php',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                // Update card values
                $('#activeInterns').text(data.active_interns);
                $('#doneInterns').text(data.done_interns);
                $('#assignedTasks').text(data.assigned_tasks);
                $('#activeTasks').text(data.active_tasks);

                renderTasksProgression(data.interns_tasks_progression);
                renderInternsSchedules(data.interns_schedules);
                renderTopInternsBubble(data.top_interns);

                renderTasksByStatusTable(data.departments, data.assigned_task_statuses);
                renderSupervisorsTable(data.supervisor_interns);
                renderInternTasksTable(data.interns, data.assigned_task_statuses);

                // Populate Top Urgent Tasks
                // const urgentList = $('#urgentTasksList').empty();
                // $.each(data.urgent_tasks, function (_, task) {
                //     urgentList.append(
                //         $('<li>').addClass('list-group-item').text(`${task.task_name} – ${task.priority_name} – ${task.task_started_at}`)
                //     );
                // });

                // Populate Top Interns
                // const topInternsList = $('#topInternsList').empty();
                // $.each(data.top_interns, function (_, intern) {
                //     topInternsList.append(
                //         $('<li>').addClass('list-group-item').text(`${intern.name} – ${intern.completed_tasks} tasks`)
                //     );
                // });

                // Render Chart
                // const ctx = document.getElementById('taskStatusChart').getContext('2d');
                // new Chart(ctx, {
                //     type: 'doughnut',
                //     data: {
                //         labels: data.task_status_breakdown.map(item => item.label),
                //         datasets: [{
                //             label: 'Tasks',
                //             data: data.task_status_breakdown.map(item => item.total),
                //             backgroundColor: [
                //                 '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'
                //             ],
                //             borderWidth: 1
                //         }]
                //     },
                //     options: {
                //         responsive: true,
                //         plugins: {
                //             legend: {
                //                 position: 'right'
                //             },
                //             title: {
                //                 display: true,
                //                 text: 'Task Status Breakdown'
                //             }
                //         }
                //     }
                // });
            },
            error: function(xhr, status, error) {
                console.error("Dashboard data load error:", error);
            }
        });


        const Shades = [
            '#1565C0', // vivid blue
            '#2E7D32', // vivid green
            '#AD1457', // deep pink
            '#F57C00', // bright orange
            '#6A1B9A', // purple
            '#00838F', // teal
            '#C0CA33', // lime
            '#E53935', // red
            '#FBC02D', // yellow-gold
        ];

        const hShades = [
            '#0D47A1', // darker blue
            '#1B5E20', // darker green
            '#880E4F', // darker pink
            '#E65100', // darker orange
            '#4A148C', // darker purple
            '#006064', // darker teal
            '#9E9D24', // darker lime
            '#B71C1C', // darker red
            '#F57F17', // darker yellow-gold
        ];



        function renderTasksProgression(data) {
            const labels = data.map(row => row.intern_name);
            const active = data.map(row => parseInt(row.active));
            const done = data.map(row => parseInt(row.done));

            new Chart(document.getElementById('internsTasksChart'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'Completed',
                            data: done,
                            backgroundColor: '#1565C0',
                            hoverBackgroundColor: '#0D47A1',
                            maxBarThickness: 20
                        },
                        {
                            label: 'In Progress',
                            data: active,
                            backgroundColor: '#64B5F6',
                            hoverBackgroundColor: '#42A5F5',
                            maxBarThickness: 20
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 5,
                            bottom: 5,
                            left: 5,
                            right: 5
                        }
                    },
                    plugins: {
                        legend: {
                            labels: {
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                color: '#333'
                            }
                        },
                        title: {
                            display: true,
                            text: 'Interns Tasks Progression',
                            color: '#223469',
                            font: {
                                size: 18,
                                weight: 'bold'
                            },
                            padding: {
                                top: 10,
                                bottom: 20
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        x: {
                            stacked: true,
                            grid: {
                                color: '#e0e0e0'
                            },
                            ticks: {
                                color: '#444',
                                font: {
                                    size: 13,
                                    weight: 'bold'
                                }
                            },
                            title: {
                                display: true,
                                text: 'Intern',
                                color: '#223469',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            }
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            ticks: {
                                color: '#444',
                                font: {
                                    size: 13,
                                    weight: 'bold'
                                },
                                precision: 0,
                                callback: function(value) {
                                    if (Number.isInteger(value)) {
                                        return value;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'Tasks',
                                color: '#223469',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        }

        function renderInternsSchedules(data) {
            const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
            const internMap = {};

            data.forEach(row => {
                const intern = row.intern_name;
                const day = row.schedule_day_of_week;
                const startTime = row.schedule_start_time; // format: 'HH:MM:SS'
                const endTime = row.schedule_end_time;

                if (!internMap[intern]) internMap[intern] = {};
                internMap[intern][day] = {
                    start: startTime,
                    end: endTime
                };
            });

            const datasets = Object.keys(internMap).map((intern, i) => {
                const color = Shades[i % Shades.length];
                const hColor = hShades[i % hShades.length];
                return {
                    label: intern,
                    data: days.flatMap(day => {
                        const entry = internMap[intern][day];
                        if (!entry) return [];
                        const base = '2025-01-01T';
                        const start = new Date(`${base}${entry.start}`).getTime();
                        const end = new Date(`${base}${entry.end}`).getTime();
                        return {
                            x: day,
                            y: [start, end],
                            timeLabel: `${entry.start.slice(0, 5)} - ${entry.end.slice(0, 5)}`
                        };
                    }),
                    backgroundColor: color,
                    hoverBackgroundColor: hColor,
                    borderColor: color,
                    borderWidth: 1,
                    maxBarThickness: 20
                };
            });

            new Chart(document.getElementById('internsSchedulesChart'), {
                type: 'bar',
                data: {
                    labels: days,
                    datasets: datasets
                },
                options: {
                    layout: {
                        padding: {
                            top: 5,
                            bottom: 5,
                            left: 5,
                            right: 5
                        }
                    },
                    indexAxis: 'x', // vertical bars
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.dataset.label;
                                    const timeLabel = context.raw.timeLabel;
                                    return `${label}: ${timeLabel}`;
                                }
                            }
                        },
                        legend: {
                            labels: {
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                color: '#333'
                            }
                        },
                        title: {
                            display: true,
                            text: 'Interns Weekly Schedule',
                            color: '#223469',
                            font: {
                                size: 18,
                                weight: 'bold'
                            },
                            padding: {
                                top: 10,
                                bottom: 20
                            }
                        }
                    },
                    scales: {
                        y: {
                            type: 'time',
                            min: '2025-01-01T09:00:00',
                            max: '2025-01-01T17:00:00',
                            time: {
                                unit: 'hour',
                                displayFormats: {
                                    hour: 'HH:mm'
                                },
                                tooltipFormat: 'HH:mm'
                            },
                            grid: {
                                color: '#e0e0e0'
                            },
                            title: {
                                display: true,
                                text: 'Time',
                                color: '#223469',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            },
                            ticks: {
                                color: '#444',
                                font: {
                                    size: 13,
                                    weight: 'bold'
                                },
                                callback: function(value, index, ticks) {
                                    const date = new Date(value);
                                    return date.toTimeString().slice(0, 5); // "HH:mm"
                                }
                            },
                            stacked: false
                        },
                        x: {
                            type: 'category',
                            grid: {
                                color: '#e0e0e0'
                            },
                            ticks: {
                                color: '#444',
                                font: {
                                    size: 13,
                                    weight: 'bold'
                                }
                            },
                            title: {
                                display: true,
                                text: 'Day',
                                color: '#223469',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        }

        function renderTopInternsBubble(data) {
            const ctx = document.getElementById('topInternsBubbleChart').getContext('2d');

            const datasets = data.map((intern, i) => {
                const evalScore = parseFloat(intern.target_completion);
                return {
                    label: intern.intern_name,
                    data: [{
                        x: i + 1,
                        y: evalScore,
                        r: Math.max(10, evalScore * 0.2) // Bubble size scaled from evaluation
                    }],
                    backgroundColor: Shades[i % Shades.length],
                    hoverBackgroundColor: hShades[i % hShades.length]
                };
            });

            new Chart(ctx, {
                type: 'bubble',
                data: {
                    datasets: datasets
                },
                options: {
                    layout: {
                        padding: {
                            top: 5,
                            bottom: 5,
                            left: 5,
                            right: 5
                        }
                    },
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const name = context.dataset.label;
                                    const score = context.raw.y;
                                    return `${name}: ${score}`;
                                }
                            }
                        },
                        title: {
                            display: true,
                            text: 'Top 5 Interns',
                            color: '#223469',

                            font: {
                                size: 18,
                                weight: 'bold'
                            },
                            padding: {
                                top: 10,
                                bottom: 20
                            }
                        },
                        legend: {
                            labels: {
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                color: '#333'
                            }
                        },
                    },
                    scales: {
                        x: {
                            grid: {
                                color: '#e0e0e0'
                            },
                            ticks: {
                                color: '#444',
                                font: {
                                    size: 13,
                                    weight: 'bold'
                                },
                                stepSize: 1,
                                callback: function(value) {
                                    if (value >= 1 && value <= data.length) {
                                        return data[value - 1]?.intern_name || '';
                                    }
                                    return '';
                                }
                            },
                            title: {
                                display: true,
                                text: 'Intern',
                                color: '#223469',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            },
                            min: 0,
                            max: data.length + 1
                        },
                        y: {
                            grid: {
                                color: '#e0e0e0'
                            },
                            ticks: {
                                color: '#444',
                                font: {
                                    size: 13,
                                    weight: 'bold'
                                },
                                callback: function(value) {
                                    // only show ticks up to 100
                                    return value <= 100 ? value : '';
                                }
                            },
                            title: {
                                display: true,
                                text: 'Evaluation Score',
                                color: '#223469',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            },
                            min: 0,
                            // max: 100,
                            suggestedMax: 150
                        }
                    }
                }
            });
        }

        function renderTasksByStatusTable(departments, statuses) {
            const tbody = $('#tasksByStatusTable tbody');
            tbody.empty();

            departments.forEach(row => {
                // Create table row
                const tr = $(`
            <tr>
                <td>${row.department_id}</td>
                <td>${row.department_name}</td>
                <td>
                    <select class="form-select form-select-sm ms-2 tasks-status"
                            style="width: auto; display: inline-block;">
                    </select>
                </td>
                <td class="tasks-count"></td>
            </tr>
        `);

                // Populate the select for this row
                const select = tr.find('.tasks-status');
                select.append(`<option value="all">All</option>`);
                statuses.forEach(status => {
                    select.append(`<option value="${status.assigned_task_status_id}">${status.assigned_task_status_name}</option>`);
                });

                // Handle status change for this department
                select.on('change', function() {
                    const departmentName = row.department_name;
                    const selectedStatus = $(this).val();
                    renderTasksCount(departmentName, selectedStatus, tr.find('.tasks-count'));
                });

                select.trigger('change');
                tbody.append(tr);
            });
        }

        function renderTasksCount(departmentName, statusId, cellElement) {
            $.ajax({
                url: 'get_tasks_count.php',
                method: 'POST',
                data: {
                    department: departmentName,
                    status: statusId
                },
                success: function(response) {
                    cellElement.text(response.task_count);
                }
            });
        }

        function renderSupervisorsTable(supervisor_interns) {
            const tbody = $('#supervisorsTable tbody');
            tbody.empty();

            supervisor_interns.forEach(row => {
                tbody.append(`
            <tr>
                <td>${row.supervisor_id}</td>
                <td>${row.supervisor_name}</td>
                <td>${row.active_interns}</td>
                <td>${row.overall_tasks}</td>
            </tr>
        `);
            });
        }

        function renderInternTasksTable(interns, statuses) {
            const tbody = $('#internTasksTable tbody');
            tbody.empty();

            interns.forEach(row => {
                // Create table row
                const tr = $(`
            <tr>
                <td>${row.intern_id}</td>
                <td>${row.intern_name}</td>
                <td>
                    <select class="form-select form-select-sm ms-2 tasks-status"
                            style="width: auto; display: inline-block;">
                    </select>
                </td>
                <td class="tasks-count"></td>
            </tr>
        `);

                // Populate the select for this row
                const select = tr.find('.tasks-status');
                select.append(`<option value="all">All</option>`);
                statuses.forEach(status => {
                    select.append(`<option value="${status.assigned_task_status_id}">${status.assigned_task_status_name}</option>`);
                });

                // Handle status change for this department
                select.on('change', function() {
                    const internName = row.intern_name;
                    const selectedStatus = $(this).val();
                    renderInternTasksCount(internName, selectedStatus, tr.find('.tasks-count'));
                });

                select.trigger('change');
                tbody.append(tr);
            });
        }

        function renderInternTasksCount(internName, statusId, cellElement) {
            $.ajax({
                url: 'get_intern_tasks_count.php',
                method: 'GET',
                data: {
                    intern: internName,
                    status: statusId
                },
                success: function(response) {
                    cellElement.text(response.task_count);
                }
            });
        }

    });
</script>



<?php include 'common/footer.php'; ?>