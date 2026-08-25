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
              <button type="button" class="btn btn-click btn-warning float-end mx-2 open-modal"
                data-action="add"
                data-type="intern">
                Add Intern
              </button>

              <button type="button" class="btn btn-click btn-warning float-end open-modal"
                data-action="add"
                data-type="task">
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
    let internsTable;
    let internChecked = [];

    // Departments mapping: department_id => department_name
    const departments = {};
    <?php foreach ($departments as $dept) { ?>
      departments[<?= $dept['department_id'] ?>] = "<?= addslashes($dept['department_name']) ?>";
    <?php } ?>

    // Supervisors mapping: user_id => user_name
    const supervisors = {};
    <?php foreach ($supervisors as $sup) { ?>
      supervisors[<?= $sup['user_id'] ?>] = "<?= addslashes($sup['user_name']) ?>";
    <?php } ?>

    showInterns();

    $('#selectAllInterns').on('change', function() {
      // Set all check-intern checkboxes to the same checked state as #selectAllInterns
      $('.check-intern').prop('checked', this.checked);
    });

    $('#interns_table').on('change', '.check-intern', function() {
      const value = String(this.value);

      if (this.checked) {
        // Add if not already in array
        if (!internChecked.includes(value)) {
          internChecked.push(value);
        }
      } else {
        // Remove if unchecked
        internChecked = internChecked.filter(id => id !== value);
      }

    });

    function showInterns() {
      $.ajax({
        url: 'interns/fetch.php',
        method: 'POST',
        dataType: 'json',
        success: function(response) {
          response.statuses.forEach(s => {
            statuses[s.intern_status_id] = s.intern_status_name;
          });

          if ($.fn.DataTable.isDataTable('#interns_table')) {
            $('#interns_table').DataTable().destroy();
          }

          // Initialize DataTable
          internsTable = $('#interns_table').DataTable({
            data: response.data,
            columns: [{
                data: 'intern_id',
                render: function(data) {
                  return `<input type="checkbox" class="check-intern" value="${data}">`;
                }
              },
              {
                data: 'intern_id'
              },
              {
                data: 'intern_name'
              },
              {
                data: 'intern_email'
              },
              {
                data: 'intern_phone'
              },
              {
                data: 'intern_start_date'
              },
              {
                data: 'intern_end_date'
              },
              {
                data: 'department_name'
              },
              {
                data: 'intern_target'
              },
              {
                data: 'user_name'
              },
              {
                data: 'intern_status_id',
                render: function(data, type, row) {
                  let options = Object.keys(statuses).map(id =>
                    `<option value="${id}" ${id == data ? 'selected' : ''}>${statuses[id]}</option>`
                  ).join('');
                  return `<select class="intern-status form-select w-auto" data-id="${row.intern_id}">
                                    ${options}
                                </select>`;
                }
              },
              {
                data: 'intern_id',
                render: function(data) {
                  return `
                        <div class="nowrap">
                          <button type="button" class="btn btn-icon btn-primary p-1 m-0 open-modal" 
                              title="Evaluation" 
                              data-action="eval"
                              data-type="intern"
                              value="${data}">
                              <i class="fas fa-circle-info"></i>
                          </button>
                          <button type="button" class="btn btn-icon btn-success p-1 m-0 open-modal"
                              title="Edit" 
                              data-action="edit"
                              data-type="intern"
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
            rowId: 'intern_id',
            columnDefs: [{
                orderable: false,
                targets: 0
              } // assuming your checkbox is in the first column
            ],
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
            `<option ${statuses[id] === "In Progress" ? "selected" : ""} value="${id}">${statuses[id]}</option>`).join('');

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
          // define the filter (apply only to interns_table)
          window.statusFilter = function(settings, data, dataIndex) {
            if (settings.nTable.id !== 'interns_table') return true; // ignore other DataTables
            const selectedStatus = $('#filter_status').val();
            if (!selectedStatus) return true; // no filter

            // preferred: get the row's original data object
            const rowData = internsTable.row(dataIndex).data();
            let rowStatus = rowData && rowData.intern_status_id !== undefined ?
              String(rowData.intern_status_id) :
              null;

            // fallback: if rowData missing, read the select value from the DOM
            if (rowStatus === null) {
              const trNode = internsTable.row(dataIndex).node();
              rowStatus = trNode ? $(trNode).find('select.intern-status').val() : null;
            }

            return !selectedStatus || rowStatus == selectedStatus;
          };

          $.fn.dataTable.ext.search.push(window.statusFilter);

          // ✅ Redraw on change
          $(document).on('change', '#filter_status', function() {
            internsTable.draw();
          });

          // keep underlying row data in sync when user changes the select inside the table
          $(document).on('change', 'select.intern-status', function() {
            const newVal = $(this).val();
            const tr = $(this).closest('tr');
            const row = internsTable.row(tr);
            const rd = row.data();
            if (rd) {
              rd.intern_status_id = newVal; // update underlying data
              row.data(rd); // write back to DataTables cache
            }
            // optional: send AJAX update to server here, if you persist status changes
            internsTable.draw(false); // redraw but keep paging
          });

          internsTable.draw();

        }
      });
    }

    $(document).on('click', '.open-modal', function() {
      const action = $(this).data('action');
      const type = $(this).data('type');
      if (type === 'intern') {
        if (action === 'eval') {
          $('#universal_modal').html(
            '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">'
          );
        } else { // add or edit
          $('#universal_modal').html(
            '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl modal-fullscreen-lg-down"></div>'
          );
        }
      } else if (type === 'task') {
        $('#universal_modal').html(
          '<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-fullscreen-lg-down"></div>'
        );
      }
      $('#universal_modal .modal-dialog').html('<div class = "modal-content"></div>');
      const id = $(this).val() || '';
      let path = '';
      if (action === 'add' || action === 'edit') {
        path = 'add-edit';
      } else if (action === 'eval') {
        path = 'eval';
      }
      $('#universal_modal .modal-content').html('<div class="p-5 text-center">Loading...</div>');

      $.ajax({
        url: type + 's/' + path + '.php',
        method: 'POST',
        data: {
          id: id
        },
        success: function(response) {
          $('#universal_modal .modal-content').html(response);
          if (action === 'add' || action === 'edit') {
            $.ajax({
              url: type + 's/' + 'form_selects.php',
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
                  if (type === 'task') {
                    $('.intern-select').val(internChecked).trigger('change');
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
                url: type + 's/get.php',
                method: 'POST',
                data: {
                  id: id
                },
                success: function(data) {
                  $('#universal_modal input[name="name"]').val(data.intern.intern_name);
                  $('#universal_modal select[name="status_id"]').val(data.intern.intern_status_id);
                  $('#universal_modal input[name="start_date"]').val(data.intern.intern_start_date);
                  $('#universal_modal input[name="end_date"]').val(data.intern.intern_end_date);
                  $('#universal_modal input[name="email"]').val(data.intern.intern_email);
                  $('#universal_modal input[name="phone"]').val(data.intern.intern_phone);
                  $('#universal_modal select[name="department_id"]').val(data.intern.department_id);
                  $('#universal_modal select[name="supervisor_id"]').val(data.intern.user_id);
                  $('#universal_modal textarea[name="target"]').val(data.intern.intern_target);

                  //empty schedule
                  const $modal = $('#universal_modal');
                  $modal.find('input[name="schedule_day[]"]').prop('checked', false).trigger('change');
                  $modal.find('input[type="time"]').prop('disabled', true);

                  //fill schedule
                  const schedule = Array.isArray(data.schedule) ? data.schedule : [];
                  schedule.forEach(({
                    day,
                    start,
                    end
                  }) => {
                    const d = (day || '').trim(); // e.g. "Fri"
                    const startHM = (start || '').slice(0, 5); // "09:00" from "09:00:00"
                    const endHM = (end || '').slice(0, 5);

                    const $cb = $modal.find(`#day_${d}`);
                    if (!$cb.length) return; // day id not found (e.g., mismatch like 'Friday' vs 'Fri')

                    // check the box and enable the time inputs in that row
                    $cb.prop('checked', true);
                    const $row = $cb.closest('tr');
                    $row.find('input[type="time"]').prop('disabled', false);

                    // set times
                    $modal.find(`input[name="schedule_start_time[${d}]"]`).val(startHM);
                    $modal.find(`input[name="schedule_end_time[${d}]"]`).val(endHM);
                  });
                },
                error: function(xhr, status, error) {
                  Swal.fire('Error', 'Failed to load data.', 'error');
                  console.error(error);
                }
              });
            }
          } else if (action === 'eval') {
            $.ajax({
              url: type + 's/get_eval.php',
              method: 'POST',
              data: {
                id: id
              },
              success: function(data) {
                $('#universal_modal input[name="strength"]').val(data.intern.intern_strength);
                $('#universal_modal input[name="advice"]').val(data.intern.intern_advice);
                $('#universal_modal input[name="completion"]').val(data.intern.intern_target_completion);
                $('#universal_modal input[id="completionNumber"]').val(data.intern.intern_target_completion);
                $('#universal_modal input[name="notes"]').val(data.intern.intern_notes);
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
      const type = $button.data('type');
      if (action === 'edit' || action === 'add') {
        path = 'add-edit';
      } else if (action === 'eval') {
        path = 'eval';
      }
      let formData = new FormData(this);
      $.ajax({
        url: type + 's/' + path + '_action.php',
        type: "POST",
        data: formData,
        processData: false, // important for FormData
        contentType: false,
        dataType: "json",
        success: function(response) {
          if (response.success) {

            Swal.fire('Success', response.message, 'success');

            //reload datatable
            if (type === 'intern') {
              if (action === 'add') {
                let newRow = {
                  intern_id: response.data.intern_id,
                  intern_name: response.data.intern_name,
                  intern_email: response.data.intern_email,
                  intern_phone: response.data.intern_phone,
                  intern_start_date: response.data.intern_start_date,
                  intern_end_date: response.data.intern_end_date,
                  department_name: departments[response.data.department_id], // use your preloaded map
                  intern_target: response.data.intern_target,
                  user_name: supervisors[response.data.user_id],
                  intern_status_id: response.data.intern_status_id
                };
                internsTable.row.add(newRow).draw(false);
              } else if (action === 'edit') {
                let newRow = {
                  intern_id: response.data.intern_id,
                  intern_name: response.data.intern_name,
                  intern_email: response.data.intern_email,
                  intern_phone: response.data.intern_phone,
                  intern_start_date: response.data.intern_start_date,
                  intern_end_date: response.data.intern_end_date,
                  department_name: departments[response.data.department_id],
                  intern_target: response.data.intern_target,
                  user_name: supervisors[response.data.user_id],
                  intern_status_id: response.data.intern_status_id
                };
                internsTable.row('#' + response.data.intern_id).data(newRow).draw(false);
              }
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

    $(document).on('change', '.intern-status', function() {
      const $select = $(this);
      const intern_id = $select.data('id');

      const table = internsTable;
      const row = table.row($select.closest('tr'));
      const rowData = row.data();
      const old_status = rowData.intern_status_id;
      const new_status = $select.val();

      $.ajax({
        url: 'update_intern_status.php',
        type: 'POST',
        data: {
          intern_id: intern_id,
          status_id: new_status,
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
                  url: "interns/update_intern_status_transition.php",
                  method: "POST",
                  dataType: 'json',
                  data: {
                    intern_id: intern_id,
                    task_ids: response.data.extra_status_ids,
                    assigned_status_id: selectedStatusId,
                    status_id: new_status
                  },
                  success: function(data) {
                    if (!data.success) {
                      Swal.fire('Error', data.message, 'error');
                      rowData.intern_status_id = old_status;
                      row.data(rowData).invalidate().draw(false);
                      console.log('failed');
                    } else {
                      Swal.fire('Success', data.message, 'success');
                    }
                  },
                  error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to update intern', 'error');
                    console.error(error);
                    rowData.intern_status_id = old_status;
                    row.data(rowData).invalidate().draw(false);
                    console.log('before last error');
                  }
                });
              } else if (!result.isConfirmed) {
                $select.val(current_status_id);
                rowData.intern_status_id = old_status;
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

    $(document).on('click', '.delete', function() {
      let id = $(this).val();
      Swal.fire({
        title: 'Are you sure?',
        text: "This Intern will be deleted forever.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: "interns/delete.php",
            method: "POST",
            dataType: 'json',
            data: {
              id: id
            },
            success: function(response) {
              if (response.success) {
                Swal.fire('Deleted!', response.message, 'success');
                internsTable.row('#' + id).remove().draw(false);
              } else {
                Swal.fire('Error', response.message, 'error');
              }
            },
            error: function(xhr, status, error) {
              Swal.fire('Error', 'Failed to delete intern', 'error');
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

            interns.forEach(item => {
              intern_select.append(
                $('<option>', {
                  value: item.intern_id,
                  text: item.intern_name
                })
              );
            });

            const selected_ids = $('.check-intern:checked').map(function() {
              return String(this.value);
            }).get();

            $('.intern-select').val(selected_ids).trigger('change');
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


    // $('#add_new_task').on('click', function() {
    //   let name = $('#add_task_name').val().trim();
    //   let description = $('#add_task_description').val().trim();
    //   let priority = $('#add_task_priority').val();
    //   let interns_ids = $('#add_task_interns').val();
    //   let notes = $('#add_task_notes').val().trim();
    //   let status_id = $('#add_task_status').val().trim();
    //   let department_id = $('#add_task_department').val().trim();
    //   if (name === "") {
    //     Swal.fire({
    //       icon: 'warning',
    //       title: 'Missing Data',
    //       text: 'Please fill in name.'
    //     });
    //   } else {
    //     $.ajax({
    //       url: 'create_task_action.php',
    //       type: 'POST',
    //       data: {
    //         name: name,
    //         description: description,
    //         priority_id: priority,
    //         intern_ids: interns_ids,
    //         notes: notes,
    //         status_id: status_id,
    //         department_id: department_id,
    //         action: 'insert'
    //       },
    //       success: function(response) {
    //         console.log(response);
    //         if (response === 'inserted') {
    //           const modal = bootstrap.Modal.getInstance(document.getElementById('create_task'));
    //           modal.hide();
    //           $('#add_task_name').val('');
    //           $('#add_task_description').val('');
    //           $('#add_task_notes').val('');
    //           Swal.fire({
    //             icon: 'success',
    //             title: 'Inserted Task'
    //           });
    //         } else if (response === 'inserted-assigned') {
    //           const modal = bootstrap.Modal.getInstance(document.getElementById('create_task'));
    //           modal.hide();
    //           $('#add_task_name').val('');
    //           $('#add_task_description').val('');
    //           $('#add_task_notes').val('');
    //           Swal.fire({
    //             icon: 'success',
    //             title: 'Inserted And Assigned'
    //           });
    //         } else {
    //           Swal.fire({
    //             icon: 'error',
    //             title: 'Error',
    //             text: 'An unexpected error occurred.'
    //           });
    //         }
    //       }
    //     });
    //   }
    // });

    // $(document).on('click', '.eval', function() {
    //   let id = $(this).val();

    //   $.ajax({
    //     url: 'intern_eval.php',
    //     type: 'POST',
    //     data: {
    //       id: id
    //     },
    //     success: function(response) {
    //       if (response === 'failed') {

    //       } else if (response === 'success') {

    //       }
    //     },
    //     error: function() {
    //       Swal.fire('Error', 'Could not load the form.', 'error');
    //     }
    //   });
    // });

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

    // $(document).on('click', '.open-modal', function() {
    //   const action = $(this).data('action');
    //   const id = $(this).val() || '';
    //   $('#universal_modal .modal-content').html('<div class="p-5 text-center">Loading...</div>');

    //   $.ajax({
    //     url: 'intern_' + action + '.php',
    //     method: 'POST',
    //     data: {
    //       id: id
    //     },
    //     success: function(response) {

    //       $('#universal_modal .modal-content').html(response);
    //       const modal = new bootstrap.Modal(document.getElementById('universal_modal'));
    //       $.ajax({
    //         url: 'get_intern.php',
    //         method: 'POST',
    //         data: {
    //           id: id
    //         },
    //         dataType: 'json',
    //         success: function(response) {
    //           if (response.success && response.data) {
    //             const internData = response.data;

    //             $('input[name="id"]').val(internData.intern_id || '');
    //             $('input[name="evaluation"]').val(internData.intern_evaluation || '');
    //             $('input[name="guidance"]').val(internData.intern_guidance || '');
    //             $('input[name="completion"]').val(internData.intern_target_completion || 0);
    //             $('#completionNumber').val(internData.intern_target_completion || 0);
    //             $('input[name="notes"]').val(internData.intern_notes || '');

    //             // Update the range slider background
    //             // const range = document.getElementById('completionRange');
    //             // if (range) {
    //             //   const value = internData.intern_target_completion || 0;
    //             //   range.style.background = `linear-gradient(to right, #223469 0%, #223469 ${value}%, #e9ecef ${value}%, #e9ecef 100%)`;
    //             // }
    //           } else {
    //             console.error('Failed to load intern data:', response.error);
    //           }
    //         },
    //         error: function(xhr, status, error) {
    //           Swal.fire('Error', 'Failed to load intern data.', 'error');
    //           console.error(error);
    //         }
    //       });
    //       modal.show();
    //     },
    //     error: function(xhr, status, error) {
    //       Swal.fire('Error', 'Failed to open modal.', 'error');
    //       console.error(error);
    //     }
    //   });
    // });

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
    // $(document).on('click', '.confirm-action', function(e) {
    //   e.preventDefault();
    //   const action = $(this).data('action');
    //   const formData = $('#modal_form').serialize();

    //   $.ajax({
    //     url: 'intern_' + action + '_action.php',
    //     type: 'POST',
    //     data: formData,
    //     success: function(response) {
    //       if (response === 'invalid') {
    //         Swal.fire('Invalid', 'Invalid entries', 'warning');
    //       } else if (response === 'updated') {
    //         Swal.fire('Success', 'Evaluation updated successfully', 'success');
    //         $('#universal_modal').modal('hide');
    //         location.reload();
    //       } else {
    //         Swal.fire('Error', 'An unexpected error occurred.', 'error');
    //       }
    //     },
    //     error: function() {
    //       Swal.fire('Error', 'Could not process the evaluation.', 'error');
    //     }
    //   });
    // });

    // $('.modal').on('hidden.bs.modal', function() {
    //   $('.modal-backdrop').remove();
    // });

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
</script>


<?php include 'common/footer.php'; ?>