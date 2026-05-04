<!-- LOGIN -->
<?php
if (isset($_SESSION['MEMBER'])) {
    header('Location: index.php?hal=home');
    exit;
}
?>

<div class="login-wrapper d-flex align-items-center justify-content-center">

  <div class="card login-card border-0 shadow-sm">
    
    <div class="card-body p-4">
      
      <h4 class="text-center fw-semibold mb-3">Login</h4>
      <p class="text-center text-muted small mb-4">
        Masuk untuk melanjutkan
      </p>

      <form method="POST" action="controller/member.php">

        <div class="mb-3">
          <label class="form-label small text-muted">Username</label>
          <input type="text" class="form-control"
                 name="username" placeholder="Masukkan username" required>
        </div>

        <div class="mb-4">
          <label class="form-label small text-muted">Password</label>
          <div class="input-group">
            <input type="password" class="form-control"
                   id="pwdInput" name="password"
                   placeholder="Masukkan password" required>
            <button class="btn btn-outline-secondary" type="button" id="togglePwd">
              <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-dark w-100 py-2">
          Login
        </button>

      </form>
    </div>

  </div>

</div>

<!-- SCRIPT -->
<script>
document.getElementById('togglePwd').addEventListener('click', function () {
  const pwd  = document.getElementById('pwdInput');
  const icon = document.getElementById('eyeIcon');
  if (pwd.type === 'password') {
    pwd.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    pwd.type = 'password';
    icon.className = 'bi bi-eye';
  }
});
</script>

<!-- STYLE -->
<style>
.login-wrapper {
  min-height: 100vh;
  background: #ffffff;
}

.login-card {
  width: 100%;
  max-width: 360px;
  border-radius: 14px;
  background: #ffffff;
  transition: 0.2s;
}

.login-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.06);
}

.form-control {
  border-radius: 8px;
  padding: 10px;
  font-size: 14px;
}

.btn-dark {
  border-radius: 8px;
  font-weight: 500;
}

#togglePwd {
  border-radius: 0 8px 8px 0;
}
</style>