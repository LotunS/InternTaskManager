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
          <h3 class="mb-0">Interns Table</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Interns Table</li>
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
              <button type="button" class="btn btn-click btn-warning float-end mx-2" data-bs-toggle="modal"
                data-bs-target="#add_intern">
                Add Intern
              </button>

              <button type="button" class="btn btn-click btn-warning float-end" data-bs-toggle="modal"
                data-bs-target="#create_task">
                Add Task
              </button>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="interns_table" class="table table-hover table-striped">
                  <thead class="table-dark">
                    <tr>
                      <th><input type="checkbox" id="selectAllInterns">All</th>
                      <th style="width: 10px">#</th>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <th>Start Date</th>
                      <th>End Date</th>
                      <th>Department</th>
                      <th>Target</th>
                      <th>Supervisor</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    include 'render_interns_table.php';
                    ?>
                  </tbody>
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

    $(document).on('click', '.eval', function() {
      let id = $(this).val();

      $.ajax({
        url: 'intern_eval.php',
        type: 'POST',
        data: {
          id: id
        },
        success: function(response) {
          if (response === 'failed') {

          } else if (response === 'success') {

          }
        },
        error: function() {
          Swal.fire('Error', 'Could not load the form.', 'error');
        }
      });
    });

    $(document).on('change', '.intern-status', function() {
      const internId = $(this).data('id');
      const newStatus = $(this).val();

      $.ajax({
        url: 'update_intern_status.php',
        type: 'POST',
        data: {
          intern_id: internId,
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

    // $(document).on('click', '.done', function () {
    //   let id = $(this).val();

    //   Swal.fire({
    //     title: 'Are you sure?',
    //     text: 'This intern will be marked as done.',
    //     icon: 'warning',
    //     showCancelButton: true,
    //     confirmButtonColor: '#3085d6',
    //     cancelButtonColor: '#d33',
    //     confirmButtonText: 'Yes, complete the internship!',
    //     cancelButtonText: 'Cancel'
    //   }).then((result) => {
    //     if (result.isConfirmed) {
    //       $.ajax({
    //         type: "POST",
    //         url: "intern_done.php",
    //         data: {
    //           id: id
    //         },
    //         success: function (response) {
    //           if (response === 'done') {
    //             Swal.fire({
    //               icon: 'success',
    //               title: 'Completed!',
    //               text: 'Intership has been completed.',
    //               timer: 1500,
    //               showConfirmButton: false
    //             });
    //             // Show();
    //             location.reload();
    //           } else {
    //             Swal.fire({
    //               icon: 'error',
    //               title: 'Error',
    //               text: 'Could not complete the internship.'
    //             });
    //           }
    //         }
    //       });
    //     }
    //   });
    // })


    // $(document).on('click', '.undone', function () {
    //   let id = $(this).val();

    //   Swal.fire({
    //     title: 'Are you sure?',
    //     text: 'This intern will be marked as undone.',
    //     icon: 'warning',
    //     showCancelButton: true,
    //     confirmButtonColor: '#3085d6',
    //     cancelButtonColor: '#d33',
    //     confirmButtonText: 'Yes, remove the completion!',
    //     cancelButtonText: 'Cancel'
    //   }).then((result) => {
    //     if (result.isConfirmed) {
    //       $.ajax({
    //         type: "POST",
    //         url: "intern_undone.php",
    //         data: {
    //           id: id
    //         },
    //         success: function (response) {
    //           if (response === 'undone') {
    //             Swal.fire({
    //               icon: 'success',
    //               title: 'Completed!',
    //               text: 'Intership is now On-going.',
    //               timer: 1500,
    //               showConfirmButton: false
    //             });
    //             // Show();
    //             location.reload();
    //           } else {
    //             Swal.fire({
    //               icon: 'error',
    //               title: 'Error',
    //               text: 'Could not change the internship\'s status.'
    //             });
    //           }
    //         }
    //       });
    //     }
    //   });
    // });

    $(document).on('click', '.open-modal', function() {
      const action = $(this).data('action');
      const id = $(this).val() || '';
      $('#universal_modal .modal-content').html('<div class="p-5 text-center">Loading...</div>');

      $.ajax({
        url: 'intern_' + action + '.php',
        method: 'POST',
        data: {
          id: id
        },
        success: function(response) {

          $('#universal_modal .modal-content').html(response);
          const modal = new bootstrap.Modal(document.getElementById('universal_modal'));
          $.ajax({
            url: 'get_intern.php',
            method: 'POST',
            data: {
              id: id
            },
            dataType: 'json',
            success: function(response) {
              if (response.success && response.data) {
                const internData = response.data;

                $('input[name="id"]').val(internData.intern_id || '');
                $('input[name="evaluation"]').val(internData.intern_evaluation || '');
                $('input[name="guidance"]').val(internData.intern_guidance || '');
                $('input[name="completion"]').val(internData.intern_target_completion || 0);
                $('#completionNumber').val(internData.intern_target_completion || 0);
                $('input[name="notes"]').val(internData.intern_notes || '');

                // Update the range slider background
                // const range = document.getElementById('completionRange');
                // if (range) {
                //   const value = internData.intern_target_completion || 0;
                //   range.style.background = `linear-gradient(to right, #223469 0%, #223469 ${value}%, #e9ecef ${value}%, #e9ecef 100%)`;
                // }
              } else {
                console.error('Failed to load intern data:', response.error);
              }
            },
            error: function(xhr, status, error) {
              Swal.fire('Error', 'Failed to load intern data.', 'error');
              console.error(error);
            }
          });
          modal.show();
        },
        error: function(xhr, status, error) {
          Swal.fire('Error', 'Failed to open modal.', 'error');
          console.error(error);
        }
      });
    });

    // Handle status toggle
    //  $(document).on('click', '.toggle-status', function () {
    //      const id = $(this).val();
    //      const targetStatus = $(this).data('target-status');
    //      const currentStatus = $(this).data('current-status');

    //      console.log('Toggle Status Debug:', {
    //          id: id,
    //          targetStatus: targetStatus,
    //          currentStatus: currentStatus
    //      });

    //      let statusText = targetStatus == 2 ? 'In Progress' : 'Pending';
    //      let confirmText = `Are you sure you want to change this intern's status to ${statusText}?`;

    //      console.log('Status Text:', statusText);

    //      Swal.fire({
    //          title: 'Change Status',
    //          text: confirmText,
    //          icon: 'question',
    //          showCancelButton: true,
    //          confirmButtonColor: '#3085d6',
    //          cancelButtonColor: '#d33',
    //          confirmButtonText: 'Yes, change it!',
    //          cancelButtonText: 'Cancel'
    //      }).then((result) => {
    //          if (result.isConfirmed) {
    //              $.ajax({
    //                  type: "POST",
    //                  url: "toggle_intern_status.php",
    //                  data: {
    //                      id: id,
    //                      target_status: targetStatus
    //                  },
    //                  success: function (response) {
    //                      if (response === 'updated') {
    //                          Swal.fire({
    //                              icon: 'success',
    //                              title: 'Status Updated!',
    //                              text: `Intern status changed to ${statusText}.`,
    //                              timer: 2000,
    //                              showConfirmButton: false
    //                          });
    //                          location.reload();
    //                      } else {
    //                          Swal.fire({
    //                              icon: 'error',
    //                              title: 'Error',
    //                              text: 'Could not update the intern status.'
    //                          });
    //                      }
    //                  },
    //                  error: function () {
    //                      Swal.fire({
    //                          icon: 'error',
    //                          title: 'Error',
    //                          text: 'Could not process the status change.'
    //                      });
    //                  }
    //              });
    //          }
    //      });
    //  });

    // Handle evaluation form submission
    $(document).on('click', '.confirm-action', function(e) {
      e.preventDefault();
      const action = $(this).data('action');
      const formData = $('#modal_form').serialize();

      $.ajax({
        url: 'intern_' + action + '_action.php',
        type: 'POST',
        data: formData,
        success: function(response) {
          if (response === 'invalid') {
            Swal.fire('Invalid', 'Invalid entries', 'warning');
          } else if (response === 'updated') {
            Swal.fire('Success', 'Evaluation updated successfully', 'success');
            $('#universal_modal').modal('hide');
            location.reload();
          } else {
            Swal.fire('Error', 'An unexpected error occurred.', 'error');
          }
        },
        error: function() {
          Swal.fire('Error', 'Could not process the evaluation.', 'error');
        }
      });
    });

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
            console.log(response);
            if (response === 'inserted') {
              const modal = bootstrap.Modal.getInstance(document.getElementById('create_task'));
              modal.hide();
              $('#add_task_name').val('');
              $('#add_task_description').val('');
              $('#add_task_notes').val('');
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

    $('#interns_table').DataTable({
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

  });

  // Range slider functionality for completion percentage
  // $(document).on('input', '#completionRange', function() {
  //   const value = this.value;
  //   $('#completionNumber').val(value);
  //   this.style.background = `linear-gradient(to right, #223469 0%, #223469 ${value}%, #e9ecef ${value}%, #e9ecef 100%)`;
  // });

  // $(document).on('input', '#completionNumber', function() {
  //   const value = this.value;
  //   $('#completionRange').val(value);
  //   $('#completionRange')[0].style.background = `linear-gradient(to right, #223469 0%, #223469 ${value}%, #e9ecef ${value}%, #e9ecef 100%)`;
  // });

  // // Initialize range slider background on modal show
  // $(document).on('shown.bs.modal', '#universal_modal', function() {
  //   const range = document.getElementById('completionRange');
  //   if (range) {
  //     const value = range.value || 0;
  //     range.style.background = `linear-gradient(to right, #223469 0%, #223469 ${value}%, #e9ecef ${value}%, #e9ecef 100%)`;
  //   }
  // });
  $(document).on('change', '.intern-status', function() {
    const $select = $(this);
    const intern_id = $select.data('id');
    const new_status = $select.val();

    // get DataTable row object
    const table = $('#yourTableId').DataTable();
    const row = table.row($select.closest('tr'));
    const rowData = row.data();

    $.ajax({
      url: 'update_intern_status.php',
      type: 'POST',
      data: {
        intern_id,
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
                url: 'interns/get_sweet_select.php',
                method: 'POST',
                dataType: 'json',
                success: function(data) {
                  const select = Swal.getPopup().querySelector('#statusSelect');
                  select.innerHTML = '';
                  data.statuses.forEach(status => {
                    const option = document.createElement('option');
                    option.value = status.id;
                    option.textContent = status.name;
                    select.appendChild(option);
                  });
                  // preselect current value
                  select.value = current_status_id;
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
                url: "interns/update_intern_status_transition.php",
                method: "POST",
                dataType: 'json',
                data: {
                  intern_id,
                  task_ids: response.data.extra_status_ids,
                  assigned_status_id: selectedStatusId,
                  status_id: new_status
                },
                success: function(data) {
                  if (!data.success) {
                    Swal.fire('Error', data.message, 'error');
                    // revert in DataTable
                    rowData.intern_status_id = current_status_id;
                    row.data(rowData).invalidate().draw(false);
                  } else {
                    Swal.fire('Success', data.message, 'success');
                    // update DataTable internal data
                    rowData.intern_status_id = selectedStatusId;
                    row.data(rowData).invalidate().draw(false);
                  }
                },
                error: function() {
                  Swal.fire('Error', 'Failed to update intern', 'error');
                  rowData.intern_status_id = current_status_id;
                  row.data(rowData).invalidate().draw(false);
                }
              });
            } else {
              // Cancelled: revert both DOM and DataTable data
              $select.val(current_status_id);
              rowData.intern_status_id = current_status_id;
              row.data(rowData).invalidate().draw(false);
            }
          });

        } else {
          // no extra status ids: just revert to current
          $select.val(rowData.intern_status_id);
        }
      },
      error: function(xhr, status, error) {
        Swal.fire('Error', 'Error while trying to update status.', 'error');
        console.error(error);
        // revert in DOM and DataTable
        $select.val(rowData.intern_status_id);
      }
    });
  });


  const allClasses = new Set();

  document.querySelectorAll('*').forEach(el => {
    el.classList.forEach(cls => allClasses.add(cls));
  });
</script>


<?php include 'common/footer.php'; ?>