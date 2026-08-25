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
          <h3 class="mb-0">Reports</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Reports</li>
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
              <div class="row w-100 g-2 text-center">
                <!-- Intern Task Report -->
                <div class="col-6 col-md-3 d-flex">
                  <input type="radio" class="btn-check" name="report" id="intern_report" autocomplete="off">
                  <label class="btn btn-warning w-100 align-self-stretch" for="intern_report">Intern Report</label>
                </div>

                <!-- Evaluation Report -->
                <div class="col-6 col-md-3 d-flex">
                  <input type="radio" class="btn-check" name="report" id="evaluation_report" autocomplete="off">
                  <label class="btn btn-warning w-100 align-self-stretch" for="evaluation_report">Evaluation Report</label>
                </div>

                <!-- Department Summary Report -->
                <div class="col-6 col-md-3 d-flex">
                  <input type="radio" class="btn-check" name="report" id="department_report" autocomplete="off">
                  <label class="btn btn-warning w-100 align-self-stretch" for="department_report">Department Summary Report</label>
                </div>

                <!-- Supervisor Performance Report -->
                <div class="col-6 col-md-3 d-flex">
                  <input type="radio" class="btn-check" name="report" id="supervisor_report" autocomplete="off">
                  <label class="btn btn-warning w-100 align-self-stretch" for="supervisor_report">Supervisor Performance Report</label>
                </div>
              </div>
            </div>

            <div class="card-body" id="bodyContainer">
              <div class="mb-4" id="filtersContent">
              </div>
              <div id="reportContent"></div>
              <div class="text-end m-4" id="printSection">
              </div>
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

    $('input[name="report"]').on('change', function() {
      let selectedReport = $(this).attr('id');

      let reportMap = {
        intern_report: 'intern',
        evaluation_report: 'evaluation',
        department_report: 'department',
        supervisor_report: 'supervisor'
      };

      let reportType = reportMap[selectedReport];

      $.ajax({
        url: 'reports/get_report_page.php',
        type: 'POST',
        data: {
          report: reportType
        },
        beforeSend: function() {
          // Optional: show a loading indicator
          $('#reportContent').empty();
          $('#printSection').empty();
          $('#filtersContent').html('Loading...');
        },
        success: function(response) {
          // Fill the report content container
          $('#filtersContent').html(response);
          if (reportType === 'intern') {
            get_interns();
          }
          if (reportType != 'department') {
            $.ajax({
              url: 'reports/' + reportType + '_report_selects.php',
              type: 'POST',
              dataType: 'json',
              success: function(response) {
                if (response.success && response.data) {
                  $('select[data-source]').each(function() {
                    const $select = $(this);
                    const source = $select.data('source');

                    if (response.data[source]) {
                      $select.empty();
                      $select.append(
                        $('<option>', {
                          value: 'all',
                          text: 'All'
                        })
                      );
                      response.data[source].forEach(item => {
                        const $option = $('<option>', {
                          value: item.id,
                          text: item._name
                        });
                        if (source === "intern_statuses" && item._name === "Completed") {
                          $option.prop('selected', true);
                        }

                        $select.append($option);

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
          }
        },
        error: function(xhr, status, error) {
          $('#filtersContent').html('Error loading report.');
          console.error(error);
        }
      });

    });

    $(document).on('submit', '#universal_form', function(e) {
      e.preventDefault();
      const $button = $(this).find('button[type=submit]:focus');
      const action = $button.data('action');
      const type = $button.data('type');
      let path;

      let formData = new FormData(this);

      path = action + '_' + type + '_report.php';

      $.ajax({
        url: 'reports/' + type + '_table_report.php',
        type: 'POST',
        success: function(response) {
          $('#reportContent').html(response);

          $.ajax({
            url: 'reports/' + path,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
              if (response.success) {
                if (type === 'intern') {
                  let intern = response.intern;
                  let tasks = response.tasks;

                  $('#reportInfo #internName').html("Intern Name: " + intern.name);
                  $('#reportInfo #tasksFilter').html("Tasks Filter: " + response.status);
                  $('#reportInfo #Date').html("Date Range: " + intern.from_date + " / " + intern.to_date);
                  $.each(tasks, function(index, value) {
                    $('#reportTable tbody').append(
                      '<tr>' +
                      '<td>' + value.task_id + '</td>' +
                      '<td>' + value.task_name + '</td>' +
                      '<td>' + value.task_description + '</td>' +
                      '<td>' + value.status + '</td>' +
                      '<td>' + value.start_date + '</td>' +
                      '<td>' + value.estimated_end_date + '</td>' +
                      '<td>' + value.end_date + '</td>' +
                      '</tr>'
                    );
                  });

                  if (response.evaluation !== undefined) {
                    let e = response.evaluation;
                    let html = `
                    <div id="reportFooter" class="card-footer">
                      <h5 class="fw-bold mb-3" style="color:#223469 !important;">Evaluation Summary</h5>
                      <dl class="row mb-0">
                          <dt class="col-sm-3">Strength</dt>
                          <dd class="col-sm-9 text-secondary">${e.strength || 'N/A'}</dd>

                          <dt class="col-sm-3">Advice</dt>
                          <dd class="col-sm-9 text-secondary">${e.advice || 'N/A'}</dd>

                          <dt class="col-sm-3">Target Completion</dt>
                          <dd class="col-sm-9 text-secondary">${e.target_completion || 'N/A'}</dd>

                          <dt class="col-sm-3">Notes</dt>
                         <dd class="col-sm-9 text-secondary">${e.notes || 'N/A'}</dd>
                      </dl>
                    </div>
                    `;
                    $('#reportTable').after(html);
                  }
                  let html = `
                    <button id="printBtn" class="btn btn-success">
                      <i class="bi bi-printer me-2"></i> Print Report
                    </button>
                  `;
                  $('#printSection').html(html);

                } else if (type === 'evaluation') {
                  let interns = response.interns;
                  let averages = response.averages;
                  let department = response.department;
                  let dates = response.dates;

                  $('#reportInfo #departmentFilter').html("Departments Filter: " + department.department_name);
                  $('#reportInfo #Date').html("Date Range: " + dates.from_date + " / " + dates.to_date);
                  $.each(interns, function(index, value) {
                    $('#reportTable tbody').append(
                      '<tr>' +
                      '<td>' + value.intern_id + '</td>' +
                      '<td>' + value.intern_name + '</td>' +
                      '<td>' + value.department_name + '</td>' +
                      '<td>' + value.user_name + '</td>' +
                      '<td>' + value.target_completion + '</td>' +
                      '</tr>'
                    );
                  });
                  let html = `
                    <div id="reportFooter" class="card-footer">
                      <h5 class="fw-bold mb-3" style="color:#223469 !important;">Averages</h5>
                      <dl class="row mb-0">
                          
                      </dl>
                    </div>
                    `;
                  $('#reportTable').after(html);
                  $.each(averages, function(index, value) {
                    let html = `
                    <dt class="col-sm-3">${value.department_name}</dt>
                    <dd class="col-sm-9 text-secondary">${value.avg_completion || 'N/A'}</dd>
                    `;
                    $('#reportFooter dl').append(html);
                  })

                  let html_ = `
                    <button id="printBtn" class="btn btn-success">
                      <i class="bi bi-printer me-2"></i> Print Report
                    </button>
                  `;
                  $('#printSection').html(html_);
                } else if (type === 'department') {
                  let departments = response.departments;
                  let dates = response.dates;

                  $('#reportInfo #Date').html("Date Range: " + dates.from_date + " / " + dates.to_date);
                  $.each(departments, function(index, value) {
                    $('#reportTable tbody').append(
                      '<tr>' +
                      '<td>' + value.department_id + '</td>' +
                      '<td>' + value.department_name + '</td>' +
                      '<td>' + value.total_completed_interns + '</td>' +
                      '<td>' + value.total_active_interns + '</td>' +
                      '<td>' + value.total_active_tasks + '</td>' +
                      '<td>' + value.total_completed_tasks + '</td>' +
                      '<td>' + value.total_failed_tasks + '</td>' +
                      '<td>' + value.avg_evaluation_score + '</td>' +
                      '</tr>'
                    );
                  });
                  let html_ = `
                    <button id="printBtn" class="btn btn-success">
                      <i class="bi bi-printer me-2"></i> Print Report
                    </button>
                  `;
                  $('#printSection').html(html_);
                } else if (type === 'supervisor') {
                  let supervisors = response.supervisors;
                  let dates = response.dates;
                  let supervisor = response.supervisor;

                  $('#reportInfo #supervisorsFilter').html("Supervisors Filter: " + supervisor.user_name);
                  $('#reportInfo #Date').html("Date Range: " + dates.from_date + " / " + dates.to_date);
                  $.each(supervisors, function(index, value) {
                    $('#reportTable tbody').append(
                      '<tr>' +
                      '<td>' + value.user_id + '</td>' +
                      '<td>' + value.user_name + '</td>' +
                      '<td>' + value.total_completed_interns + '</td>' +
                      '<td>' + value.total_active_interns + '</td>' +
                      '<td>' + value.total_active_tasks + '</td>' +
                      '<td>' + value.total_completed_tasks + '</td>' +
                      '<td>' + value.total_failed_tasks + '</td>' +
                      '<td>' + value.avg_evaluation_score + '</td>' +
                      '</tr>'
                    );
                  });
                  let html_ = `
                    <button id="printBtn" class="btn btn-success">
                      <i class="bi bi-printer me-2"></i> Print Report
                    </button>
                  `;
                  $('#printSection').html(html_);
                }

              }
            },
            error: function(xhr, status, error) {
              Swal.fire('Error', 'Failed to load.', 'error');
              console.error(error);
            }

          });

        },
        error: function(xhr, status, error) {
          Swal.fire('Error', 'Failed to load report table.', 'error');
          console.error(error);
        }

      });


    });

    $(document).on('change', '#internStatusSelect', function() {
      get_interns($(this).find("option:selected").text());
    });

    function get_interns(filter = 'completed') {
      $.ajax({
        url: 'reports/get_interns.php',
        method: 'POST',
        data: {
          action: 'show',
          filter: filter
        },
        success: function(response) {
          let $select = $('#internSelect');
          $($select).html(response);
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

    $(document).on('change', 'input[name="from_date"]', function() {
      let fromVal = $(this).val();
      let $to = $('input[name="to_date"]');

      // if current "to" is before new "from", fix it
      if ($to.val() < fromVal) {
        $to.val(fromVal);
      }
    });

    $(document).on('change', 'input[name="to_date"]', function() {
      let toVal = $(this).val();
      let $from = $('input[name="from_date"]');

      // if current "from" is after new "to", fix it
      if ($from.val() > toVal) {
        $from.val(toVal);
      }
    });

    $(document).on('change', 'input[name="from_score"]', function() {
      let fromVal = $(this).val();
      let $to = $('input[name="to_score"]');

      // if current "to" is before new "from", fix it
      if ($to.val() < fromVal) {
        $to.val(fromVal);
      }
    });

    $(document).on('change', 'input[name="to_score"]', function() {
      let toVal = $(this).val();
      let $from = $('input[name="from_score"]');

      // if current "from" is after new "to", fix it
      if ($from.val() > toVal) {
        $from.val(toVal);
      }
    });

    $(document).on('click', '#printBtn', function() {
      window.print();
    });

  });
</script>



<?php include 'common/footer.php'; ?>