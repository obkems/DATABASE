infrastructureChart = new Chart(document.getElementById("infrastructureChart"), {
  type: "line",
  data: {
    labels: rows.map(r => r[0]),
    datasets: [
      {
        label: "Road (%)",
        data: rows.map(r => +r[5]),
        borderColor: "#e53935",
        backgroundColor: "#e53935",
        tension: 0.3,
        borderWidth: 3,
        pointRadius: 5
      },
      {
        label: "Electricity (%)",
        data: rows.map(r => +r[6]),
        borderColor: "#1e88e5",
        backgroundColor: "#1e88e5",
        tension: 0.3,
        borderWidth: 3,
        pointRadius: 5
      },
      {
        label: "Water (%)",
        data: rows.map(r => +r[8]),
        borderColor: "#43a047",
        backgroundColor: "#43a047",
        tension: 0.3,
        borderWidth: 3,
        pointRadius: 5
      }
    ]
  },
  options: {
    responsive: true,
    animation: {
      duration: 1000, // animate for 1 second
      easing: "easeOutQuart"
    },
    plugins: {
      legend: { display: true }
    },
    scales: {
      y: { min: 0, max: 100, ticks: { callback: v => v + "%" } }
    }
  }
});
