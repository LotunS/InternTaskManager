<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo '<script>window.location.href="login.php"</script>';
}
?>
<?php include 'common/header.php'; ?>


<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Intern Tasks Table</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Intern Tasks Table</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <!-- /.card-header -->
                        <div class="card-header d-flex align-items-center">
                            <select name="intern" id="internSelect" class="form-select border-secondary"
                                style="width: 10rem;">
                            </select>
                            <div class="d-flex align-items-center ms-auto">
                                <button type="button" class="btn btn-click btn-warning open-modal me-2" data-action="assign">
                                    Assign Task
                                </button>
                                <button type="button" class="btn btn-click btn-warning open-modal" data-action="add-edit">
                                    Add Task
                                </button>
                            </div>
                        </div>
                        <div id="internTasksTable" class="card-body">
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
<script src="js/script.js"></script>
<script>
    $(document).ready(function() {
        $('#internSelect').on('change', showTasks);
        get_interns()
        showTasks();

        $(document).on('change', '.assigned-task-status', function() {
            const internId = $(this).data('intern-id');
            const taskId = $(this).data('task-id');
            const newStatus = $(this).val();

            $.ajax({
                url: 'update_assigned_task_status.php',
                type: 'POST',
                data: {
                    intern_id: internId,
                    task_id: taskId,
                    status_id: newStatus
                },
                success: function(res) {
                    console.log("Status updated:", res);
                    // optionally show a small toast
                },
                error: function() {
                    alert("Error updating status.");
                }
            });
        });

        function get_interns() {
            $.ajax({
                url: 'get_interns.php',
                method: 'POST',
                data: {
                    action: 'show'
                },
                success: function(response) {
                    $('#internSelect').html(response);
                    showTasks();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Can\'t load interns list.'
                    });
                }
            });
        }

        function showTasks() {
            intern = $("#internSelect").val();

            // First, check and update overdue tasks
            // $.ajax({
            //     url: 'update_overdue_tasks.php',
            //     type: 'GET',
            //     async: false,
            //     success: function(response) {
            //         console.log('Overdue tasks check:', response);
            //     },
            //     error: function() {
            //         console.log('Could not check overdue tasks');
            //     }
            // });

            // Then load the tasks table
            $.ajax({
                url: 'show_intern_tasks_table.php',
                type: 'POST',
                data: {
                    intern: intern,
                    action: 'show'
                },
                success: function(response) {
                    $('#internTasksTable').html(response);
                    load_datatable();
                }
            });
        }

        $(document).on('click', '.open-modal', function() {
            const action = $(this).data('action');
            const id = $(this).val() || '';
            const intern_id = $("#internSelect").val();
            $('#universal_modal .modal-content').html('<div class="p-5 text-center">Loading...</div>');

            $.ajax({
                url: 'task_' + action + '.php',
                method: 'POST',
                data: {
                    id: id,
                    intern_id: intern_id
                },
                success: function(response) {
                    $('#universal_modal .modal-content').html(response);
                    const modal = new bootstrap.Modal(document.getElementById('universal_modal'));
                    if (id) {
                        $.ajax({
                            url: 'get_task.php',
                            method: 'POST',
                            data: {
                                id: id,
                                intern_id: intern_id
                            },
                            success: function(data) {
                                $('#modal-edit input[name="name"]').val(data.task_name);
                                $('#modal-edit select[name="priority"]').val(data.priority_id);
                                $('#modal-edit select[name="status"]').val(data.task_status_id);
                                $('#modal-edit select[name="assigned_status"]').val(data.assigned_task_status_id);
                                $('#modal-edit select[name="department"]').val(data.task_department_id);
                                $('#modal-edit textarea[name="description"]').val(data.task_description);
                                $('#modal-edit textarea[name="notes"]').val(data.task_manager_notes);
                                $('#modal-edit input[name="estimated_end_date"]').val(data.task_estimated_end_date);
                                $('#modal-edit input[name="start_date"]').val(data.task_start_date);
                                $('#modal-edit input[name="end_date"]').val(data.task_end_date);

                            },
                            error: function(xhr, status, error) {
                                Swal.fire('Error', 'Failed to load data.', 'error');
                                console.error(error);
                            }
                        });
                    }
                    modal.show();
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to open modal.', 'error');
                    console.error(error);
                }
            });
        });

        $(document).on('click', '.confirm-action', function(e) {
            e.preventDefault();
            const action = $(this).data('action');
            const intern_id = $("#internSelect").val();
            // if(action === 'add')
            const formData = $('#modal-form').serialize() + "&intern_id=" + intern_id;
        // continue here
            
            $.ajax({
                url: 'task_' + action + '_action.php',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response === 'invalid') {
                        Swal.fire('Invalid', 'Invalid entries', 'warning');
                    } else if (response === 'inserted') {
                        Swal.fire('Success', 'Task inserted', 'success');
                        $('#universal_modal').modal('hide');
                        showTasks();
                    } else if (response === 'updated') {
                        Swal.fire('Success', 'Task updated', 'success');
                        $('#universal_modal').modal('hide');
                        showTasks();
                    }

                },
                error: function() {
                    Swal.fire('Error', 'Could not load the form.', 'error');
                }
            });
        });

        // Delete
        $(document).on('click', '.delete', function() {
            let id = $(this).val();
            Swal.fire({
                title: 'Are you sure?',
                text: "This task will be deleted forever.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "task_delete.php",
                        data: {
                            id: id,
                            action: 'delete'
                        },
                        success: function(response) {
                            if (response === 'deleted') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: 'Task has been deleted.',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                showTasks();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Could not delete the Task.'
                                });
                            }
                        }
                    });
                }
            });
        });

        // Handle task assignment
        $(document).on('click', '.confirm-assign', function() {
            const formData = $('#assign_tasks_form').serialize();

            $.ajax({
                url: 'task_assign_action.php',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response === 'assigned') {
                        Swal.fire('Success', 'Tasks assigned successfully', 'success');
                        $('#universal_modal').modal('hide');
                        showTasks();
                    } else if (response === 'no_changes') {
                        Swal.fire('Info', 'No new tasks were assigned', 'info');
                    } else if (response === 'invalid') {
                        Swal.fire('Error', 'Invalid data provided', 'error');
                    } else {
                        Swal.fire('Error', 'Failed to assign tasks', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Could not process the assignment.', 'error');
                }
            });
        });

        // Handle remove assignment
        $(document).on('click', '.remove-assignment', function() {
            const task_id = $(this).val();
            const intern_id = $("#internSelect").val();

            Swal.fire({
                title: 'Remove Assignment',
                text: 'Are you sure you want to remove this task assignment?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "remove_task_assignment.php",
                        data: {
                            task_id: task_id,
                            intern_id: intern_id
                        },
                        success: function(response) {
                            if (response === 'removed') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Assignment Removed!',
                                    text: 'Task assignment has been removed.',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                showTasks();
                            } else if (response === 'not_found') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Not Found',
                                    text: 'Task assignment not found.'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Could not remove the task assignment.'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Could not process the request.'
                            });
                        }
                    });
                }
            });
        });

        // Handle task status toggle
        // $(document).on('click', '.toggle-task-status', function () {
        //     const task_id = $(this).val();
        //     const target_status = $(this).data('target-status');
        //     const intern_id = $("#internSelect").val();

        //     // Debug logging
        //     console.log('Toggle Task Status Debug:', {
        //         task_id: task_id,
        //         target_status: target_status,
        //         intern_id: intern_id
        //     });

        //     let statusText = 'On-going';
        //     if (target_status == 2) {
        //         statusText = 'Completed';
        //     } else if (target_status == 3) {
        //         statusText = 'Pending';
        //     } else if (target_status == 1) {
        //         statusText = 'On-going';
        //     }

        //     Swal.fire({
        //         title: 'Change Task Status',
        //         text: `Are you sure you want to set this task to "${statusText}"?`,
        //         icon: 'question',
        //         showCancelButton: true,
        //         confirmButtonColor: '#3085d6',
        //         cancelButtonColor: '#d33',
        //         confirmButtonText: 'Yes, change it!',
        //         cancelButtonText: 'Cancel'
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             $.ajax({
        //                 type: "POST",
        //                 url: "toggle_task_status.php",
        //                 data: {
        //                     task_id: task_id,
        //                     target_status: target_status,
        //                     intern_id: intern_id
        //                 },
        //                 success: function (response) {
        //                     if (response === 'updated') {
        //                         Swal.fire({
        //                             icon: 'success',
        //                             title: 'Status Updated!',
        //                             text: 'Task status has been updated successfully.',
        //                             timer: 1500,
        //                             showConfirmButton: false
        //                         });
        //                         showTasks();
        //                     } else {
        //                         Swal.fire({
        //                             icon: 'error',
        //                             title: 'Error',
        //                             text: 'Could not update the task status.'
        //                         });
        //                     }
        //                 },
        //                 error: function () {
        //                     Swal.fire({
        //                         icon: 'error',
        //                         title: 'Error',
        //                         text: 'Could not process the request.'
        //                     });
        //                 }
        //             });
        //         }
        //     });
        // });

        // // Handle expand deadline modal
        // $(document).on('click', '.expand-deadline', function () {
        //     const task_id = $(this).val();
        //     const intern_id = $("#internSelect").val();

        //     $('#universal_modal .modal-content').html('<div class="p-5 text-center">Loading...</div>');

        //     $.ajax({
        //         url: 'expand_deadline.php',
        //         method: 'POST',
        //         data: {
        //             task_id: task_id,
        //             intern_id: intern_id
        //         },
        //         success: function (response) {
        //             $('#universal_modal .modal-content').html(response);
        //             const modal = new bootstrap.Modal(document.getElementById('universal_modal'));
        //             modal.show();
        //         },
        //         error: function (xhr, status, error) {
        //             Swal.fire('Error', 'Failed to open expand deadline modal.', 'error');
        //             console.error(error);
        //         }
        //     });
        // });

        // // Handle expand deadline confirmation
        // $(document).on('click', '.confirm-expand-deadline', function () {
        //     const formData = $('#expand_deadline_form').serialize();

        //     $.ajax({
        //         url: 'expand_deadline_action.php',
        //         type: 'POST',
        //         data: formData,
        //         success: function (response) {
        //             if (response === 'updated') {
        //                 Swal.fire('Success', 'Deadline expanded successfully', 'success');
        //                 $('#universal_modal').modal('hide');
        //                 showTasks();
        //             } else if (response === 'invalid_date') {
        //                 Swal.fire('Error', 'New deadline must be in the future', 'error');
        //             } else if (response === 'invalid') {
        //                 Swal.fire('Error', 'Invalid data provided', 'error');
        //             } else {
        //                 Swal.fire('Error', 'Failed to expand deadline', 'error');
        //             }
        //         },
        //         error: function () {
        //             Swal.fire('Error', 'Could not process the deadline expansion.', 'error');
        //         }
        //     });
        // });

        function load_datatable() {

            $('#interns-tasks-table').DataTable({
                pageLength: 10,
                lengthChange: true,
                searching: true,
                ordering: true,
                info: true,
                autoWidth: false,
                responsive: true,
                scrollX: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search interns...",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });

        }


    });
</script>


<?php include 'common/footer.php'; ?>