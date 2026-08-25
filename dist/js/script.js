function openTransitionAlert (table, from, to, onConfirm) {
  Swal.fire({
    title: 'Are you sure?',
    text: `This transition from "${from}" to "${to}" in " ${table} " is about to happen.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, make the changes.',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      // call the callback function when confirmed
      if (typeof onConfirm === 'function') {
        onConfirm();
      }
    }
  })
}
