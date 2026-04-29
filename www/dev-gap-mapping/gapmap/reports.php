<?php
// reports.php - Main page
error_reporting(E_ALL);
ini_set('display_errors', 1);

// FIXED: Simpler, more reliable path
require_once __DIR__ . '/includes/db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reports | Development Gap Mapping System</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
      color: #1f2937;
      line-height: 1.5;
      min-height: 100vh;
    }

    /* Modern Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
      background: #3b82f6;
      border-radius: 5px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #2563eb;
    }

    /* Header */
    header {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
      border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }

    .nav-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 700;
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      letter-spacing: -0.5px;
    }

    nav ul {
      display: flex;
      gap: 2.5rem;
      list-style: none;
      align-items: center;
      flex-wrap: wrap;
    }

    nav a {
      text-decoration: none;
      color: #4b5563;
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
      padding: 0.5rem 0;
    }

    nav a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      transition: width 0.3s ease;
    }

    nav a:hover::after,
    nav a.active::after {
      width: 100%;
    }

    nav a:hover,
    nav a.active {
      color: #2563eb;
    }

    /* Admin link style */
    .admin-link {
      background: #2563eb !important;
      color: white !important;
      padding: 0.5rem 1.5rem !important;
      border-radius: 8px !important;
    }
    
    .admin-link:hover {
      background: #1d4ed8 !important;
      color: white !important;
    }
    
    .admin-link::after {
      display: none !important;
    }

    /* User info styles */
    #userInfo {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-left: 1rem;
    }

    #userEmail {
      font-size: 0.9rem;
      color: #2563eb;
      font-weight: 600;
      background: #eff6ff;
      padding: 0.3rem 0.8rem;
      border-radius: 20px;
    }

    #logoutBtn {
      padding: 0.5rem 1.2rem;
      font-size: 0.9rem;
      background: #ef4444;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      font-weight: 500;
    }

    #logoutBtn:hover {
      background: #dc2626;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3);
    }

    /* Hero Section */
    .hero {
      background: linear-gradient(135deg, #1e40af, #5b21b6);
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      height: 60vh;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0 0 L100 100 M100 0 L0 100" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>');
      opacity: 0.1;
    }

    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 800px;
      padding: 0 2rem;
    }

    .hero-content h1 {
      font-size: 3.5rem;
      font-weight: 700;
      color: white;
      margin-bottom: 1.5rem;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
      line-height: 1.2;
    }

    .hero-content p {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.9);
      max-width: 600px;
      margin: 0 auto;
    }

    /* Container */
    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 4rem 2rem;
    }

    /* Section Titles */
    .section-title {
      text-align: center;
      margin-bottom: 3rem;
    }

    .section-title h2 {
      font-size: 2.5rem;
      font-weight: 700;
      background: linear-gradient(135deg, #1f2937, #4b5563);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 0.5rem;
    }

    .section-title p {
      color: #6b7280;
      font-size: 1.1rem;
    }

    /* Cards */
    .feature-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-radius: 24px;
      padding: 2.5rem;
      box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2),
                  0 0 0 1px rgba(255, 255, 255, 0.5) inset;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .feature-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 30px 50px -12px rgba(0, 0, 0, 0.25),
                  0 0 0 1px rgba(255, 255, 255, 0.7) inset;
    }

    /* Form Elements */
    input, select, textarea {
      width: 100%;
      padding: 1rem 1.2rem;
      border: 2px solid #e5e7eb;
      border-radius: 16px;
      font-size: 1rem;
      font-family: 'Inter', sans-serif;
      transition: all 0.3s ease;
      background: white;
    }

    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: #3b82f6;
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 600;
      color: #374151;
      font-size: 0.95rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Buttons */
    .btn {
      padding: 1rem 2rem;
      border: none;
      border-radius: 50px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .btn:hover::before {
      width: 300px;
      height: 300px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      color: white;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }

    .btn-outline {
      background: transparent;
      border: 2px solid #2563eb;
      color: #2563eb;
    }

    .btn-outline:hover {
      background: #2563eb;
      color: white;
      transform: translateY(-2px);
    }

    /* Status Messages */
    #authStatus, #locationStatus {
      padding: 1rem;
      border-radius: 12px;
      background: #f3f4f6;
      border-left: 4px solid #10b981;
      margin-top: 1rem;
    }

    /* Footer */
    footer {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      padding: 2rem;
      text-align: center;
      color: #6b7280;
      border-top: 1px solid rgba(255, 255, 255, 0.3);
      margin-top: 2rem;
    }

    /* File Input Styling */
    input[type="file"] {
      padding: 0.8rem;
      background: #f9fafb;
      border: 2px dashed #d1d5db;
      cursor: pointer;
    }

    input[type="file"]:hover {
      border-color: #3b82f6;
      background: #eff6ff;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .nav-container {
        flex-direction: column;
        gap: 1rem;
      }

      nav ul {
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
      }

      .hero-content h1 {
        font-size: 2.5rem;
      }

      .container {
        padding: 2rem 1rem;
      }

      .section-title h2 {
        font-size: 2rem;
      }

      .feature-card {
        padding: 1.5rem;
      }
    }

    /* Animation for section reveal */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    #authSection, #reportSection {
      animation: fadeInUp 0.6s ease-out;
    }

    /* OR text styling */
    .or-divider {
      display: flex;
      align-items: center;
      gap: 1rem;
      color: #9ca3af;
      font-weight: 500;
      margin: 1rem 0;
    }

    .or-divider::before,
    .or-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: linear-gradient(90deg, transparent, #9ca3af, transparent);
    }
  </style>
</head>
<body>

<!-- =========================
     HEADER
========================= -->
<header>
  <div class="nav-container">
    <div class="logo">DevGapMap</div>
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="map.html">Map</a></li>
        <li><a href="dashboard.html">Dashboard</a></li>
        <li><a href="reports.php" class="active">Reports</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="admin.php" class="admin-link">Admin</a></li>
        <li id="userInfo" style="display: none;">
          <span id="userEmail"></span>
          <a href="includes/logout.php" id="logoutBtn">Logout</a>
        </li>
      </ul>
    </nav>
  </div>
</header>

<!-- =========================
     HERO
========================= -->
<section class="hero">
  <div class="hero-content">
    <h1>Development Gap Reporting</h1>
    <p>Verified reporting of development challenges using location-based evidence.</p>
  </div>
</section>

<!-- =========================
     USER VERIFICATION
========================= -->
<section id="authSection">
  <div class="container">
    <div class="section-title">
      <h2>User Verification</h2>
      <p>Sign in with your Gmail account</p>
    </div>

    <div class="feature-card" style="max-width:600px; margin:auto;">
      <div style="position: relative;">
        <i class="fas fa-envelope" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #9ca3af;"></i>
        <input
          type="email"
          id="userIdentity"
          placeholder="Enter your Gmail address"
          style="padding-left: 3rem;"
        />
      </div>

      <button class="btn btn-primary" id="verifyBtn" style="width:100%; margin-top:1rem;">
        <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
        Sign In with Gmail
      </button>

      <p id="authStatus" style="margin-top:15px; font-weight:500;"></p>
    </div>
  </div>
</section>

<!-- =========================
     REPORT FORM
========================= -->
<section id="reportSection" style="display:none;">
  <div class="container">
    <div class="section-title">
      <h2>Submit Development Gap Report</h2>
      <p>Provide accurate information and evidence</p>
    </div>

    <div class="feature-card" style="max-width:900px; margin:auto;">
      <!-- FIXED: Added enctype and method -->
      <form id="reportForm" enctype="multipart/form-data" method="POST">
        
        <!-- NEW: Hidden inputs for coordinates -->
        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">

        <!-- LOCATION -->
        <label><i class="fas fa-map-marker-alt" style="margin-right: 0.5rem; color: #2563eb;"></i>Specify Location of Developmental Gap</label>

        <div style="position: relative;">
          <i class="fas fa-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #9ca3af;"></i>
          <!-- FIXED: Added name="location" -->
          <input
            type="text"
            id="locationInput"
            name="location"
            placeholder="Search town, community, or landmark in Ghana"
            style="padding-left: 3rem;"
            required
          />
        </div>

        <div class="or-divider"><strong>OR</strong></div>

        <button type="button" class="btn btn-outline" id="useLocationBtn">
          <i class="fas fa-location-dot" style="margin-right: 0.5rem;"></i>
          Use My Current Location
        </button>

        <p id="locationStatus" style="margin:15px 0; font-size:0.95rem;"></p>

        <!-- KEY INDICATOR -->
        <label><i class="fas fa-chart-line" style="margin-right: 0.5rem; color: #2563eb;"></i>Key Development Indicator Affected</label>
        <!-- FIXED: Added name="indicator" and value attributes -->
        <select id="indicatorSelect" name="indicator" required>
          <option value="">Select Indicator</option>
          <option value="Healthcare">Healthcare</option>
          <option value="Education">Education</option>
          <option value="Road Infrastructure">Road Infrastructure</option>
          <option value="Water & Sanitation">Water & Sanitation</option>
          <option value="Electricity">Electricity</option>
        </select>

        <!-- DESCRIPTION -->
        <label><i class="fas fa-align-left" style="margin-right: 0.5rem; color: #2563eb;"></i>Description of the Problem</label>
        <!-- FIXED: Added name="description" -->
        <textarea
          id="descriptionInput"
          name="description"
          rows="4"
          required
          placeholder="Describe the developmental challenge in this location..."
        ></textarea>

        <!-- IMAGE -->
        <label><i class="fas fa-camera" style="margin-right: 0.5rem; color: #2563eb;"></i>Upload Image Evidence</label>
        <!-- FIXED: Added name="image" -->
        <input
          type="file"
          id="imageInput"
          name="image"
          accept="image/*"
          required
        />

        <button type="submit" class="btn btn-primary" style="width:100%; margin-top:1rem;">
          <i class="fas fa-paper-plane" style="margin-right: 0.5rem;"></i>
          Submit Report
        </button>
      </form>
    </div>
  </div>
</section>

<!-- =========================
     FOOTER
========================= -->
<footer>
  <p>© 2026 Online Development Gap Mapping System.</p>
  HERBERT PENNEY HOWARD - 10298811 </p>
    MOHAMMED SUMAILA - 10299682  </p>
    OWUSU ARHIN KEVIN - 10299741
</footer>

<!-- =========================
     UPDATED JAVASCRIPT - MySQL INTEGRATION
========================= -->
<script>
  // Elements
  const verifyBtn = document.getElementById("verifyBtn");
  const authStatus = document.getElementById("authStatus");
  const reportSection = document.getElementById("reportSection");
  const authSection = document.getElementById("authSection");
  const useLocationBtn = document.getElementById("useLocationBtn");
  const locationStatus = document.getElementById("locationStatus");
  const reportForm = document.getElementById("reportForm");
  const userIdentity = document.getElementById("userIdentity");
  const userInfo = document.getElementById("userInfo");
  const userEmail = document.getElementById("userEmail");

  let currentLocation = null;

  // =========================
  // CHECK LOGIN STATUS ON PAGE LOAD
  // =========================
  async function checkLoginStatus() {
    try {
      const response = await fetch('includes/check-session.php');
      const data = await response.json();
      
      if (data.logged_in) {
        // User is logged in - show report form
        authSection.style.display = 'none';
        reportSection.style.display = 'block';
        userInfo.style.display = 'flex';
        userEmail.textContent = data.user.email;
        userIdentity.value = data.user.email;
        authStatus.innerHTML = "✔ You are signed in. You can submit a report.";
      }
    } catch (error) {
      console.error('Error checking login status:', error);
    }
  }

  // =========================
  // USER VERIFICATION WITH GMAIL
  // =========================
  verifyBtn.addEventListener("click", async () => {
    const email = userIdentity.value.trim();

    if (!email) {
      alert("Please enter your Gmail address.");
      return;
    }

    // FIXED: Strict Gmail validation
    const gmailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    if (!gmailRegex.test(email)) {
      alert("Please enter a valid Gmail address (e.g., username@gmail.com)");
      return;
    }

    // Show loading state
    verifyBtn.disabled = true;
    verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';

    try {
      // FIXED: Correct path to includes folder
      const response = await fetch('includes/google-auth.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ email: email })
      });

      const data = await response.json();

      if (data.success) {
        authStatus.innerHTML = "✔ Verification successful. You can now submit a report.";
        reportSection.style.display = "block";
        authSection.style.display = "none";
        userInfo.style.display = 'flex';
        userEmail.textContent = email;
        
        // Smooth scroll to report section
        window.scrollTo({ top: reportSection.offsetTop - 80, behavior: "smooth" });
      } else {
        alert(data.message || "Verification failed. Please try again.");
      }
    } catch (error) {
      console.error('Error:', error);
      alert("An error occurred. Please try again.");
    } finally {
      // Reset button
      verifyBtn.disabled = false;
      verifyBtn.innerHTML = '<i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>Sign In with Gmail';
    }
  });

  // =========================
  // GEOLOCATION - FIXED to set coordinates
  // =========================
  useLocationBtn.addEventListener("click", () => {
    if (!navigator.geolocation) {
      alert("Geolocation not supported by your browser.");
      return;
    }

    useLocationBtn.disabled = true;
    useLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Getting location...';

    navigator.geolocation.getCurrentPosition(
      position => {
        currentLocation = {
          lat: position.coords.latitude,
          lng: position.coords.longitude
        };
        
        // FIXED: Set hidden inputs
        document.getElementById('latitude').value = currentLocation.lat;
        document.getElementById('longitude').value = currentLocation.lng;
        
        // Clear manual location input
        document.getElementById('locationInput').value = '';
        
        locationStatus.innerHTML = `📍 Current location selected (Lat: ${currentLocation.lat.toFixed(4)}, Lng: ${currentLocation.lng.toFixed(4)})`;
        locationStatus.style.color = '#10b981';
        
        useLocationBtn.disabled = false;
        useLocationBtn.innerHTML = '<i class="fas fa-location-dot" style="margin-right: 0.5rem;"></i>Use My Current Location';
      },
      error => {
        let errorMessage = "Unable to get your location.";
        if (error.code === 1) {
          errorMessage = "Location access denied. Please enable location services.";
        } else if (error.code === 2) {
          errorMessage = "Location unavailable. Please try again.";
        } else if (error.code === 3) {
          errorMessage = "Location request timed out.";
        }
        
        alert(errorMessage);
        locationStatus.innerHTML = "❌ " + errorMessage;
        locationStatus.style.color = '#ef4444';
        
        useLocationBtn.disabled = false;
        useLocationBtn.innerHTML = '<i class="fas fa-location-dot" style="margin-right: 0.5rem;"></i>Use My Current Location';
      }
    );
  });

  // =========================
  // SUBMIT REPORT - MySQL VERSION
  // =========================
  reportForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    // Get form values
    const indicator = document.getElementById("indicatorSelect").value;
    const description = document.getElementById("descriptionInput").value;
    const manualLocation = document.getElementById("locationInput").value;
    const imageFile = document.getElementById("imageInput").files[0];
    const latitude = document.getElementById("latitude").value;
    const longitude = document.getElementById("longitude").value;

    // Determine final location
    const finalLocation = manualLocation || (latitude && longitude ? `${latitude}, ${longitude}` : '');

    // Validate
    if (!indicator || !description || !finalLocation || !imageFile) {
      alert("Please complete all required fields.");
      return;
    }

    // Validate image size (max 5MB)
    if (imageFile.size > 5 * 1024 * 1024) {
      alert("Image size should be less than 5MB.");
      return;
    }

    // Create FormData object
    const formData = new FormData();
    formData.append('indicator', indicator);
    formData.append('description', description);
    formData.append('location', finalLocation);
    formData.append('latitude', latitude);
    formData.append('longitude', longitude);
    formData.append('image', imageFile);

    // Show loading state
    const submitBtn = reportForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';

    try {
      // FIXED: Correct path to includes folder
      const response = await fetch('includes/submit-report.php', {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (data.success) {
        alert("✅ Report submitted successfully! Thank you for your contribution.");
        
        // Reset form
        reportForm.reset();
        locationStatus.innerHTML = "";
        document.getElementById('latitude').value = '';
        document.getElementById('longitude').value = '';
        
        // Log for debugging
        console.log("Report ID:", data.report_id);
      } else {
        alert("❌ Error: " + data.message);
      }
    } catch (error) {
      console.error('Error:', error);
      alert("An error occurred. Please check your connection and try again.");
    } finally {
      // Restore button
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    }
  });

  // Check login status when page loads
  window.addEventListener('load', checkLoginStatus);
</script>

</body>
</html>