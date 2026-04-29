// ----------------------
// Firebase Config
// ----------------------
const firebaseConfig = {
  apiKey: "AIzaSyB6PBQQLHMjx4joLaSeJMTwwzO6cqhwdfU",
  authDomain: "reports-40289.firebaseapp.com",
  projectId: "reports-40289",
  storageBucket: "reports-40289.appspot.com",
  messagingSenderId: "706630128104",
  appId: "1:706630128104:web:96ca36a4a728f9f483945d",
  measurementId: "G-K9EHTEL2D4"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);
const db = firebase.firestore();

// ----------------------
// Initialize Leaflet map
// ----------------------
const map = L.map("map").setView([5.8, 0.63], 11);
L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png").addTo(map);

const markers = {};

// ----------------------
// Add Legend
// ----------------------
const legend = L.control({position: 'topright'});
legend.onAdd = function(map) {
  const div = L.DomUtil.create('div', 'legend');
  div.innerHTML = `
    <div><span class="legend-green"></span> Confirmed</div>
    <div><span class="legend-red"></span> Pending</div>
  `;
  return div;
};
legend.addTo(map);

// ----------------------
// Listen to Firebase Reports in real-time
// ----------------------
db.collection("reports").onSnapshot(snapshot => {
  // Remove old markers
  Object.values(markers).forEach(m => map.removeLayer(m));

  snapshot.forEach(docSnap => {
    const data = docSnap.data();
    if (!data.lat || !data.lng) return;

    // Marker icon: green if confirmed, red if not
    const icon = L.icon({
      iconUrl: data.seen 
        ? 'https://cdn-icons-png.flaticon.com/512/190/190411.png' // green marker
        : 'https://cdn-icons-png.flaticon.com/512/190/190406.png', // red marker
      iconSize: [25, 41],
      iconAnchor: [12, 41],
      popupAnchor: [0, -35]
    });

    const marker = L.marker([data.lat, data.lng], { icon }).addTo(map)
      .bindPopup(`
        <b>${data.indicator.replace("_", " ")}</b><br>
        ${data.description}<br>
        <small>${data.region}</small><br>
        <b>Status:</b> ${data.seen ? "Confirmed" : "Pending"}
      `);

    markers[docSnap.id] = marker;
  });
});
