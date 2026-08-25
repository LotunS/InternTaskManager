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
                    <h3 class="mb-0">Supervisors Table</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Supervisors Table</li>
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
                            <button type="button" class="btn btn-click btn-warning open-modal float-end" data-action="add">Add
                                Supervisor</button>
                        </div>
                        <div id="supervisorsTable" class="card-body">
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
        showSupervisors();

        function showSupervisors() {
            $.ajax({
                url: 'show_supervisors_ajax.php',
                type: 'POST',
                data: {
                    action: 'show'
                },
                success: function(response) {
                    $('#supervisorsTable').html(response);
                    load_datatable();
                }
            });
        }

        $(document).on('click', '.open-modal', function() {
            const action = $(this).data('action');
            const id = $(this).val() || '';
            $('#universal_modal').html(
                '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down"></div>'
            );
            $('#universal_modal .modal-dialog').html('<div class = "modal-content"></div>');
            $('#universal_modal .modal-content').html('<div class="p-5 text-center">Loading...</div>');


            $.post('supervisor_' + action + '.php', {
                id: id
            }, function(response) {
                $('#universal_modal .modal-content').html(response);
                $.ajax({
                    url: 'supervisor_form_selects.php',
                    method: 'POST',
                    data: {
                        id: id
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
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error', 'Failed to load selects.', 'error');
                        console.error(error);
                    }
                });

                $('#universal_modal').modal('show');
            });
        });

        $(document).on('click', '.edit', function() {
            const id = $(this).val();
            $.ajax({
                url: 'supervisor_get.php',
                method: 'POST',
                data: {
                    id: id
                },
                success: function(data) {
                    $('#modal_edit_supervisor input[name="id"]').val(data.user_id);
                    $('#modal_edit_supervisor input[name="name"]').val(data.user_name);
                    $('#modal_edit_supervisor input[name="email"]').val(data.user_email);
                    $('#modal_edit_supervisor input[name="phone"]').val(data.user_phone);
                    $('#modal_edit_supervisor select[name="role_id"]').val(data.role_id);

                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to load supervisor data.', 'error');
                    console.error(error);
                }
            });
        });

        $(document).on('click', '.confirm-action', function(e) {
            e.preventDefault();
            const action = $(this).data('action');
            const formData = $('#modal_form').serialize();
            $.ajax({
                url: 'supervisor_' + action + '_action.php',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response === 'failed') {
                        Swal.fire('Warning', 'Passwords don\'t match', 'warning');
                    } else if (response === 'exists') {
                        Swal.fire('Warning', 'This field exists already', 'warning');
                    } else if (response === 'invalid') {
                        Swal.fire('Invalid', 'Invalid entries', 'warning');
                    } else if (response === 'inserted') {
                        Swal.fire('Success', 'Supervisor inserted', 'success');
                        $('#universal_modal').modal('hide');
                        showSupervisors();
                    } else if (response === 'updated') {
                        Swal.fire('Success', 'Supervisor updated', 'success');
                        $('#universal_modal').modal('hide');
                        showSupervisors();
                    } else if (response === 'mismatch') {
                        Swal.fire('Invalid', 'Passwords don\'t match', 'warning');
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
                text: "This supervisor will be deleted forever.",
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
                        url: "supervisor_delete.php",
                        data: {
                            id: id,
                            action: 'delete'
                        },
                        success: function(response) {
                            if (response === 'deleted') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: 'Supervisor has been deleted.',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                showSupervisors();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Could not delete the Supervisor.'
                                });
                            }
                        }
                    });
                }
            });
        });

        function load_datatable() {

            $('#supervisors_table').DataTable({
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
                    searchPlaceholder: "Search...",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                },
                dom: `
                        <"top d-flex justify-content-between align-items-center mb-2"
                        l
                        f
                        >
                        t
                        <"bottom d-flex justify-content-center mt-2" p>
                        <"clear">
                        `,
            });

        }


    });
</script>


<?php include 'common/footer.php'; ?>