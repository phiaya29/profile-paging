<!DOCTYPE html>
<html>
<head>
  <title>User List</title>
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>User Listing</h2>

<form method="get" action="/users" class="mb-3 d-flex gap-2">
  <input type="text" name="search" class="form-control w-25"
    placeholder="Search name or email"
    value="<?= esc($keyword ?? '') ?>">
  <button class="btn btn-primary">Search</button>
</form>

<?php if (session()->has('success')): ?>
  <div class="alert alert-success"><?= session('success') ?></div>
<?php endif; ?>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>#</th><th>Avatar</th><th>Name</th><th>Email</th><th>Upload Photo</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $user): ?>
    <tr>
      <td><?= $user['id'] ?></td>
      <td>
        <?php if ($user['avatar']): ?>
          <img src="/uploads/avatars/<?= $user['avatar'] ?>"
               width="50" height="50"
               style="object-fit:cover;border-radius:50%">
        <?php else: ?>
          <span class="text-muted">No photo</span>
        <?php endif; ?>
      </td>
      <td><?= esc($user['name']) ?></td>
      <td><?= esc($user['email']) ?></td>
      <td>
        <form action="/users/upload/<?= $user['id'] ?>"
              method="post" enctype="multipart/form-data"
              class="d-flex gap-1">
          <?= csrf_field() ?>
          <input type="file" name="avatar" class="form-control form-control-sm">
          <button class="btn btn-sm btn-success">Upload</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?= $pager->links() ?>

</body>
</html>