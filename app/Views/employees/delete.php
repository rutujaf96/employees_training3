<h2>Delete Employee</h2>

<p>Are you sure you want to delete <strong><?= esc($employee['name']) ?></strong> (ID: <?= $employee['id'] ?>)?</p>

<form method="post" action="<?= base_url('employees/delete/'.$employee['id']) ?>">
  <?= csrf_field() ?>
  <button type="submit" class="btn btn-danger">Yes, Delete</button>
  <a href="<?= base_url('employees') ?>" class="btn btn-secondary">Cancel</a>
</form>
