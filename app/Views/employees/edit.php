<?php $employee = $employee ?? null; ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<h2>Edit Employee</h2>

<form method="post" action="<?= base_url('employees/update/'.$employee['id']) ?>">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" value="<?= old('name', $employee['name']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="<?= old('email', $employee['email']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Department</label>
    <input type="text" name="department" value="<?= old('department', $employee['department']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Date of Joining</label>
    <input type="date" name="date_of_joining" value="<?= old('date_of_joining', $employee['date_of_joining']) ?>" class="form-control" required>
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="<?= base_url('employees') ?>" class="btn btn-secondary">Cancel</a>
</form>
