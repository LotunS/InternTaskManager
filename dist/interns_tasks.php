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
                        <div class="card-header d-flex flex-wrap align-items-center gap-2">
                            <select name="intern" id="internSelect" class="form-select border-secondary"
                                style="max-width: 10rem;">
                            </select>
                            <select id="internFilter" class="form-select border-secondary" style="max-width: 10rem;">
                                <option value="in_progress">In Progress Only</option>
                                <option value="all">All Interns</option>
                            </select>
                            <div class="d-flex gap-2 ms-auto flex-wrap">
                                <button type="button" class="btn btn-click btn-warning open-modal" data-action="assign">
                                    Assign Task
                                </button>
                                <button type="button" class="btn btn-click btn-warning open-modal" data-action="add">
                                    Add Task
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="interns_tasks_table" class="table table-hover table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Intern</th>
                                            <th>Name</th>
                                            <th>Priority</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Starting Date</th>
                                            <th>Estimated End Date</th>
                                            <th>End Date</th>
                                            <th>Notes</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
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
        let statuses = {};
        let internsTasksTable;

        $('#internSelect').on('change', showTasks);
        get_interns();

        const priorities = {};
        <?php foreach ($priorities as $priority) { ?>
            priorities[<?= $priority['priority_id'] ?>] = "<?= addslashes($priority['priority_name']) ?>";
        <?php } ?>

        $('#internFilter').on('change', function() {
            get_interns($(this).val());
        });

        function get_interns(filter = 'in_progress') {
            $.ajax({
                url: 'interns_tasks/get_interns.php',
                method: 'POST',
                data: {
                    action: 'show',
                    filter: filter
                },
                success: function(response) {
                    let $select = $('#internSelect');
                    $($select).html(response);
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

        function showTasks() {
            intern_id = $("#internSelect").val();
            if (intern_id === 'all') {
                $('.open-modal').prop('disabled', true);
            } else {
                $('.open-modal').prop('disabled', false);
            }
            $.ajax({
                url: 'interns_tasks/fetch.php',
                method: 'POST',
                dataType: 'json',
                data: {
                    intern_id: intern_id
                },
                success: function(response) {
                    // Save statuses
                    response.statuses.forEach(s => {
                        statuses[s.assigned_task_status_id] = s.assigned_task_status_name;
                    });

                    if ($.fn.DataTable.isDataTable('#interns_tasks_table')) {
                        $('#interns_tasks_table').DataTable().destroy();
                    }

                    // Initialize DataTable
                    internsTasksTable = $('#interns_tasks_table').DataTable({
                        data: response.data,
                        columns: [{
                                data: 'task_id'
                            },
                            {
                                data: 'intern_name'
                            },
                            {
                                data: 'task_name'
                            },
                            {
                                data: 'priority_name'
                            },
                            {
                                data: 'task_description'
                            },
                            {
                                data: 'assigned_task_status_id',
                                render: function(data, type, row) {
                                    let options = Object.keys(statuses).map(id =>
                                        `<option value="${id}" ${id == data ? 'selected' : ''}>${statuses[id]}</option>`
                                    ).join('');
                                    return `<select class="assigned-task-status form-select w-auto" data-task-id="${row.task_id}"
                                    data-intern-id="${row.intern_id}">
                                    ${options}
                                </select>`;
                                }
                            },
                            {
                                data: 'task_start_date'
                            },
                            {
                                data: 'task_end_date'
                            },
                            {
                                data: 'task_estimated_end_date'
                            },
                            {
                                data: 'task_manager_notes'
                            },
                            {
                                data: 'task_id',
                                render: function(data, type, row) {
                                    return `           
                        <div class="nowrap">
                          <button class="btn btn-icon btn-warning btn-sm remove-assignment" 
                                title="Remove Assignment"                  
                                value="${data}"
                                data-intern-id="${row.intern_id}">
                                <i class="fas fa-unlink"></i>
                          </button>
                          <button type="button" class="btn btn-icon btn-success p-1 m-0 open-modal"
                              title="Edit" 
                              data-action="edit"
                              value="${data}"
                              data-intern-id="${row.intern_id}"
                              data-department-id="${row.intern_department_id}">
                              <i class="fas fa-edit"></i>
                          </button>
                          <button type="button" class="btn btn-icon btn-danger p-1 m-0 delete"
                              title="Delete"
                              value="${data}">
                              <i class="fas fa-trash"></i>
                          </button>
                        </div>
                        `;
                                }
                            }
                        ],
                        rowId: 'task_id',
                        orderCellsTop: true,
                        dom: `
                        <"top d-flex justify-content-between align-items-center mb-2"
                        l
                        <'status-filter-wrapper'>
                        f
                        >
                        t
                        <"bottom d-flex justify-content-center mt-2" p>
                        <"clear">
                        `,
                        pagingType: "simple_numbers", // or "full_numbers", "simple"
                        language: {
                            paginate: {
                                previous: "<", // change text/icons
                                next: ">"
                            }
                        }
                    });
                    // ✅ Add the status filter dropdown next to "Show entries"
                    const filterWrapper = $('.status-filter-wrapper');
                    let statusOptions = Object.keys(statuses).map(id =>
                        `<option ${statuses[id] === "Assigned" ? "selected" : ""} value="${id}">${statuses[id]}</option>`).join('');

                    filterWrapper.html(`
                    <select id="filter_status" class="form-select form-select-sm w-auto ms-2">
                        <option value="">All Statuses</option>
                        ${statusOptions}
                    </select>
                    `);

                    // ensure we don't push duplicate filters if showInterns() runs multiple times
                    if (window.statusFilter) {
                        $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(f => f !== window.statusFilter);
                    }
                    // define the filter (apply only to tasks_table)
                    window.statusFilter = function(settings, data, dataIndex) {
                        if (settings.nTable.id !== 'interns_tasks_table') return true; // ignore other DataTables
                        const selectedStatus = $('#filter_status').val();
                        if (!selectedStatus) return true; // no filter

                        // preferred: get the row's original data object
                        const rowData = internsTasksTable.row(dataIndex).data();
                        let rowStatus = rowData && rowData.assigned_task_status_id !== undefined ?
                            String(rowData.assigned_task_status_id) :
                            null;

                        // fallback: if rowData missing, read the select value from the DOM
                        if (rowStatus === null) {
                            const trNode = internsTasksTable.row(dataIndex).node();
                            rowStatus = trNode ? $(trNode).find('select.assigned-task-status').val() : null;
                        }

                        return !selectedStatus || rowStatus == selectedStatus;
                    };

                    $.fn.dataTable.ext.search.push(window.statusFilter);


                    // ✅ Redraw on change
                    $(document).on('change', '#filter_status', function() {
                        internsTasksTable.draw();
                    });

                    // keep underlying row data in sync when user changes the select inside the table
                    $(document).on('change', 'select.assigned-task-status', function() {
                        const newVal = $(this).val();
                        const tr = $(this).closest('tr');
                        const row = internsTasksTable.row(tr);
                        const rd = row.data();
                        if (rd) {
                            rd.assigned_task_status_id = newVal; // update underlying data
                            row.data(rd); // write back to DataTables cache
                        }
                        // optional: send AJAX update to server here, if you persist status changes
                        internsTasksTable.draw(false); // redraw but keep paging
                    });

                    internsTasksTable.draw();
                }
            });
        }

        $(document).on('click', '.open-modal', function() {
            const action = $(this).data('action');
            const id = $(this).val() || '';
            const internFilter = $("#internFilter").val();

            if (action === 'edit') {
                intern_id = $(this).data('intern-id');
                department_id = $(this).data('department-id');
            } else if (action === 'assign' || action === 'add') {
                department_id = $("#internSelect option:selected").data('department-id');
                intern_id = $("#internSelect").val();
            }

            let path = '';
            if (action === 'add' || action === 'edit') {
                $('#universal_modal').html(
                    '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">'
                );
                path = 'add-edit';
            } else if (action === 'assign') {
                $('#universal_modal').html(
                    '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">'
                );
                path = 'assign';
            }
            $('#universal_modal .modal-dialog').html('<div class = "modal-content"></div>');
            $('#universal_modal .modal-content').html('<div class="p-5 text-center">Loading...</div>');
            $.ajax({
                url: 'interns_tasks/' + path + '.php',
                method: 'POST',
                data: {
                    id: id,
                    intern_id: intern_id,
                    department_id: department_id
                },
                success: function(response) {
                    $('#universal_modal .modal-content').html(response);

                    $.ajax({
                        url: 'interns_tasks/form_selects.php',
                        method: 'POST',
                        dataType: 'json',
                        data: {
                            department_id: department_id,
                            internFilter: internFilter
                        },
                        success: function(response) {
                            if (response.success && response.data) {
                                $('select[data-source]').each(function() {
                                    const $select = $(this);
                                    const source = $select.data('source');

                                    if (response.data[source]) {
                                        $select.empty();
                                        response.data[source].forEach(item => {
                                            $select.append(
                                                $('<option>', {
                                                    value: item.id,
                                                    text: item._name
                                                })
                                            );
                                        });
                                    }

                                });
                                if(action === 'assign') {
                                    $('.intern-select').val(intern_id).trigger('change');
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire('Error', 'Failed to load selects.', 'error');
                            console.error(error);
                        }
                    });

                    if (id) {
                        $.ajax({
                            url: 'interns_tasks/get.php',
                            method: 'POST',
                            data: {
                                id: id,
                                intern_id: intern_id
                            },
                            success: function(data) {
                                $('#universal_modal input[name="department_id"]').val(department_id);
                                $('#universal_modal input[name="name"]').val(data.task.task_name);
                                $('#universal_modal select[name="priority_id"]').val(data.task.priority_id);
                                $('#universal_modal select[name="status_id"]').val(data.task.status_id);
                                $('#universal_modal textarea[name="description"]').val(data.task.task_description);
                                $('#universal_modal textarea[name="notes"]').val(data.task.task_manager_notes);
                                $('#universal_modal input[name="estimated_end_date"]').val(data.task.task_estimated_end_date);
                                $('#universal_modal input[name="start_date"]').val(data.task.task_start_date);
                                $('#universal_modal input[name="end_date"]').val(data.task.task_end_date);
                            },
                            error: function(xhr, status, error) {
                                Swal.fire('Error', 'Failed to load data.', 'error');
                                console.error(error);
                            }
                        });
                    }

                    $('#universal_modal').modal('show');

                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to open modal.', 'error');
                    console.error(error);
                }
            });
        });

        $(document).on('submit', '#universal_form', function(e) {
            e.preventDefault();
            const $button = $(this).find('button[type=submit]:focus');
            const action = $button.data('action');
            const intern_id = $button.data('intern-id');
            let formData = new FormData(this);
            if (action === 'edit' || action === 'add') {
                path = 'add-edit';
                formData.append("intern_id", intern_id);
            } else if (action === 'assign') {
                path = 'assign';
            }
            $.ajax({
                url: 'interns_tasks/' + path + '_action.php',
                type: "POST",
                data: formData,
                processData: false, // important for FormData
                contentType: false,
                dataType: "json",
                success: function(response) {
                    if (response.success) {

                        Swal.fire('Success', response.message, 'success');

                        //reload datatable
                        if (action === 'add') {
                            let newRow = {
                                task_id: response.data.task_id,
                                intern_name: response.data.intern_name,
                                task_name: response.data.task_name,
                                priority_name: priorities[response.data.priority_id],
                                task_description: response.data.task_description,
                                assigned_task_status_id: response.data.status_id,
                                task_start_date: response.data.task_start_date,
                                task_end_date: response.data.task_end_date,
                                task_estimated_end_date: response.data.task_estimated_end_date,
                                task_manager_notes: response.data.task_manager_notes,
                                intern_department_id: response.data.intern_department_id
                            };
                            internsTasksTable.row.add(newRow).draw(false);
                        } else if (action === 'edit') {
                            let newRow = {
                                task_id: response.data.task_id,
                                intern_name: response.data.intern_name,
                                task_name: response.data.task_name,
                                priority_name: priorities[response.data.priority_id],
                                task_description: response.data.task_description,
                                assigned_task_status_id: response.data.status_id,
                                task_start_date: response.data.task_start_date,
                                task_end_date: response.data.task_end_date,
                                task_estimated_end_date: response.data.task_estimated_end_date,
                                task_manager_notes: response.data.task_manager_notes,
                                intern_department_id: response.data.intern_department_id
                            };
                            internsTasksTable.row('#' + response.data.task_id).data(newRow).draw(false);
                        } else if (action === 'assign') {
                            showTasks();
                        }

                        $("#universal_modal").modal("hide");
                    } else {
                        // show error
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to submit form.', 'error');
                    console.error(error);
                }
            });
        });

        $(document).on('click', '.delete', function() {
            let id = $(this).val();
            Swal.fire({
                title: 'Are you sure?',
                text: "This Task will be deleted forever.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "interns_tasks/delete.php",
                        method: "POST",
                        dataType: 'json',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Deleted!', response.message, 'success');
                                internsTasksTable.row('#' + id).remove().draw(false);
                            } else {
                                Swal.fire('Error', response.message, 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire('Error', 'Failed to delete task', 'error');
                            console.error(error);
                        }
                    });
                }
            });
        });

        $(document).on('click', '.remove-assignment', function() {
            const task_id = $(this).val();
            const intern_id = $(this).data('intern-id');

            Swal.fire({
                title: 'Remove Assignment',
                text: 'Are you sure you want to remove this task assignment?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "interns_tasks/remove_task_assignment.php",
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

        // // Handle task assignment
        // $(document).on('click', '.confirm-assign', function() {
        //     const formData = $('#assign_tasks_form').serialize();

        //     $.ajax({
        //         url: 'task_assign_action.php',
        //         type: 'POST',
        //         data: formData,
        //         success: function(response) {
        //             if (response === 'assigned') {
        //                 Swal.fire('Success', 'Tasks assigned successfully', 'success');
        //                 $('#universal_modal').modal('hide');
        //                 showTasks();
        //             } else if (response === 'no_changes') {
        //                 Swal.fire('Info', 'No new tasks were assigned', 'info');
        //             } else if (response === 'invalid') {
        //                 Swal.fire('Error', 'Invalid data provided', 'error');
        //             } else {
        //                 Swal.fire('Error', 'Failed to assign tasks', 'error');
        //             }
        //         },
        //         error: function() {
        //             Swal.fire('Error', 'Could not process the assignment.', 'error');
        //         }
        //     });
        // });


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


    });
</script>


<?php include 'common/footer.php'; ?>