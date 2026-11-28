<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/nav.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="theme-color" content="#071522">
<title>PELAGO | ROV Cloud Navigator</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/map.css"></head>
<body class="mapbody">
<?php render_nav('map'); ?>
<div class="bar"><div><h1>PELAGO ROV</h1><div class="subtitle">CLOUD GPS TRACKING</div></div>
<div id="connection-badge" class="status-badge status-disconnected"><span class="status-dot"></span><span id="connection-text">GPS DISCONNECTED</span></div></div>
<section class="stats">
<div class="stat"><label>LATITUDE</label><strong id="lat">Waiting...</strong></div>
<div class="stat"><label>LONGITUDE</label><strong id="lng">Waiting...</strong></div>
<div class="stat"><label>SATELLITES</label><strong id="satellites">--</strong></div>
<div class="stat"><label>ROUTE POINTS</label><strong id="points">0</strong></div>
</section>
<main>
<div id="map"></div>
<aside>
<h2>ROV Navigation</h2>
<div class="compass-card"><div class="compass-dial">
<span class="compass-cardinal n">N</span><span class="compass-cardinal e">E</span><span class="compass-cardinal s">S</span><span class="compass-cardinal w">W</span>
<div id="compass-needle" class="compass-needle-wrapper"><div class="compass-needle"></div></div></div>
<div id="compass-val" class="compass-val">0° N</div></div>
<button id="follow">Follow GPS: ON</button>
<button id="fit">Fit Route on Map</button>
<button id="export">Export Route CSV</button>
<p class="hint">Live ROV position is monitored automatically. Yellow dot waypoints render every 3 meters along the blue trajectory.</p>
<div id="messages">Connecting to cloud telemetry...</div>
</aside>
</main>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script type="module" src="js/map.js"></script>
</body></html>
