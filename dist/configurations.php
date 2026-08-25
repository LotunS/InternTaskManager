<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo '<script>window.location.href="login.php"</script>';
}
?>
<?php include 'common/header.php'; ?>
<style>
    table.dataTable thead th {
        color: #fff !important;
    }
</style>
<main class="app-main">
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Configurations</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Configurations</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                <!-- Departments -->
                <div class="col-md-6 mt-3">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Departments</h5>
                            <div class="ms-auto">
                                <button class="btn btn-warning btn-click btn-sm" onclick="openModal('departments', 'department_id', 'department_name')">Add</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="table_departments" class="table text-white table-bordered table-striped w-100"></table>
                        </div>
                    </div>
                </div>

                <!-- Intern Statuses -->
                <div class="col-md-6 mt-3">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Intern Statuses</h5>
                            <div class="ms-auto">
                                <button class="btn btn-warning btn-click btn-sm" onclick="openModal('intern_statuses', 'intern_status_id', 'intern_status_name')">Add</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="table_intern_statuses" class="table table-bordered table-striped w-100"></table>
                        </div>
                    </div>
                </div>

                <!-- Task Statuses -->
                <div class="col-md-6 mt-3">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Task Statuses</h5>
                            <div class="ms-auto">
                                <button class="btn btn-warning btn-click btn-sm" onclick="openModal('task_statuses', 'task_status_id', 'task_status_name')">Add</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="table_task_statuses" class="table table-bordered table-striped w-100"></table>
                        </div>
                    </div>
                </div>

                <!-- Assigned Task Statuses -->
                <div class="col-md-6 mt-3">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Assigned Task Statuses</h5>
                            <div class="ms-auto">
                                <button class="btn btn-warning btn-click btn-sm" onclick="openModal('assigned_task_statuses', 'assigned_task_statuses_id', 'assigned_task_status_name')">Add</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="table_assigned_task_statuses" class="table table-bordered table-striped w-100"></table>
                        </div>
                    </div>
                </div>

            </div>


        </div>
    </div>

    <script>
        let currentTable = '';
        let currentTableKeys = {};

        $(document).ready(function() {
            initTable('intern_statuses', '#table_intern_statuses', 'Intern Status Name', 'intern_status_id', 'intern_status_name');
            initTable('task_statuses', '#table_task_statuses', 'Task Status Name', 'task_status_id', 'task_status_name');
            initTable('assigned_task_statuses', '#table_assigned_task_statuses', 'Assigned Task Status Name', 'assigned_task_status_id', 'assigned_task_status_name');
            initTable('departments', '#table_departments', 'Department Name', 'department_id', 'department_name');

            // Handle form submit
            $(document).on('submit', '#configForm', function(e) {
                e.preventDefault();
                let id = $('#record_id').val();
                let name = $('#record_name').val();
                let action = id ? 'update' : 'insert';

                $.ajax({
                    url: `configurations/${currentTable}.php`,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: action,
                        [currentTableKeys.idKey]: id,
                        [currentTableKeys.nameKey]: name
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#universal_modal').modal('hide');
                            $('#configForm')[0].reset();
                            $(`#table_${currentTable}`).DataTable().ajax.reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error', 'Failed to load data.', 'error');
                        console.error(error);
                    }
                });
            });

        });

        function initTable(tableName, selector, colName, idKey, nameKey) {
            $(selector).DataTable({
                ajax: {
                    url: `configurations/${tableName}.php`,
                    type: 'POST',
                    data: {
                        action: 'fetch'
                    },
                    dataSrc: 'data'
                },
                columns: [{
                        data: idKey,
                        title: "#"
                    },
                    {
                        data: nameKey,
                        title: colName
                    },
                    {
                        data: null,
                        title: "Actions",
                        render: function(row) {
                            return `
                            <div class="nowrap">
                                <button class="btn btn-icon btn-success" onclick="editRecord('${tableName}', '${idKey}', '${nameKey}', ${row[idKey]}, '${row[nameKey]}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-icon btn-danger" onclick="deleteRecord('${tableName}', '${row[idKey]}', '${idKey}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>`;
                        }
                    }
                ]
            });
        }

        function openModal(tableName, idKey, nameKey) {
            currentTable = tableName;
            currentTableKeys = {
                idKey,
                nameKey
            };

            $('#universal_modal').html(
                '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">'
            );
            $.ajax({
                url: `configurations/universal_form.php`,
                method: 'POST',
                success: function(response) {
                    $('#universal_modal .modal-dialog').html(response);
                    $('#modalTitle').text('Add ' + tableName.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()));
                    $('#record_id').val('');
                    $('#record_name').val('');
                    $('#label_name').text('Name');
                    $('#universal_modal').modal('show');
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to load modal.', 'error');
                    console.error(error);
                }
            });

        }

        function editRecord(tableName, idKey, nameKey, id, name) {
            currentTable = tableName;
            currentTableKeys = {
                idKey,
                nameKey
            };

            $('#universal_modal').html(
                '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">'
            );
            $.ajax({
                url: `configurations/universal_form.php`,
                method: 'POST',
                success: function(response) {
                    $('#universal_modal .modal-dialog').html(response);
                    $('#modalTitle').text('Edit ' + tableName.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()));
                    $('#record_id').val(id);
                    $('#record_name').val(name);
                    $('#label_name').text('Name');
                    $('#universal_modal').modal('show');
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to load modal.', 'error');
                    console.error(error);
                }
            });

        }

        function deleteRecord(tableName, id, idKey) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This data will be deleted forever.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `configurations/${tableName}.php`,
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'delete',
                            [idKey]: id
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#universal_modal').modal('hide');
                                $(`#table_${tableName}`).DataTable().ajax.reload();
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire('Error', 'Failed to delete data.', 'error');
                            console.error(error);
                        }
                    });
                }
            });
        }
    </script>

    <!--end::App Content-->
</main>

<?php include 'common/footer.php'; ?>