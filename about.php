<section class="about-section py-5">
  <!-- Judul dengan layout referensi -->
  <div class="text-center mb-5">
    <h2 class="fw-bold text-primary">About <span class="text-dark">Me</span></h2>
    <p class="text-muted">Get to know more about who I am and what I do</p>
  </div>

  <div class="row g-4 align-items-center">
    <!-- KOLOM KIRI: Profile Card (Inspirasi Gambar) -->
    <div class="col-md-5">
      <div class="card profile-main-card border-0 shadow-sm text-center p-4 rounded-4">
        <div class="profile-img-container mx-auto mb-3">
          <!-- Ganti 'image_03c862.jpg' dengan file foto profil Anda -->
          <img src="images/saya.jpeg" alt="Mufarid Adnan" class="rounded-circle img-thumbnail shadow-sm">
        </div>
        <h4 class="fw-bold mb-1">Mufarid Adnan</h4>
        <p class="text-primary fw-medium mb-3">Web Developer</p>
        
        <div class="d-flex justify-content-center gap-2">
          <a href="#" class="social-circle-btn"><i class="bi bi-github"></i></a>
          <a href="#" class="social-circle-btn"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="social-circle-btn"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
    </div>

    <!-- KOLOM KANAN: Deskripsi (Inspirasi Gambar) -->
    <div class="col-md-7">
      <h4 class="fw-bold mb-3">Who Am I?</h4>
      <p class="text-muted">
        Saya <strong>Mufarid Adnan</strong>, mahasiswa semester 1 prodi Sistem Informasi dari SMKN 1 Cibinong. 
        Saya passionate tentang menciptakan pengalaman digital yang beautiful dan functional.
      </p>
      <p class="text-muted">
        Memiliki kemampuan dalam pemrograman dengan framework seperti <strong>Bootstrap, Laravel, dan React</strong>. 
        Pengalaman praktek kerja memberikan saya wawasan mendalam tentang IT dan profesionalisme industri.
      </p>

      <div class="contact-brief mt-4">
        <div class="d-flex align-items-center text-primary mb-3">
          <i class="bi bi-envelope-fill me-3 fs-5"></i>
          <span class="fw-medium text-dark">faridadnan3080@gmail.com</span>
        </div>
      </div>

      <!-- Skill Badges -->
      <div class="mt-4">
        <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill me-1 mb-2">PHP</span>
        <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill me-1 mb-2">MySQL</span>
        <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill me-1 mb-2">Laravel</span>
        <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill me-1 mb-2">React</span>
        <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill me-1 mb-2">UI/UX</span>
      </div>
    </div>
  </div>
</section>

<style>
.profile-main-card {
  background: #ffffff;
  border-bottom: 4px solid #2c3e50; /* Warna aksen Flatly */
}

.profile-img-container img {
  width: 150px;
  height: 150px;
  object-fit: cover;
  border: 4px solid #f8f9fa;
}

.social-circle-btn {
  width: 38px;
  height: 38px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f8f9fa;
  color: #2c3e50;
  border-radius: 50%;
  text-decoration: none;
  transition: 0.3s;
  border: 1px solid #dee2e6;
}

.social-circle-btn:hover {
  background: #2c3e50;
  color: #fff;
  transform: translateY(-3px);
}

.rounded-4 {
  border-radius: 1.25rem !important;
}

.badge {
  font-weight: 500;
  letter-spacing: 0.3px;
}
</style>