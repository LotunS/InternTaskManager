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
                            <button type="button" class="btn btn-click btn-warning float-end open-modal"
                                data-action="add">
                                Add Task
                            </button>
                        </div>

                        <!-- Table Container -->
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tasks_table" class="table table-hover table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Name</th>
                                            <th>Priority</th>
                                            <th>Status</th>
                                            <th>Description</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Estimated End Date</th>
                                            <th>Department</th>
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
<script>
    $(document).ready(function() {
        let statuses = {};
        let tasksTable;
        // Departments mapping: department_id => department_name
        const departments = {};
        <?php foreach ($departments as $dept) { ?>
            departments[<?= $dept['department_id'] ?>] = "<?= addslashes($dept['department_name']) ?>";
        <?php } ?>

        const priorities = {};
        <?php foreach ($priorities as $priority) { ?>
            priorities[<?= $priority['priority_id'] ?>] = "<?= addslashes($priority['priority_name']) ?>";
        <?php } ?>

        showTasks();


        $(document).on('change', '.task-status', function() {
            const $select = $(this);
            const task_id = $select.data('id');

            const table = tasksTable;
            const row = table.row($select.closest('tr'));
            const rowData = row.data();
            const old_status = rowData.task_status_id;
            const new_status = $select.val();

            $.ajax({
                url: 'update_task_status.php',
                type: 'POST',
                data: {
                    task_id: task_id,
                    status_id: new_status
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success && Array.isArray(response.data.extra_status_ids)) {
                        const current_status_id = response.data.current_status_id;
                        Swal.fire({
                            title: 'Are you sure?',
                            html: `
              <p>${response.message}</p>
              <select id="statusSelect" class="form-select" style="width:100%; padding:5px;">
              <option value="">Loading...</option>
              </select>
              `,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Confirm changes',
                            cancelButtonText: 'Cancel',
                            didOpen: () => {
                                $.ajax({
                                    url: 'tasks/get_sweet_select.php',
                                    method: 'POST',
                                    dataType: 'json',
                                    success: function(data) {
                                        const select = Swal.getPopup().querySelector('#statusSelect');
                                        select.innerHTML = ''; // clear the "Loading..." option
                                        data.statuses.forEach(status => {
                                            const option = document.createElement('option');
                                            option.value = status.id;
                                            option.textContent = status.name;
                                            select.appendChild(option);
                                        });
                                    },
                                    error: function() {
                                        const select = Swal.getPopup().querySelector('#statusSelect');
                                        select.innerHTML = '<option value="">Failed to load statuses</option>';
                                    }
                                });
                            },
                            preConfirm: () => {
                                const selected = Swal.getPopup().querySelector('#statusSelect').value;
                                if (!selected) {
                                    Swal.showValidationMessage('Please select a status');
                                }
                                return selected;
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                const selectedStatusId = result.value;
                                $.ajax({
                                    url: "tasks/update_task_status_transition.php",
                                    method: "POST",
                                    dataType: 'json',
                                    data: {
                                        task_id: task_id,
                                        intern_ids: response.data.extra_status_ids,
                                        assigned_status_id: selectedStatusId,
                                        status_id: new_status
                                    },
                                    success: function(data) {
                                        if (!data.success) {
                                            Swal.fire('Error', data.message, 'error');
                                            rowData.task_status_id = old_status;
                                            row.data(rowData).invalidate().draw(false);
                                        } else {
                                            Swal.fire('Success', data.message, 'success');
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        Swal.fire('Error', 'Failed to update task', 'error');
                                        console.error(error);
                                        rowData.task_status_id = old_status;
                                        row.data(rowData).invalidate().draw(false);
                                    }
                                });
                            } else if (!result.isConfirmed) {
                                $select.val(current_status_id);
                                rowData.task_status_id = old_status;
                                row.data(rowData).invalidate().draw(false);
                                console.log('before last else');
                            }
                        });

                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Error while trying to update status.', 'error');
                    console.error(error);
                }
            });
        });

        function showTasks() {
            $.ajax({
                url: 'tasks/fetch.php',
                method: 'POST',
                dataType: 'json',
                success: function(response) {
                    // Save statuses
                    response.statuses.forEach(s => {
                        statuses[s.task_status_id] = s.task_status_name;
                    });

                    if ($.fn.DataTable.isDataTable('#tasks_table')) {
                        $('#tasks_table').DataTable().destroy();
                    }

                    // Initialize DataTable
                    tasksTable = $('#tasks_table').DataTable({
                        data: response.data,
                        columns: [{
                                data: 'task_id'
                            },
                            {
                                data: 'task_name'
                            },
                            {
                                data: 'priority_name'
                            },
                            {
                                data: 'task_status_id',
                                render: function(data, type, row) {
                                    let options = Object.keys(statuses).map(id =>
                                        `<option value="${id}" ${id == data ? 'selected' : ''}>${statuses[id]}</option>`
                                    ).join('');
                                    return `<select class="task-status form-select w-auto" data-id="${row.task_id}">
                                    ${options}
                                </select>`;
                                }
                            },
                            {
                                data: 'task_description'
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
                                data: 'department_name'
                            },
                            {
                                data: 'task_manager_notes'
                            },
                            {
                                data: 'task_id',
                                render: function(data) {
                                    return `
                        <div class="nowrap">
                          <button type="button" class="btn btn-icon btn-success p-1 m-0 open-modal"
                              title="Edit" 
                              data-action="edit"
                              value="${data}">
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
                        `<option ${statuses[id] === "Pending" ? "selected" : ""} value="${id}">${statuses[id]}</option>`).join('');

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
                        if (settings.nTable.id !== 'tasks_table') return true; // ignore other DataTables
                        const selectedStatus = $('#filter_status').val();
                        if (!selectedStatus) return true; // no filter

                        // preferred: get the row's original data object
                        const rowData = tasksTable.row(dataIndex).data();
                        let rowStatus = rowData && rowData.task_status_id !== undefined ?
                            String(rowData.task_status_id) :
                            null;

                        // fallback: if rowData missing, read the select value from the DOM
                        if (rowStatus === null) {
                            const trNode = tasksTable.row(dataIndex).node();
                            rowStatus = trNode ? $(trNode).find('select.task-status').val() : null;
                        }

                        return !selectedStatus || rowStatus == selectedStatus;
                    };

                    $.fn.dataTable.ext.search.push(window.statusFilter);


                    // ✅ Redraw on change
                    $(document).on('change', '#filter_status', function() {
                        tasksTable.draw();
                    });

                    // keep underlying row data in sync when user changes the select inside the table
                    $(document).on('change', 'select.task-status', function() {
                        const newVal = $(this).val();
                        const tr = $(this).closest('tr');
                        const row = tasksTable.row(tr);
                        const rd = row.data();
                        if (rd) {
                            rd.task_status_id = newVal; // update underlying data
                            row.data(rd); // write back to DataTables cache
                        }
                        // optional: send AJAX update to server here, if you persist status changes
                        tasksTable.draw(false); // redraw but keep paging
                    });

                    tasksTable.draw();
                }
            });
        }

        $(document).on('click', '.open-modal', function() {
            const action = $(this).data('action');
            if (action === 'add' || action === 'edit') {
                $('#universal_modal').html(
                    '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-fullscreen-lg-down"></div>'
                );
            }
            $('#universal_modal .modal-dialog').html('<div class = "modal-content"></div>');
            const id = $(this).val() || '';
            let path = '';
            if (action === 'add' || action === 'edit') {
                path = 'add-edit';
            }
            $('#universal_modal .modal-content').html('<div class="p-5 text-center">Loading...</div>');

            $.ajax({
                url: 'tasks/' + path + '.php',
                method: 'POST',
                data: {
                    id: id
                },
                success: function(response) {
                    $('#universal_modal .modal-content').html(response);
                    if (action === 'add' || action === 'edit') {
                        $.ajax({
                            url: 'tasks/form_selects.php',
                            method: 'POST',
                            dataType: 'json',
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
                                }
                            },
                            error: function(xhr, status, error) {
                                Swal.fire('Error', 'Failed to load selects.', 'error');
                                console.error(error);
                            }
                        });

                        if (id) {
                            $.ajax({
                                url: 'tasks/get.php',
                                method: 'POST',
                                data: {
                                    id: id
                                },
                                success: function(data) {
                                    $('#universal_modal input[name="name"]').val(data.task.task_name);
                                    $('#universal_modal select[name="department_id"]').val(data.task.department_id);
                                    $('#universal_modal select[name="priority_id"]').val(data.task.priority_id);
                                    $('#universal_modal select[name="status_id"]').val(data.task.status_id);
                                    $('#universal_modal input[name="start_date"]').val(data.task.task_start_date);
                                    $('#universal_modal input[name="end_date"]').val(data.task.task_end_date);
                                    $('#universal_modal input[name="estimated_end_date"]').val(data.task.task_estimated_end_date);
                                    $('#universal_modal input[name="description"]').val(data.task.task_description);
                                    $('#universal_modal input[name="notes"]').val(data.task.task_notes);
                                    $('#universal_modal select[name="intern_ids[]"]').val(data.task.intern_ids);
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire('Error', 'Failed to load data.', 'error');
                                    console.error(error);
                                }
                            });
                        }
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
            if (action === 'edit' || action === 'add') {
                path = 'add-edit';
            }
            let formData = new FormData(this);
            $.ajax({
                url: 'tasks/' + path + '_action.php',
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
                                task_name: response.data.task_name,
                                priority_name: priorities[response.data.priority_id],
                                task_status_id: response.data.status_id,
                                task_description: response.data.task_description,
                                task_start_date: response.data.task_start_date,
                                task_end_date: response.data.task_end_date,
                                task_estimated_end_date: response.data.task_estimated_end_date,
                                department_name: departments[response.data.department_id],
                                task_manager_notes: response.data.task_manager_notes
                            };
                            tasksTable.row.add(newRow).draw(false);
                        } else if (action === 'edit') {
                            let newRow = {
                                task_id: response.data.task_id,
                                task_name: response.data.task_name,
                                priority_name: priorities[response.data.priority_id],
                                task_status_id: response.data.status_id,
                                task_description: response.data.task_description,
                                task_start_date: response.data.task_start_date,
                                task_end_date: response.data.task_end_date,
                                task_estimated_end_date: response.data.task_estimated_end_date,
                                department_name: departments[response.data.department_id],
                                task_manager_notes: response.data.task_manager_notes
                            };
                            tasksTable.row('#' + response.data.task_id).data(newRow).draw(false);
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
                        url: "tasks/delete.php",
                        method: "POST",
                        dataType: 'json',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Deleted!', response.message, 'success');
                                tasksTable.row('#' + id).remove().draw(false);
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

        $(document).on('change', '.task-department', function() {
            const department_id = $(this).val();

            $.ajax({
                url: 'tasks/update_interns_select.php',
                type: 'POST',
                data: {
                    department_id: department_id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        intern_select = $('#universal_form .intern-select');
                        intern_select.empty();
                        const interns = response.data.interns;
                        intern_select.empty();
                        interns.forEach(item => {
                            intern_select.append(
                                $('<option>', {
                                    value: item.intern_id,
                                    text: item.intern_name
                                })
                            );
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to fetch interns', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Error while trying to fetch interns', 'error');
                    console.error(error);
                }

            });
        });

        // // Add new
        // $('#add_new_task').on('click', function() {
        //     let name = $('#add_task_name').val().trim();
        //     let description = $('#add_task_description').val().trim();
        //     let priority = $('#add_task_priority').val();
        //     let interns_ids = $('#add_task_interns').val();
        //     let notes = $('#add_task_notes').val().trim();
        //     let status_id = $('#add_task_status').val().trim();
        //     let department_id = $('#add_task_department').val().trim();
        //     if (name === "") {
        //         Swal.fire({
        //             icon: 'warning',
        //             title: 'Missing Data',
        //             text: 'Please fill in name.'
        //         });
        //     } else {
        //         $.ajax({
        //             url: 'create_task_action.php',
        //             type: 'POST',
        //             data: {
        //                 name: name,
        //                 description: description,
        //                 priority_id: priority,
        //                 intern_ids: interns_ids,
        //                 notes: notes,
        //                 status_id: status_id,
        //                 department_id: department_id,
        //                 action: 'insert'
        //             },
        //             success: function(response) {
        //                 if (response === 'inserted') {
        //                     const modal = bootstrap.Modal.getInstance(document.getElementById('create_task'));
        //                     modal.hide();
        //                     $('#add_task_name').val('');
        //                     $('#add_task_description').val('');
        //                     $('#add_task_notes').val('');
        //                     showTasks();
        //                     Swal.fire({
        //                         icon: 'success',
        //                         title: 'Inserted Task'
        //                     });
        //                 } else if (response === 'inserted-assigned') {
        //                     const modal = bootstrap.Modal.getInstance(document.getElementById('create_task'));
        //                     modal.hide();
        //                     $('#add_task_name').val('');
        //                     $('#add_task_description').val('');
        //                     $('#add_task_notes').val('');
        //                     showTasks();
        //                     Swal.fire({
        //                         icon: 'success',
        //                         title: 'Inserted And Assigned'
        //                     });
        //                 } else {
        //                     Swal.fire({
        //                         icon: 'error',
        //                         title: 'Error',
        //                         text: 'An unexpected error occurred.'
        //                     });
        //                 }
        //             }
        //         });
        //     }
        // });

        // $('.modal').on('hidden.bs.modal', function() {
        //     $('.modal-backdrop').remove();
        // });

        // // Edit task
        // $(document).on('click', '.edit', function() {
        //     let id = $(this).val();

        //     $.ajax({
        //         url: 'get_task_form.php',
        //         type: 'GET',
        //         data: {
        //             id: id
        //         },
        //         success: function(response) {
        //             $('#modal_edit_task').html(response);
        //             $('#edit_task_modal').modal('show');
        //         },
        //         error: function() {
        //             Swal.fire('Error', 'Could not load the form.', 'error');
        //         }
        //     });
        // });

        // $(document).on('click', '#edit_task_btn', function() {
        //     let id = $('#edit_task_id').val();
        //     let name = $('#edit_task_name').val().trim();
        //     let description = $('#edit_task_description').val().trim();
        //     let priority = $('#edit_task_priority').val();
        //     let notes = $('#edit_task_notes').val().trim();
        //     if (name === "") {
        //         Swal.fire({
        //             icon: 'warning',
        //             title: 'Missing Data',
        //             text: 'Please fill in name.'
        //         });
        //     } else {
        //         $.ajax({
        //             url: 'update_task_action.php',
        //             type: 'POST',
        //             data: {
        //                 id: id,
        //                 name: name,
        //                 description: description,
        //                 priority_id: priority,
        //                 notes: notes,
        //                 action: 'update'
        //             },
        //             success: function(response) {
        //                 if (response === 'updated') {
        //                     const modal = bootstrap.Modal.getInstance(document.getElementById('edit_task_modal'));
        //                     modal.hide();
        //                     $('#edit_task_name').val('');
        //                     $('#edit_task_description').val('');
        //                     $('#edit_task_notes').val('');
        //                     showTasks();
        //                     Swal.fire({
        //                         icon: 'success',
        //                         title: 'Updated Task'
        //                     });
        //                 } else {
        //                     Swal.fire({
        //                         icon: 'error',
        //                         title: 'Error',
        //                         text: 'An unexpected error occurred.'
        //                     });
        //                 }
        //             }
        //         });
        //     }
        // });

        // $(document).on('click', '.view', function() {
        //     let id = $(this).val();
        //     $.ajax({
        //         url: 'get_assign_form.php',
        //         type: 'GET',
        //         data: {
        //             id: id
        //         },
        //         success: function(response) {
        //             $('#modal_edit_assign_task').html(response);
        //             $('#edit_assign_task_modal').modal('show');
        //         },
        //         error: function() {
        //             Swal.fire('Error', 'Could not load the form.', 'error');
        //         }
        //     });
        // });

        // $(document).on('click', '#edit_assign_task_btn', function() {
        //     let id = $('#edit_task_id').val();
        //     let assigned_interns = $('#edit_task_interns').val();
        //     $.ajax({
        //         url: 'update_assign_task_action.php',
        //         type: 'POST',
        //         data: {
        //             id: id,
        //             assigned_interns: assigned_interns,
        //             action: 'update'
        //         },
        //         success: function(response) {
        //             if (response === 'updated_assigned') {
        //                 const modal = bootstrap.Modal.getInstance(document.getElementById('edit_assign_task_modal'));
        //                 modal.hide();
        //                 showTasks();
        //                 Swal.fire({
        //                     icon: 'success',
        //                     title: 'Updated',
        //                     text: 'Task Assignments has been updated!'
        //                 });
        //             } else if (response === 'updated') {
        //                 const modal = bootstrap.Modal.getInstance(document.getElementById('edit_assign_task_modal'));
        //                 modal.hide();
        //                 showTasks();
        //                 Swal.fire({
        //                     icon: 'success',
        //                     title: 'Updated',
        //                     text: 'Task Assignments are all removed!'
        //                 });
        //             } else {
        //                 Swal.fire({
        //                     icon: 'Error',
        //                     title: 'Error',
        //                     text: 'An unexpected error occurred.'
        //                 });
        //             }
        //         }
        //     });

        // });

        // Delete
        // $(document).on('click', '.delete', function() {
        //     let id = $(this).val();
        //     $.ajax({
        //         type: "GET",
        //         url: "check_task_assignments.php",
        //         data: {
        //             id: id
        //         },
        //         success: function(data) {
        //             let messageText = "";

        //             if (data.trim() === 'failed') {
        //                 messageText = "This assigned task will be deleted permanently!";
        //             } else if (data === 'success') {
        //                 messageText = "This task will be deleted permanently!";
        //             }
        //             Swal.fire({
        //                 title: 'Are you sure?',
        //                 text: messageText,
        //                 icon: 'warning',
        //                 showCancelButton: true,
        //                 confirmButtonColor: '#d33',
        //                 cancelButtonColor: '#3085d6',
        //                 confirmButtonText: 'Yes, delete it!',
        //                 cancelButtonText: 'Cancel'
        //             }).then((result) => {
        //                 if (result.isConfirmed) {
        //                     $.ajax({
        //                         type: "POST",
        //                         url: "delete_task_ajax.php",
        //                         data: {
        //                             id: id,
        //                             action: 'delete'
        //                         },
        //                         success: function(response) {
        //                             if (response === 'deleted') {
        //                                 Swal.fire({
        //                                     icon: 'success',
        //                                     title: 'Deleted!',
        //                                     text: 'Task has been deleted.',
        //                                     timer: 1500,
        //                                     showConfirmButton: false
        //                                 });
        //                                 showTasks();
        //                             } else {
        //                                 Swal.fire({
        //                                     icon: 'error',
        //                                     title: 'Error',
        //                                     text: 'Could not delete the Task.'
        //                                 });
        //                             }
        //                         }
        //                     });
        //                 }
        //             });
        //         },
        //         error: function() {
        //             Swal.fire({
        //                 icon: 'error',
        //                 title: 'Error',
        //                 text: 'Can\'t fetch assignments',
        //                 timer: 1500,
        //                 showConfirmButton: false
        //             });
        //         }
        //     });
        // });

        // function load_datatable() {

        //     $('#tasks_table').DataTable({
        //         pageLength: 10,
        //         lengthChange: true,
        //         searching: true,
        //         ordering: true,
        //         info: true,
        //         autoWidth: false,
        //         responsive: true,
        //         scrollX: true,
        //         language: {
        //             search: "_INPUT_",
        //             searchPlaceholder: "Search interns...",
        //             paginate: {
        //                 previous: "<",
        //                 next: ">"
        //             }
        //         }
        //     });

        // }


    });
</script>


<?php include 'common/footer.php'; ?>