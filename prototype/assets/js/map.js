//Χάρτης τοποθεσίας UEL
const campusLatLng = [51.5079, 0.0656];

const map = L.map('map').setView(campusLatLng, 15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
  attribution: '© OpenStreetMap'
}).addTo(map);

L.marker(campusLatLng).addTo(map)
  .bindPopup("University Campus")
  .openPopup();
