import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import { getDatabase, ref, onValue } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-database.js";

const firebaseConfig = {
  apiKey: "AIzaSyBag1-y8xwsfqMXdXvn4S4SFQfoFcHIxhM",
  authDomain: "pelago-rov.firebaseapp.com",
  databaseURL: "https://pelago-rov-default-rtdb.firebaseio.com",
  projectId: "pelago-rov",
  storageBucket: "pelago-rov.firebasestorage.app",
  messagingSenderId: "63606093314",
  appId: "1:63606093314:web:c7fb278c7d991cf4bd991b",
  measurementId: "G-QKMP5Z1P0T"
};
const db = getDatabase(initializeApp(firebaseConfig));

const $ = id => document.getElementById(id);
function message(text) { $("messages").textContent = text; }

// ---- connection watchdog ----
let connectionWatchdog = null;
function setConnectionStatus(connected, text = "") {
  const badge = $("connection-badge"), textEl = $("connection-text");
  if (connected) { badge.className = "status-badge status-connected pulse"; textEl.textContent = text || "GPS CONNECTED"; }
  else { badge.className = "status-badge status-disconnected"; textEl.textContent = text || "GPS DISCONNECTED"; }
}
function resetWatchdog() {
  setConnectionStatus(true);
  if (connectionWatchdog) clearTimeout(connectionWatchdog);
  connectionWatchdog = setTimeout(() => {
    setConnectionStatus(false, "GPS SIGNAL LOST");
    message("Warning: No GPS data received in the last 10 seconds.");
  }, 10000);
}

const liveRef = ref(db, "pelago/live");
const historyRef = ref(db, "pelago/history");

// ---- map ----
if (typeof L === "undefined") { setConnectionStatus(false, "MAP ERROR"); message("Leaflet failed to load."); throw new Error("Leaflet unavailable"); }
const map = L.map("map").setView([8.15, 123.84], 14);
L.tileLayer("https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png", {
  maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

let marker = null, currentPosition = null, following = true, route = [];
const rovIcon = L.divIcon({
  className: "rov-marker",
  html: `<div style="width:18px;height:18px;background:#00b8d9;border:3px solid #fff;border-radius:50%;box-shadow:0 0 12px #00b8d9;"></div>`,
  iconSize: [18, 18], iconAnchor: [9, 9]
});
const routeLine = L.polyline([], { color: "#00b8d9", weight: 4, opacity: 0.9 }).addTo(map);
const waypointLayer = L.layerGroup().addTo(map);

function getDistanceMeters(lat1, lon1, lat2, lon2) {
  const R = 6371000, dLat = (lat2 - lat1) * Math.PI / 180, dLon = (lon2 - lon1) * Math.PI / 180;
  const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

// yellow dot every 3 m along the route
function render3MeterWaypoints(pts) {
  waypointLayer.clearLayers();
  if (pts.length < 2) return;
  let acc = 0, count = 0;
  for (let i = 1; i < pts.length; i++) {
    const prev = pts[i - 1], curr = pts[i];
    acc += getDistanceMeters(prev[0], prev[1], curr[0], curr[1]);
    while (acc >= 3) {
      acc -= 3; count++;
      L.circleMarker([curr[0], curr[1]], { radius: 4, fillColor: "#fbbf24", color: "#000", weight: 1, opacity: 1, fillOpacity: 0.9 })
        .bindPopup(`<b>Waypoint #${count}</b><br>Distance: ${count * 3}m<br>Lat: ${curr[0].toFixed(7)}<br>Lng: ${curr[1].toFixed(7)}`)
        .addTo(waypointLayer);
    }
  }
}

function validPosition(d) {
  if (!d || d.latitude == null || d.longitude == null) return false;
  const lat = Number(d.latitude), lng = Number(d.longitude);
  return Number.isFinite(lat) && Number.isFinite(lng) && Math.abs(lat) <= 90 && Math.abs(lng) <= 180;
}
function updateCompass(headingDeg) {
  const deg = Math.round((headingDeg + 360) % 360);
  $("compass-needle").style.transform = `rotate(${deg}deg)`;
  const c = ["N", "NE", "E", "SE", "S", "SW", "W", "NW"];
  $("compass-val").textContent = `${deg}° ${c[Math.round(deg / 45) % 8]}`;
}
function calculateBearing(la1, lo1, la2, lo2) {
  const r = Math.PI / 180, p1 = la1 * r, l1 = lo1 * r, p2 = la2 * r, l2 = lo2 * r;
  const y = Math.sin(l2 - l1) * Math.cos(p2);
  const x = Math.cos(p1) * Math.sin(p2) - Math.sin(p1) * Math.cos(p2) * Math.cos(l2 - l1);
  return (Math.atan2(y, x) * 180 / Math.PI + 360) % 360;
}

function updateRovPosition(lat, lng, t) {
  const prev = currentPosition;
  currentPosition = [lat, lng];
  if (!marker) marker = L.marker(currentPosition, { icon: rovIcon, title: "PELAGO ROV" }).addTo(map);
  else marker.setLatLng(currentPosition);
  marker.bindPopup(`<b>PELAGO ROV</b><br>Lat: ${lat.toFixed(7)}<br>Lng: ${lng.toFixed(7)}`);
  if (following) map.panTo(currentPosition);
  if (t.heading != null || t.bearing != null || t.course != null) updateCompass(Number(t.heading ?? t.bearing ?? t.course));
  else if (prev) updateCompass(calculateBearing(prev[0], prev[1], lat, lng));
}

onValue(liveRef, snap => {
  const data = snap.val();
  if (!validPosition(data)) {
    setConnectionStatus(false, "NO GPS FIX");
    message("Firebase connected, waiting for valid GPS fix from ROV...");
    return;
  }
  resetWatchdog();
  const lat = Number(data.latitude), lng = Number(data.longitude);
  updateRovPosition(lat, lng, data);
  $("lat").textContent = lat.toFixed(7);
  $("lng").textContent = lng.toFixed(7);
  $("satellites").textContent = data.satellites ?? "--";
  message(`GPS coordinates received at ${new Date().toLocaleTimeString()}`);
}, error => { console.error(error); setConnectionStatus(false, "CLOUD ERROR"); message("Firebase read error: " + error.message); });

onValue(historyRef, snap => {
  route = Object.values(snap.val() || {})
    .filter(validPosition)
    .sort((a, b) => Number(a.deviceMillis ?? 0) - Number(b.deviceMillis ?? 0))
    .map(p => [Number(p.latitude), Number(p.longitude)]);
  routeLine.setLatLngs(route);
  render3MeterWaypoints(route);
  $("points").textContent = String(route.length);
});

$("follow").addEventListener("click", () => {
  following = !following;
  $("follow").textContent = "Follow GPS: " + (following ? "ON" : "OFF");
  if (following && currentPosition) map.panTo(currentPosition);
});
$("fit").addEventListener("click", () => {
  const pos = route.slice(); if (currentPosition) pos.push(currentPosition);
  if (!pos.length) return message("No route movement recorded yet.");
  if (pos.length === 1) return map.setView(pos[0], 17);
  map.fitBounds(L.latLngBounds(pos), { padding: [30, 30], maxZoom: 17 });
});
$("export").addEventListener("click", () => {
  if (!route.length) return message("No route history to export yet.");
  const csv = [["latitude", "longitude"], ...route].map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(",")).join("\r\n");
  const url = URL.createObjectURL(new Blob(["\uFEFF" + csv], { type: "text/csv;charset=utf-8;" }));
  const a = document.createElement("a"); a.href = url; a.download = "pelago-rov-route.csv";
  document.body.appendChild(a); a.click(); a.remove();
  setTimeout(() => URL.revokeObjectURL(url), 1000);
});
window.addEventListener("load", () => setTimeout(() => map.invalidateSize(), 250));
