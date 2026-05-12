
<style>

/* DARK */
body {
  background-color: #0d1117 !important;
  color: #e6edf3 !important;
}

/* HILANGKAN PUTIH BOOTSTRAP */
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

.card {
  background-color: #161b22 !important;
  border: 1px solid #30363d !important;
  color: #e6edf3 !important;
}

/* ═════ SECTION ═════ */
.about-section {
  background: radial-gradient(circle at top, #161b22, #0d1117);
  min-height: 100vh;
  padding: 40px 20px;
  font-family: 'Segoe UI', sans-serif;
}

/* TITLE */
.about-title {
  font-size: 2.2rem;
  font-weight: 700;
}
.about-title span {
  color: #58a6ff;
}
.about-subtitle {
  color: #8b949e;
}

/* CARD */
.about-card,
.about-content {
  background: #161b22;
  border: 1px solid #30363d;
  border-radius: 16px;
  padding: 30px;
  transition: 0.3s;
}

.about-card:hover,
.about-content:hover {
  transform: translateY(-5px);
  border-color: #58a6ff;
}

/* IMAGE */
.about-img {
  width: 140px;
  height: 140px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #58a6ff;
}

/* PROFESSION */
.profession {
  color: #58a6ff !important;
}

/* SOCIAL */
.social-btn {
  width: 42px;
  height: 42px;
  background: #0d1117;
  border: 1px solid #30363d;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #e6edf3;
  transition: 0.3s;
}

.social-btn:hover {
  background: #58a6ff;
  color: #000;
}

/* TEXT */
.about-content h4 {
  margin-bottom: 15px;
}

.about-content p {
  color: #8b949e;
  line-height: 1.7;
}

/* CONTACT */
.about-contact {
  display: flex;
  align-items: center;
  gap: 10px;
  background: rgba(88,166,255,0.1);
  border: 1px solid rgba(88,166,255,0.3);
  padding: 12px 15px;
  border-radius: 10px;
  color: #58a6ff;
}

/* SKILLS */
.about-skills span {
  display: inline-block;
  background: #21262d;
  padding: 6px 14px;
  border-radius: 20px;
  margin: 4px;
  font-size: 0.8rem;
}

/* RESPONSIVE */
@media(max-width:768px){
  .about-card,
  .about-content {
    margin-bottom: 20px;
  }
}

</style>

<section class="about-section">

  <!-- TITLE -->
  <div class="text-center mb-5">
    <h2 class="about-title">About <span>Me</span></h2>
    <p class="about-subtitle">Get to know more about who I am and what I do</p>
  </div>

  <div class="row g-4 align-items-center">

    <!-- PROFILE -->
    <div class="col-md-5">
      <div class="about-card text-center">

        <img src="images/saya.jpeg" class="about-img mb-3">

        <h4 class="fw-bold mb-2">Mufarid Adnan</h4>
        <p class="profession mb-3">Web Developer</p>

        <div class="d-flex justify-content-center gap-2">
          <a href="https://github.com/mhmmfarid" target="_blank" class="social-btn">
            <i class="bi bi-github"></i>
          </a>
          <a href="https://www.linkedin.com/in/mufarid-adnan" target="_blank" class="social-btn">
            <i class="bi bi-linkedin"></i>
          </a>
          <a href="https://www.instagram.com/mufaridadnan" target="_blank" class="social-btn">
            <i class="bi bi-instagram"></i>
          </a>
        </div>

      </div>
    </div>

    <!-- CONTENT -->
    <div class="col-md-7">
      <div class="about-content">

        <h4 class="fw-bold">Who Am I?</h4>

        <p>
          Saya <strong>Mufarid Adnan</strong>, Web Developer yang fokus pada pengembangan 
          aplikasi berbasis web menggunakan PHP dan Laravel.
        </p>

        <p>
          Berpengalaman membuat sistem carwash, aplikasi arsip nasabah, 
          dan sistem scoreboard pertandingan berbasis web.
        </p>

        <!-- EMAIL -->
        <div class="about-contact mt-3">
          <i class="bi bi-envelope-fill"></i>
          <span>faridadnan3080@gmail.com</span>
        </div>

        <!-- SKILLS -->
        <div class="about-skills mt-4">
          <span>PHP</span>
          <span>Laravel</span>
          <span>JavaScript</span>
          <span>MySQL</span>
          <span>Bootstrap</span>
        </div>

      </div>
    </div>

  </div>

</section>