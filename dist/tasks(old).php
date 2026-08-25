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
                    <h3 class="mb-0">Tasks Table</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tasks Table</li>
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
                        <div class="card-header">
                            <button type="button" class="btn btn-click btn-warning float-end" data-bs-toggle="modal"
                                data-bs-target="#create_task">
                                Add Task
                            </button>
                        </div>

                        <!-- Table Container -->
                        <div id="tasksTable" class="card-body">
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
<script>
    $(document).ready(function() {
        showTasks();

        $(document).on('change', '.task-status', function() {
            const taskId = $(this).data('id');
            const newStatus = $(this).val();

            $.ajax({
                url: 'update_task_status.php',
                type: 'POST',
                data: {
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

        function showTasks() {
            // first method:
            $.ajax({
                url: 'show_tasks_ajax.php',
                type: 'POST',
                data: {
                    action: 'show'
                },
                success: function(response) {
                    $('#tasksTable').html(response);
                    load_datatable();
                }
            });
        }

        // Add new
        $('#add_new_task').on('click', function() {
            let name = $('#add_task_name').val().trim();
            let description = $('#add_task_description').val().trim();
            let priority = $('#add_task_priority').val();
            let interns_ids = $('#add_task_interns').val();
            let notes = $('#add_task_notes').val().trim();
            let status_id = $('#add_task_status').val().trim();
            let department_id = $('#add_task_department').val().trim();
            if (name === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Data',
                    text: 'Please fill in name.'
                });
            } else {
                $.ajax({
                    url: 'create_task_action.php',
                    type: 'POST',
                    data: {
                        name: name,
                        description: description,
                        priority_id: priority,
                        intern_ids: interns_ids,
                        notes: notes,
                        status_id: status_id,
                        department_id: department_id,
                        action: 'insert'
                    },
                    success: function(response) {
                        if (response === 'inserted') {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('create_task'));
                            modal.hide();
                            $('#add_task_name').val('');
                            $('#add_task_description').val('');
                            $('#add_task_notes').val('');
                            showTasks();
                            Swal.fire({
                                icon: 'success',
                                title: 'Inserted Task'
                            });
                        } else if (response === 'inserted-assigned') {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('create_task'));
                            modal.hide();
                            $('#add_task_name').val('');
                            $('#add_task_description').val('');
                            $('#add_task_notes').val('');
                            showTasks();
                            Swal.fire({
                                icon: 'success',
                                title: 'Inserted And Assigned'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred.'
                            });
                        }
                    }
                });
            }
        });

        $('.modal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').remove();
        });

        // Edit task
        $(document).on('click', '.edit', function() {
            let id = $(this).val();

            $.ajax({
                url: 'get_task_form.php',
                type: 'GET',
                data: {
                    id: id
                },
                success: function(response) {
                    $('#modal_edit_task').html(response);
                    $('#edit_task_modal').modal('show');
                },
                error: function() {
                    Swal.fire('Error', 'Could not load the form.', 'error');
                }
            });
        });

        $(document).on('click', '#edit_task_btn', function() {
            let id = $('#edit_task_id').val();
            let name = $('#edit_task_name').val().trim();
            let description = $('#edit_task_description').val().trim();
            let priority = $('#edit_task_priority').val();
            let notes = $('#edit_task_notes').val().trim();
            if (name === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Data',
                    text: 'Please fill in name.'
                });
            } else {
                $.ajax({
                    url: 'update_task_action.php',
                    type: 'POST',
                    data: {
                        id: id,
                        name: name,
                        description: description,
                        priority_id: priority,
                        notes: notes,
                        action: 'update'
                    },
                    success: function(response) {
                        if (response === 'updated') {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('edit_task_modal'));
                            modal.hide();
                            $('#edit_task_name').val('');
                            $('#edit_task_description').val('');
                            $('#edit_task_notes').val('');
                            showTasks();
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated Task'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred.'
                            });
                        }
                    }
                });
            }
        });

        $(document).on('click', '.view', function() {
            let id = $(this).val();
            $.ajax({
                url: 'get_assign_form.php',
                type: 'GET',
                data: {
                    id: id
                },
                success: function(response) {
                    $('#modal_edit_assign_task').html(response);
                    $('#edit_assign_task_modal').modal('show');
                },
                error: function() {
                    Swal.fire('Error', 'Could not load the form.', 'error');
                }
            });
        });

        $(document).on('click', '#edit_assign_task_btn', function() {
            let id = $('#edit_task_id').val();
            let assigned_interns = $('#edit_task_interns').val();
            $.ajax({
                url: 'update_assign_task_action.php',
                type: 'POST',
                data: {
                    id: id,
                    assigned_interns: assigned_interns,
                    action: 'update'
                },
                success: function(response) {
                    if (response === 'updated_assigned') {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('edit_assign_task_modal'));
                        modal.hide();
                        showTasks();
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            text: 'Task Assignments has been updated!'
                        });
                    } else if (response === 'updated') {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('edit_assign_task_modal'));
                        modal.hide();
                        showTasks();
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            text: 'Task Assignments are all removed!'
                        });
                    } else {
                        Swal.fire({
                            icon: 'Error',
                            title: 'Error',
                            text: 'An unexpected error occurred.'
                        });
                    }
                }
            });

        });

        // Delete
        $(document).on('click', '.delete', function() {
            let id = $(this).val();
            $.ajax({
                type: "GET",
                url: "check_task_assignments.php",
                data: {
                    id: id
                },
                success: function(data) {
                    let messageText = "";

                    if (data.trim() === 'failed') {
                        messageText = "This assigned task will be deleted permanently!";
                    } else if (data === 'success') {
                        messageText = "This task will be deleted permanently!";
                    }
                    Swal.fire({
                        title: 'Are you sure?',
                        text: messageText,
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
                                url: "delete_task_ajax.php",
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
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Can\'t fetch assignments',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        });

        function load_datatable() {

            $('#tasks_table').DataTable({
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