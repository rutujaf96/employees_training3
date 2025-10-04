<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Employees</h2>
  <a href="<?= base_url('employees/create') ?>" class="btn btn-success">+ Add Employee</a>
</div>

<form method="get" class="row g-2 mb-3" action="<?= base_url('employees') ?>">
  <div class="col-auto">
    <input type="text" name="search" class="form-control" placeholder="Search name or department" value="<?= esc($search ?? '') ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-primary">Search</button>
    <a href="<?= base_url('employees') ?>" class="btn btn-secondary">Reset</a>
  </div>
</form>

<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Date of Joining</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($employees)): ?>
      <?php foreach($employees as $emp): ?>
        <tr>
          <td><?= $emp['id'] ?></td>
          <td><?= esc($emp['name']) ?></td>
          <td><?= esc($emp['email']) ?></td>
          <td><?= esc($emp['department']) ?></td>
          <td><?= esc($emp['date_of_joining']) ?></td>
          <td>
            <a href="<?= base_url('employees/edit/'.$emp['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="<?= base_url('employees/delete/'.$emp['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="6" class="text-center">No employees found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
