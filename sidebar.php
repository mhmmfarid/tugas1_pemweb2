<?php
/* ── Data sidebar ─────────────────────────────────────── */
$obj_level   = new Level();
$obj_studies = new Studies();
$rs_level    = $obj_level->index();
$rs_studies  = $obj_studies->index();

$total_level   = 0;
$total_studies = 0;
$ar_level      = [];

foreach ($rs_level   as $lv) { $ar_level[] = $lv; $total_level++; }
foreach ($rs_studies as $st) { $total_studies++; }

$hal_aktif = isset($_GET['hal']) ? $_GET['hal'] : 'home';

$nav_items = [
  ['hal' => 'home',         'icon' => 'bi-house-fill',       'label' => 'Home'],
  ['hal' => 'about',        'icon' => 'bi-person-fill',      'label' => 'About Me'],
  ['hal' => 'contact',      'icon' => 'bi-envelope-fill',    'label' => 'Contact'],
  ['hal' => 'level_list',   'icon' => 'bi-list-ol',          'label' => 'Level'],
  ['hal' => 'studies_list', 'icon' => 'bi-journal-bookmark-fill', 'label' => 'Studies'],
];
?>

<!--SIDEBAR UPGRADE ✨-->
<style>
/* ── Modern Glassmorphism Variables ─────────────────── */
:root {
  --glass-bg: linear-gradient(145deg, rgba(15,17,23,0.95), rgba(25,28,38,0.98));
  --glass-border: linear-gradient(45deg, rgba(91,127,255,0.3), rgba(255,107,107,0.3));
  --glass-glow: rgba(91,127,255,0.4);
  --accent-gradient: linear-gradient(135deg, #5b7fff 0%, #a855f7 50%, #ec4899 100%);
  --accent-glow: 0 0 25px rgba(91,127,255,0.6);
  --success-gradient: linear-gradient(135deg, #43d9a2 0%, #22d3ee 100%);
  --success-glow: 0 0 25px rgba(67,217,162,0.6);
  --radius-xl: 24px;
  --radius-lg: 18px;
  --radius-md: 14px;
  --shadow-neumorph: 12px 12px 24px rgba(0,0,0,0.4), -12px -12px 24px rgba(255,255,255,0.02);
  --transition-smooth: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  --transition-fast: 0.2s ease-out;
}

.sb-root {
  font-family: 'Segoe UI', -apple-system, sans-serif;
  width: 100%;
  position: sticky;
  top: 20px;
  padding: 0 8px;
}

/* ── Glass Panel Base ────────────────────────────────── */
.sb-panel {
  background: var(--glass-bg);
  backdrop-filter: blur(25px) saturate(180%);
  -webkit-backdrop-filter: blur(25px) saturate(180%);
  border: 1px solid transparent;
  background-clip: padding-box;
  border-radius: var(--radius-xl);
  overflow: hidden;
  margin-bottom: 16px;
  position: relative;
  transition: all var(--transition-smooth);
  box-shadow: var(--shadow-neumorph);
}

.sb-panel::before {
  content: '';
  position: absolute;
  inset: 0;
  background: var(--glass-border);
  border-radius: var(--radius-xl);
  padding: 2px;
  mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  mask-composite: exclude;
  opacity: 0;
  transition: opacity var(--transition-smooth);
}

.sb-panel:hover::before { opacity: 1; }
.sb-panel:hover {
  transform: translateY(-4px);
  box-shadow: 20px 20px 40px rgba(0,0,0,0.5), 
              inset -8px -8px 16px rgba(255,255,255,0.05);
}

/* ── Header ✨ */
.sb-head {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 18px 20px 16px;
  position: relative;
  background: linear-gradient(135deg, rgba(255,255,255,0.03), transparent);
  border-bottom: 1px solid rgba(255,255,255,0.06);
}

.sb-head-icon {
  width: 42px; height: 42px;
  border-radius: var(--radius-lg);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem;
  flex-shrink: 0;
  position: relative;
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  transition: all var(--transition-fast);
}

.sb-head-icon::before {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: var(--radius-lg);
  padding: 2px;
  background: linear-gradient(45deg, #5b7fff, #ff6b6b, #43d9a2);
  mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  mask-composite: exclude;
  opacity: 0;
  transition: opacity var(--transition-fast);
}

.sb-panel:hover .sb-head-icon::before { opacity: 1; }
.sb-head-icon i { z-index: 1; position: relative; }

.sb-head-label {
  font-size: 0.85rem;
  font-weight: 700;
  letter-spacing: 1.8px;
  text-transform: uppercase;
  background: var(--accent-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* Icon colors */
.sb-head-icon.blue i { background: linear-gradient(135deg, #5b7fff, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.sb-head-icon.red i  { background: linear-gradient(135deg, #ff6b6b, #f87171); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.sb-head-icon.green i{ background: var(--success-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

/* ── Navigation Items 🚀 */
.sb-nav { 
  padding: 12px; 
  display: flex; 
  flex-direction: column; 
  gap: 6px; 
}

.sb-nav-item {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 18px;
  border-radius: var(--radius-md);
  text-decoration: none;
  color: rgba(226,228,237,0.7);
  font-size: 0.92rem;
  font-weight: 600;
  position: relative;
  overflow: hidden;
  transition: all var(--transition-smooth);
}

.sb-nav-item::before {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0; right: 0;
  background: var(--accent-gradient);
  opacity: 0;
  transition: opacity var(--transition-smooth);
  border-radius: var(--radius-md);
  z-index: -1;
}

.sb-nav-item:hover {
  color: #fff;
  transform: translateX(8px) scale(1.02);
  box-shadow: var(--accent-glow), 0 8px 20px rgba(0,0,0,0.3);
}
.sb-nav-item:hover::before { opacity: 0.12; }

.sb-nav-item.is-active {
  color: #fff;
  background: var(--accent-gradient);
  box-shadow: var(--accent-glow), inset 0 2px 8px rgba(255,255,255,0.2);
  transform: scale(1.02);
}

.sb-nav-item.is-active::after {
  content: '';
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  width: 6px; height: 6px;
  background: rgba(255,255,255,0.9);
  border-radius: 50%;
  animation: pulse-active 2s ease-in-out infinite;
  box-shadow: 0 0 12px rgba(255,255,255,0.8);
}

@keyframes pulse-active {
  0%,100% { transform: translateY(-50%) scale(1); opacity: 1; }
  50% { transform: translateY(-50%) scale(1.6); opacity: 0.7; }
}

.sb-nav-item i {
  font-size: 1.15rem;
  width: 24px;
  text-align: center;
  transition: transform var(--transition-fast);
}
.sb-nav-item:hover i { transform: scale(1.2) rotate(5deg); }

/* ── Stats ✨ */
.sb-stats { 
  padding: 16px 20px; 
  display: flex; 
  flex-direction: column; 
  gap: 16px; 
}

.sb-stat-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.sb-stat-label {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.88rem;
  color: rgba(226,228,237,0.8);
  font-weight: 600;
}

.sb-stat-label i { 
  font-size: 1.1rem; 
  filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
}

.sb-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 32px; height: 28px;
  padding: 0 12px;
  border-radius: 20px;
  font-size: 0.82rem;
  font-weight: 800;
  background: var(--accent-gradient);
  box-shadow: var(--accent-glow), 0 4px 12px rgba(0,0,0,0.3);
  color: #fff;
  letter-spacing: 0.5px;
}

.sb-stat-bar-wrap {
  margin-top: 8px;
  height: 6px;
  background: rgba(255,255,255,0.1);
  border-radius: 10px;
  overflow: hidden;
  position: relative;
}

.sb-stat-bar {
  height: 100%;
  border-radius: 10px;
  position: relative;
  animation: slideIn 1.2s cubic-bezier(0.4,0,0.2,1) both;
  box-shadow: 0 0 12px currentColor;
}

.sb-stat-bar.blue { background: var(--accent-gradient); }
.sb-stat-bar.green { background: var(--success-gradient); }

@keyframes slideIn {
  from { width: 0; transform: translateX(-100%); }
}

/* ── Jenjang List 🌟 */
.sb-jenjang { 
  padding: 12px; 
  display: flex; 
  flex-direction: column; 
  gap: 4px; 
}

.sb-jenjang-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  border-radius: var(--radius-md);
  font-size: 0.86rem;
  color: rgba(226,228,237,0.75);
  font-weight: 500;
  transition: all var(--transition-smooth);
  position: relative;
  overflow: hidden;
}

.sb-jenjang-item::before {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0; width: 4px;
  background: var(--success-gradient);
  opacity: 0;
  transition: opacity var(--transition-fast);
}

.sb-jenjang-item:hover {
  color: #fff;
  background: rgba(255,255,255,0.08);
  transform: translateX(6px);
}
.sb-jenjang-item:hover::before { opacity: 1; }

.sb-dot {
  width: 10px; height: 10px;
  border-radius: 50%;
  background: var(--success-gradient);
  flex-shrink: 0;
  box-shadow: var(--success-glow);
  animation: float 3s ease-in-out infinite;
}

@keyframes float {
  0%,100% { transform: translateY(0px); }
  50% { transform: translateY(-4px); }
}

/* ── Date Card 🎨 */
.sb-date {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 20px;
  font-size: 0.88rem;
  color: rgba(226,228,237,0.8);
  font-weight: 600;
  letter-spacing: 1px;
  background: linear-gradient(135deg, rgba(91,127,255,0.1), rgba(255,107,107,0.1));
  border-radius: var(--radius-xl);
}

.sb-date i { 
  color: transparent;
  background: var(--accent-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-size: 1.2rem;
  filter: drop-shadow(0 4px 8px rgba(91,127,255,0.4));
}

/* Responsive */
@media (max-width: 768px) {
  .sb-root { padding: 0 4px; }
  .sb-panel { margin-bottom: 12px; }
}
</style>

<div class="sb-root">

  <!-- ① NAVIGASI ✨ -->
  <div class="sb-panel">
    <div class="sb-head">
      <span class="sb-head-icon blue"><i class="bi bi-grid-3x3-gap-fill"></i></span>
      <span class="sb-head-label">Navigasi</span>
    </div>
    <nav class="sb-nav" aria-label="Menu utama">
      <?php foreach ($nav_items as $item):
        $aktif = ($hal_aktif === $item['hal']) ? ' is-active' : '';
      ?>
      <a href="index.php?hal=<?= $item['hal'] ?>"
         class="sb-nav-item<?= $aktif ?>">
        <i class="bi <?= $item['icon'] ?>"></i>
        <?= $item['label'] ?>
      </a>
      <?php endforeach; ?>
    </nav>
  </div>

  <!-- ② STATISTIK 📊 -->
  <div class="sb-panel">
    <div class="sb-head">
      <span class="sb-head-icon red"><i class="bi bi-graph-up-arrow"></i></span>
      <span class="sb-head-label">Statistik</span>
    </div>
    <div class="sb-stats">
      <div>
        <div class="sb-stat-row">
          <span class="sb-stat-label">
            <i class="bi bi-layers-fill"></i> Total Level
          </span>
          <span class="sb-badge"><?= $total_level ?></span>
        </div>
        <div class="sb-stat-bar-wrap">
          <div class="sb-stat-bar blue" style="width:<?= min($total_level * 20, 100) ?>%"></div>
        </div>
      </div>
      <div>
        <div class="sb-stat-row">
          <span class="sb-stat-label">
            <i class="bi bi-mortarboard"></i> Total Sekolah
          </span>
          <span class="sb-badge"><?= $total_studies ?></span>
        </div>
        <div class="sb-stat-bar-wrap">
          <div class="sb-stat-bar green" style="width:<?= min($total_studies * 10, 100) ?>%"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ③ JENJANG PENDIDIKAN 📚 -->
  <div class="sb-panel">
    <div class="sb-head">
      <span class="sb-head-icon green"><i class="bi bi-book-half"></i></span>
      <span class="sb-head-label">Jenjang</span>
    </div>
    <div class="sb-jenjang">
      <?php foreach ($ar_level as $lv): ?>
      <div class="sb-jenjang-item">
        <span class="sb-dot"></span>
        <?= htmlspecialchars($lv['nama']) ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- ④ DATE CARD 🗓️ -->
  <div class="sb-date">
    <i class="bi bi-calendar3-week-fill"></i>
    <?= date('d F Y') ?>
  </div>

</div>