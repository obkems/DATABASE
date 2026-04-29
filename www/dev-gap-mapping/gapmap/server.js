const express = require("express");
const fs = require("fs");
const path = require("path");

const app = express();
const PORT = 3000;

const dataFile = path.join(__dirname, "data", "ada_map_data.json");

app.use(express.json());
app.use(express.static("public"));

app.get("/api/map-data", (req, res) => {
  const data = fs.readFileSync(dataFile, "utf8");
  res.json(JSON.parse(data));
});

app.post("/api/add-point", (req, res) => {
  const { category, point } = req.body;
  const data = JSON.parse(fs.readFileSync(dataFile, "utf8"));

  data[category].push(point);

  fs.writeFileSync(dataFile, JSON.stringify(data, null, 2));
  res.json({ success: true });
});

app.listen(PORT, () =>
  console.log(`Server running at http://localhost:${PORT}`)
);
