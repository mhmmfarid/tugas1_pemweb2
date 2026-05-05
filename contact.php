<div class="container py-4">
  <!-- Judul dengan gaya asli tapi layout dari referensi -->
  <div class="text-center mb-5">
    <h2 class="fw-bold text-primary">Get In <span class="text-dark">Touch</span></h2>
    <p class="text-muted">Ada pertanyaan atau ingin bekerja sama? Silakan hubungi saya!</p>
  </div>

  <div class="row g-4">
    <!-- KOLOM KIRI: Info Kontak (Mengambil inspirasi layout kotak dari gambar) -->
    <div class="col-md-5">
      <h4 class="fw-semibold mb-3">Let's Connect</h4>
      <p class="text-muted mb-4">
        Saya selalu terbuka untuk diskusi mengenai proyek baru, ide kreatif, atau peluang kerja sama.
      </p>

      <!-- Info Box - Menjaga warna asli proyek -->
      <div class="info-item d-flex align-items-center mb-3 p-3 shadow-sm rounded-3 border-start border-primary border-4">
        <div class="icon-box me-3 bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
          <i class="bi bi-envelope-fill fs-5"></i>
        </div>
        <div>
          <small class="text-muted d-block">Email</small>
          <span class="fw-bold">faridadnan3080@gmail.com</span>
        </div>
      </div>

      <div class="info-item d-flex align-items-center mb-4 p-3 shadow-sm rounded-3 border-start border-primary border-4">
        <div class="icon-box me-3 bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
          <i class="bi bi-telephone-fill fs-5"></i>
        </div>
        <div>
          <small class="text-muted d-block">Phone</small>
          <span class="fw-bold">+62 896 8723 1733</span>
        </div>
      </div>

      <!-- Follow Me dengan Icon Bulat -->
      <h5 class="fw-semibold mb-3">Follow Me</h5>
      <div class="d-flex gap-2">
        <a href="https://github.com/mhmmfarid" target="_blank" class="btn btn-outline-dark rounded-circle">
          <i class="bi bi-github"></i>
        </a>
        <a href="https://www.linkedin.com/in/mufarid-adnan" target="_blank" class="btn btn-outline-primary rounded-circle">
          <i class="bi bi-linkedin"></i>
        </a>
        <a href="https://www.instagram.com/mufaridadnan" target="_blank" class="btn btn-outline-danger rounded-circle">
          <i class="bi bi-instagram"></i>
        </a>
      </div>
    </div>

    <!-- KOLOM KANAN: Formulir (Inspirasi dari gambar dengan warna Flatly) -->
    <div class="col-md-7">
      <div class="card border-0 shadow-sm rounded-4 p-4">
        <form>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-medium">Nama</label>
              <input type="text" class="form-control" placeholder="Masukkan nama Anda">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-medium">Email</label>
              <input type="email" class="form-control" placeholder="Masukkan email Anda">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-medium">Nomor Handphone</label>
            <input type="text" class="form-control" placeholder="Masukkan nomor HP">
          </div>
          <div class="mb-3">
            <label class="form-label fw-medium">Pesan</label>
            <textarea class="form-control" rows="4" placeholder="Apa yang bisa saya bantu?"></textarea>
          </div>
          <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
            <i class="bi bi-send-fill me-2"></i>Kirim Pesan
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
/* CSS Tambahan untuk mempermanis tanpa merusak tema */
.info-item {
  background-color: #ffffff;
  transition: transform 0.2s;
}

.info-item:hover {
  transform: translateX(5px);
}

.form-control:focus {
  box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.1); /* Sesuai warna Flatly */
}

.rounded-4 {
  border-radius: 1rem !important;
}

/* Membuat tombol sosmed bulat sempurna */
.btn.rounded-circle {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0;
}
</style>