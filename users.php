
<?php include __DIR__.'/layout_start.php';
require_once 'config.php';
//require_role('admin');

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $name = trim($_POST['name'] ?? '');
  $role = $_POST['role'] ?? 'cashier';

  if ($username && $password) {
    try {
      $stmt = $pdo->prepare('INSERT INTO users (username,password,role,name) VALUES (?,?,?,?)');
      $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role, $name]);
      $msg = 'User created successfully.';
    } catch (Exception $e) {
      $msg = 'Error: ' . $e->getMessage();
    }
  } else {
    $msg = 'Username & Password are required.';
  }
}

$users = $pdo->query('SELECT id,username,role,name,created_at FROM users ORDER BY id DESC')->fetchAll();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Users — Nasiye POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
      <?php ; ?>
      Admin — Users
    </a>
    <!-- <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Back</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div> -->
  </div>
</nav>

<div class="container my-4">
  <?php if($msg): ?><div class="alert alert-info py-2"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-4">
      <div class="card p-3">
        <h6>Add New User</h6>
        <form method="post">
          <div class="mb-2"><label class="form-label">Full Name</label><input class="form-control" name="name" placeholder="Cashier Name"></div>
          <div class="mb-2"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
          <div class="mb-2"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
          <div class="mb-2">
            <label class="form-label">Role</label>
            <select class="form-select" name="role">
              <option value="cashier">Cashier</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <button class="btn btn-success w-100">Save</button>
        </form>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card p-3">
        <h6>All Users</h6>
        <div class="table-responsive">
          <table class="table table-sm table-striped">
            <thead><tr><th>ID</th><th>Name</th><th>Username</th><th>Role</th><th>Created</th></tr></thead>
            <tbody>
              <?php foreach($users as $u): ?>
                <tr>
                  <td><?= (int)$u['id'] ?></td>
                  <td><?= htmlspecialchars($u['name']) ?></td>
                  <td><?= htmlspecialchars($u['username']) ?></td>
                  <td><span class="badge bg-<?= $u['role']==='admin'?'primary':'secondary' ?>"><?= $u['role'] ?></span></td>
                  <td><?= htmlspecialchars($u['created_at']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
<?php include __DIR__.'/layout_end.php'; ?>