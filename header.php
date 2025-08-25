<?php
// header.php (shared topbar)
?>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
      <img src="assets/img/logo.svg" height="28" alt="logo">
      <span class="fw-bold">Nasiye Shop</span>
    </a>
    <div class="d-flex align-items-center gap-2">
      <span class="text-muted small d-none d-md-inline">Hello, <?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?></span>
      <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
      
    </div>
  </div>
</nav>
