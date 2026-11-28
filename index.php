<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/nav.php';

/* =====================================================
   EDIT YOUR TEAM HERE
   photo   = path inside the images folder
   details = any label => value pairs (shown when the photo is enlarged)
   ===================================================== */
$featured = [
  [
    'name'    => 'Wilson Navarez',
    'role'    => 'Programmer',
    'photo'   => 'images/Wprofile.jpg',
    'bio'     => 'I am the programmer of the PELAGO ROV Marine Monitoring System, responsible for developing the system’s software, GPS tracking, web-based mapping, and cloud integration. I collaborate with the team to build a reliable and user-friendly platform that supports underwater exploration, 
    coral reef monitoring, and marine environmental assessment.',
    'details' => ['Focus' => 'My focus as a programmer is developing the PELAGO ROV’s software, GPS tracking, real-time mapping, 
    and cloud integration to support underwater navigation, coral reef monitoring, and marine environmental assessment.'],
    'hl'      => true,
  ],
  [
    'name'    => 'PELAGO Team',
    'role'    => 'Project team',
    'photo'   => 'images/teampelagopic.png',
    'bio'     => 'A multidisciplinary team responsible for the research, design, 
    development, documentation, testing, and presentation of PELAGO (Precision Environmental Logger and Aquatic Graphical Observer). The team collaborates to develop an innovative underwater monitoring solution that supports marine exploration, 
    coral reef documentation, and environmental conservation through technology.',
    'details' => [],
  ],
];

$members = [
  [
    'name'    => 'James Francis Mendoza',
    'role'    => 'DOCUMENTATION AND RESEARCH',
    'photo'   => 'images/jamesprofile.jpg',
    'bio'     => 'Responsible for preparing research documents, 
    managing paperwork, organizing project records, and ensuring proper documentation of PELAGOdevelopment and activities.',
    'details' => ['Course' => 'Bachelor of Science In Information Technology', 'Email' => 'jamesfrancisbarlisan7@gmail.com'],
  ],
  [
    'name'    => 'Paul Regalado',
    'role'    => 'Hardware Developer',
    'photo'   => 'images/paulprofile.jpg',
    'bio'     => 'Leads the assembly, integration, 
    and testing of PELAGOs hardware components, ensuring the prototypes functionality and operational performance.',
    'details' => ['Course' => 'Bachelor of Science In Information Technology', 'Email' => 'paul.odalager@gmail.com'],
  ],
  [
    'name'    => 'Janessa Sajulga',
    'role'    => 'Co-Researcher',
    'photo'   => 'images/jannessaprofile.jpg',
    'bio'     => 'Collaborates in conducting research activities, developing project concepts,
     preparing research outputs, and presenting PELAGO’s objectives, innovations, and findings to stakeholders.',
    'details' => ['Course' => 'Bachelor of Science In Information Technology', 'Email' => 'sajulgajanessa@gmail.com'],
  ],
  [
    'name'    => 'Kim Aedam Blacer',
    'role'    => 'Hardware Assistant',
    'photo'   => 'images/kimprofile.jpg',
    'bio'     => 'Assists in assembling,
     installing, troubleshooting, and testing hardware components to support the development and improvement of the PELAGO prototype.',
    'details' => ['Course' => 'Bachelor of Science In Information Technology', 'Email' => 'curverevet@gmail.com'],
  ],
];

function initials(string $n): string {
    $out = '';
    foreach (array_slice(preg_split('/\s+/', trim($n)), 0, 2) as $w) $out .= mb_strtoupper(mb_substr($w, 0, 1));
    return $out;
}

// clickable photo that opens the lightbox
function photo_btn(array $p, string $cls): string {
    $data = ' data-name="' . e($p['name']) . '" data-role="' . e($p['role']) . '" data-bio="' . e($p['bio'])
          . '" data-photo="' . e($p['photo']) . '" data-initials="' . e(initials($p['name']))
          . '" data-details="' . e(json_encode($p['details'] ?? [], JSON_UNESCAPED_UNICODE)) . '"';
    return '<button type="button" class="zoom ' . $cls . '"' . $data . ' aria-label="Enlarge photo of ' . e($p['name']) . '">'
         . '<span class="ini">' . e(initials($p['name'])) . '</span>'
         . '<img src="' . e($p['photo']) . '" alt="' . e($p['name']) . '" loading="lazy" onerror="this.remove()">'
         . '<span class="zoom-tip">Click to enlarge</span></button>';
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>PELAGO – Marine Monitoring Platform</title><link rel="stylesheet" href="css/style.css"></head><body>
<?php render_nav('home'); ?>
<header class="hero sea" id="home"><div class="wrap">
<div><div class="tag"><i></i>MARINE MONITORING PLATFORM</div>
<h1>SEA BENEATH.<span>PROTECT BEYOND.</span></h1>
<p class="lead">A web-based navigation and monitoring platform built to support the PELAGO ROV project through GPS visualization, route records, and organized mission data.</p>
<div class="cta"><a class="btn pri" href="map.php">Get Started ↗</a><a class="btn ghost" href="#about">Discover PELAGO</a></div>
<div class="stats"><div><b>GPS</b><small>Position monitoring</small></div><div><b>CLOUD</b><small>Connected data</small></div><div><b>ROV</b><small>Mission support</small></div></div></div>
<div class="logo"><img src="images/White_OceansightTechnologies_USTPPanaon_logo_PSC11.png" alt="PELAGO – Precision Environmental Logger &amp; Aquatic Graphical Observer"></div>
</div></header>
<section class="about" id="about"><div class="wrap"><div class="k">ABOUT THE PROJECT</div>
<div class="row"><h3>Technology for a clearer view of our marine environment.</h3><p>PELAGO brings together positioning hardware, cloud data services, and a browser-based map interface to support ROV location monitoring and route documentation.</p></div>
<div class="cards">
<article class="card"><div class="ic">◎</div><div><small>01 / POSITION</small><h4>GPS Monitoring</h4><p>View the latest valid location data received by the system and follow the displayed position on the map.</p></div></article>
<article class="card"><div class="ic">☁</div><div><small>02 / DATA</small><h4>Cloud Connected</h4><p>Firebase Realtime Database can share live readings, route history, and saved waypoints with the web interface.</p></div></article>
<article class="card"><div class="ic">⚑</div><div><small>03 / RECORD</small><h4>Route &amp; Waypoints</h4><p>Review recorded route points, save locations, and export available route records for further analysis.</p></div></article>
</div></div></section>
<section class="mission"><div class="wrap"><div><div class="k">OUR MISSION</div><h3>Exploring the Depths<span>Protecting Marine Life.</span></h3></div>
<p>To revolutionize underwater exploration and marine monitoring through innovative, accessible, and cost-effective technology that enhances researcher safety,
   supports coral reef conservation, and promotes sustainable marine ecosystem management.</p>
<a class="btn light" href="map.php">Enter the platform ↗</a></div></section>

<section class="team" id="team"><div class="wrap">
<div class="row"><div><div class="k">THE PEOPLE BEHIND PELAGO</div><h3>Meet the creators.</h3></div><p>Collaborative development of the PELAGO ROV Marine Monitoring System focuses on teamwork in designing and developing an underwater remotely operated vehicle (ROV) equipped with GPS tracking, live monitoring, and cloud-based mapping to support coral reef observation and marine environmental assessment..</p></div>

<div class="cards two">
<?php foreach ($featured as $p): ?>
  <article class="m<?= !empty($p['hl']) ? ' hl' : '' ?>">
    <?= photo_btn($p, 'sq') ?>
    <div><small><?= e(strtoupper($p['role'])) ?></small><h4><?= e($p['name']) ?></h4><p><?= e($p['bio']) ?></p></div>
  </article>
<?php endforeach; ?>
</div>

<div class="built">
  <div class="k">OUR TEAM</div>
  <h3>Built together.</h3>
  <p>Every member who helped design, build, and test PELAGO. Click a photo to see more.</p>
  <div class="members">
  <?php foreach ($members as $p): ?>
    <article class="member">
      <?= photo_btn($p, 'ph') ?>
      <div class="body">
        <small><?= e(strtoupper($p['role'])) ?></small>
        <h4><?= e($p['name']) ?></h4>
        <p><?= e($p['bio']) ?></p>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</div>
</div></section>
<footer></footer>

<!-- enlarge / details popup -->
<dialog id="lightbox" aria-labelledby="lb-name">
  <div class="lb">
    <div class="lb-img"><img id="lb-photo" alt="" hidden><span id="lb-ph" class="lb-ph"></span></div>
    <div class="lb-info">
      <button type="button" id="lb-close" aria-label="Close">✕</button>
      <small id="lb-role"></small>
      <h3 id="lb-name"></h3>
      <p id="lb-bio"></p>
      <dl id="lb-details"></dl>
    </div>
  </div>
</dialog>

<script>
const $ = id => document.getElementById(id);
const dlg = $('lightbox');

document.querySelectorAll('.zoom').forEach(btn => btn.addEventListener('click', () => {
  const d = btn.dataset, img = $('lb-photo'), ph = $('lb-ph');
  $('lb-name').textContent = d.name;
  $('lb-role').textContent = d.role.toUpperCase();
  $('lb-bio').textContent  = d.bio;

  ph.textContent = d.initials; ph.hidden = false; img.hidden = true;
  img.onload  = () => { img.hidden = false; ph.hidden = true; };
  img.onerror = () => { img.hidden = true;  ph.hidden = false; };
  img.alt = d.name; img.src = d.photo;
  if (img.complete && img.naturalWidth) { img.hidden = false; ph.hidden = true; }

  const dl = $('lb-details'); dl.replaceChildren();
  let det = {}; try { det = JSON.parse(d.details || '{}'); } catch (e) {}
  Object.entries(det).forEach(([k, v]) => {
    if (!v) return;
    const dt = document.createElement('dt'), dd = document.createElement('dd');
    dt.textContent = k; dd.textContent = v; dl.append(dt, dd);
  });
  dlg.showModal();
}));

$('lb-close').onclick = () => dlg.close();
dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); }); // click outside closes; Esc also works
</script>
</body></html>