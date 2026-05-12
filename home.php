
<style>

body {
  background-color: #0d1117 !important;
  color: #e6edf3;
}

.hm-root {
  background: radial-gradient(circle at top, #161b22, #0d1117);
  min-height: 100vh;
  padding: 25px;
  font-family: 'Segoe UI', sans-serif;
}

.hm-hero {
  display: flex;
  align-items: center;
  gap: 30px;
  padding: 40px;
  background: #161b22;
  border-radius: 14px;
  border: 1px solid #30363d;
  margin-bottom: 30px;
}

.hm-hero img {
  width: 160px;
  height: 160px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #58a6ff;
}

.hm-hero h1 {
  font-size: 2rem;
  margin-bottom: 5px;
}

.hm-hero p {
  color: #8b949e;
  margin-bottom: 15px;
}

/* button */
.hm-btn {
  padding: 8px 16px;
  border-radius: 8px;
  border: 1px solid #30363d;
  text-decoration: none;
  color: #e6edf3;
  margin-right: 10px;
  transition: 0.3s;
}

.hm-btn.primary {
  background: #58a6ff;
  color: #000;
  font-weight: bold;
}

.hm-btn:hover {
  opacity: 0.8;
}

/* title */
.hm-section-title {
  font-weight: 700;
  margin: 25px 0 15px;
  font-size: 1.2rem;
}

/* skil */
.hm-skill {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.hm-skill span {
  background: #21262d;
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 0.8rem;
}

/* project */
.hm-project-grid {
  display: grid;
  grid-template-columns: repeat(3,1fr);
  gap: 15px;
}

.hm-project {
  background: #161b22;
  border: 1px solid #30363d;
  border-radius: 14px;
  padding: 15px;
  transition: 0.3s;
}

.hm-project:hover {
  transform: translateY(-5px);
  border-color: #58a6ff;
}

.hm-project h4 {
  font-size: 1rem;
  margin-bottom: 8px;
}

.hm-project p {
  font-size: 0.8rem;
  color: #8b949e;
}

.hm-project a {
  font-size: 0.8rem;
  color: #58a6ff;
  text-decoration: none;
}

/* RESPONSIVE */
@media(max-width:768px){
  .hm-hero {flex-direction: column; text-align:center;}
  .hm-project-grid {grid-template-columns:1fr;}
}

</style>

<div class="hm-root">

  <!-- HERO -->
  <div class="hm-hero">
    <img src="images/gue.jpg">

    <div>
      <h1>Mufarid Adnan</h1>
      <p>Web Developer • Sistem Informasi</p>

      <p>
        Saya adalah Web Developer yang fokus pada pengembangan aplikasi berbasis web 
        menggunakan PHP & Laravel. Berpengalaman membangun sistem carwash, 
        arsip nasabah, dan aplikasi scoreboard.
      </p>

      <a href="https://portofoliofarid.vercel.app/" class="hm-btn primary" target="_blank">
        my portfolio
      </a>
      <a href="https://github.com/mhmmfarid" class="hm-btn" target="_blank">
        GitHub
      </a>
    </div>
  </div>

  <!-- SKILLS -->
  <div class="hm-section-title">Skills</div>
  <div class="hm-skill">
    <span>PHP</span>
    <span>Laravel</span>
    <span>JavaScript</span>
    <span>MySQL</span>
    <span>Bootstrap</span>
  </div>

  <!-- PROJECT -->
  <div class="hm-section-title">Featured Projects</div>
  <div class="hm-project-grid">

    <div class="hm-project">
      <h4>Telkom Project</h4>
      <p>Aplikasi berbasis web untuk kebutuhan Telkom.</p>
      <a href="https://github.com/mhmmfarid/ptelkm" target="_blank">View Project →</a>
    </div>

    <div class="hm-project">
      <h4>Carwash System</h4>
      <p>Sistem manajemen carwash berbasis web.</p>
      <a href="https://github.com/mhmmfarid/carwash" target="_blank">View Project →</a>
    </div>

    <div class="hm-project">
      <h4>Arsip Nasabah</h4>
      <p>Aplikasi pengarsipan berkas nasabah.</p>
      <a href="https://github.com/mhmmfarid/bri_arsip" target="_blank">View Project →</a>
    </div>

    <div class="hm-project">
      <h4>Astro Cup</h4>
      <p>Papan skor & random team generator.</p>
      <a href="https://github.com/mhmmfarid/cup" target="_blank">View Project →</a>
    </div>

    <div class="hm-project">
      <h4>Landing Page UMKM</h4>
      <p>Website landing page bisnis UMKM.</p>
      <a href="https://github.com/mhmmfarid/lezato" target="_blank">View Project →</a>
    </div>

  </div>

</div>