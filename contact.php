
<style>

/* DARK  */
body {
  background-color: #0d1117 !important;
  color: #e6edf3 !important;
}

/* HAPUS PUTIH BOOTSTRAP */
.container,
.container-fluid,
.row,
.col {
  background: transparent !important;
}

.bg-light,
.bg-white {
  background-color: #161b22 !important;
}

.text-dark {
  color: #e6edf3 !important;
}

/* SECTION */
.contact-section {
  background: radial-gradient(circle at top, #161b22, #0d1117);
  min-height: 100vh;
  padding: 40px 20px;
  font-family: 'Segoe UI', sans-serif;
}

/* TITLE */
.contact-title span {
  color: #58a6ff;
}
.contact-subtitle {
  color: #8b949e;
}

/* INFO BOX */
.info-item {
  background: #161b22;
  border: 1px solid #30363d;
  border-left: 4px solid #58a6ff;
  border-radius: 12px;
  transition: 0.3s;
}

.info-item:hover {
  transform: translateX(5px);
  border-color: #58a6ff;
}

/* ICON */
.icon-box {
  background: #0d1117 !important;
  color: #58a6ff !important;
}

/* FORM CARD */
.contact-card {
  background: #161b22;
  border: 1px solid #30363d;
  border-radius: 16px;
  padding: 25px;
}

/* INPUT */
.form-control {
  background: #0d1117;
  border: 1px solid #30363d;
  color: #e6edf3;
}

.form-control::placeholder {
  color: #8b949e;
}

.form-control:focus {
  background: #0d1117;
  color: #e6edf3;
  border-color: #58a6ff;
  box-shadow: none;
}

/* BUTTON */
.btn-primary {
  background: #58a6ff;
  border: none;
  color: #000;
}

.btn-primary:hover {
  opacity: 0.9;
}

/* SOCIAL */
.btn.rounded-circle {
  width: 40px;
  height: 40px;
  background: #161b22;
  border: 1px solid #30363d;
  color: #e6edf3;
}

.btn.rounded-circle:hover {
  background: #58a6ff;
  color: #000;
}

</style>

<section class="contact-section">

  <!-- TITLE -->
  <div class="text-center mb-5">
    <h2 class="fw-bold contact-title">Get In <span>Touch</span></h2>
    <p class="contact-subtitle">
      Ada pertanyaan atau ingin bekerja sama? Silakan hubungi saya!
    </p>
  </div>

  <div class="row g-4">

    <!-- LEFT -->
    <div class="col-md-5">
      <h4 class="fw-semibold mb-3">Let's Connect</h4>
      <p class="contact-subtitle mb-4">
        Saya terbuka untuk diskusi proyek, ide, maupun peluang kerja sama.
      </p>

      <!-- EMAIL -->
      <div class="info-item d-flex align-items-center mb-3 p-3">
        <div class="icon-box me-3 rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
          <i class="bi bi-envelope-fill"></i>
        </div>
        <div>
          <small class="text-muted d-block">Email</small>
          <span class="fw-bold">faridadnan3080@gmail.com</span>
        </div>
      </div>

      <!-- PHONE -->
      <div class="info-item d-flex align-items-center mb-4 p-3">
        <div class="icon-box me-3 rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
          <i class="bi bi-telephone-fill"></i>
        </div>
        <div>
          <small class="text-muted d-block">Phone</small>
          <span class="fw-bold">+62 896 8723 1733</span>
        </div>
      </div>

      <!-- SOCIAL -->
      <h5 class="fw-semibold mb-3">Follow Me</h5>
      <div class="d-flex gap-2">
        <a href="https://github.com/mhmmfarid" target="_blank" class="btn rounded-circle">
          <i class="bi bi-github"></i>
        </a>
        <a href="https://www.linkedin.com/in/mufarid-adnan" target="_blank" class="btn rounded-circle">
          <i class="bi bi-linkedin"></i>
        </a>
        <a href="https://www.instagram.com/mufaridadnan" target="_blank" class="btn rounded-circle">
          <i class="bi bi-instagram"></i>
        </a>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="col-md-7">
      <div class="contact-card">
        <form>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" placeholder="Masukkan nama">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" placeholder="Masukkan email">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" class="form-control" placeholder="Masukkan nomor">
          </div>

          <div class="mb-3">
            <label class="form-label">Pesan</label>
            <textarea class="form-control" rows="4" placeholder="Tulis pesan..."></textarea>
          </div>

          <button class="btn btn-primary px-4 py-2 fw-bold">
            <i class="bi bi-send-fill me-2"></i>Kirim
          </button>

        </form>
      </div>
    </div>

  </div>

</section>