let selectedLatLng = null;

const adminMap = L.map("adminMap").setView([5.8, 0.63], 11);
L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png").addTo(adminMap);

adminMap.on("click", e => {
  selectedLatLng = e.latlng;
  L.marker(e.latlng).addTo(adminMap);
});

function savePoint() {
  if (!selectedLatLng) return alert("Click on map first");

  fetch("/api/add-point", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      category: document.getElementById("category").value,
      point: {
        lat: selectedLatLng.lat,
        lng: selectedLatLng.lng,
        description: document.getElementById("description").value,
        region: document.getElementById("region").value
      }
    })
  })
  .then(res => res.json())
  .then(() => alert("Point added!"));
}
