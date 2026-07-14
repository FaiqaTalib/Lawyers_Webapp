<?php 
include "header.php";
$conn = mysqli_connect("localhost", "root", "", "project1_db");
?>
    
<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
        <h1 class="mb-3 bread">Contact Us</h1>
        <p class="breadcrumbs">
          <span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> 
          <span>Contact <i class="ion-ios-arrow-forward"></i></span>
        </p>
      </div>
    </div>
  </div>
</section>
   	
<section class="ftco-section contact-section">
  <div class="container">
    <div class="row d-flex mb-5 contact-info">
      <div class="col-md-12 mb-4">
        <h2 class="h3">Contact Information</h2>
      </div>
      <div class="w-100"></div>
      <div class="col-md-3">
        <p><span>Address:</span> 198 West 21th Street, Suite 721 New York NY 10016</p>
      </div>
      <div class="col-md-3">
        <p><span>Phone:</span> <a href="tel://1234567920">+ 1235 2355 98</a></p>
      </div>
      <div class="col-md-3">
        <p><span>Email:</span> <a href="mailto:info@yoursite.com">info@yoursite.com</a></p>
      </div>
      <div class="col-md-3">
        <p><span>Website:</span> <a href="#">yoursite.com</a></p>
      </div>
    </div>

    <div class="row block-9 no-gutters">
      <!-- Contact Form -->
      <div class="col-lg-6 order-md-last d-flex">
        <form method="post" class="bg-light p-5 contact-form" onsubmit="return validateForm()">
          <div class="form-group">
            <input type="text" class="form-control" id="name" name="name" placeholder="Your Name">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" id="email" name="email" placeholder="Your Email">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject">
          </div>
          <div class="form-group">
            <textarea name="message" id="message" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
          </div>
          <div class="form-group">
            <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5" name="btn_add">
          </div>
        </form>
      </div>

      <!-- OpenStreetMap -->
      <div class="col-lg-6 d-flex">
        <div id="map" style="width:100%; height:400px;"></div>
      </div>
    </div>
  </div>
</section>

<!-- JS -->
<script src="js/jquery.min.js"></script>
<script src="js/jquery-migrate-3.0.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.easing.1.3.js"></script>
<script src="js/jquery.waypoints.min.js"></script>
<script src="js/jquery.stellar.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/aos.js"></script>
<script src="js/jquery.animateNumber.min.js"></script>
<script src="js/scrollax.min.js"></script>
<script src="js/main.js"></script>

<!-- Leaflet.js (OpenStreetMap) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
  function validateForm() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let subject = document.getElementById("subject").value.trim();
    let message = document.getElementById("message").value.trim();

    let textPattern = /^[A-Za-z\s]+$/;

    if (name === "" || !textPattern.test(name)) {
        alert("⚠ Name must contain only letters and spaces");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "" || !emailPattern.test(email)) {
        alert("⚠ Please enter a valid email address");
        return false;
    }

    if (subject === "" || !textPattern.test(subject)) {
        alert("⚠ Subject must contain only letters and spaces");
        return false;
    }

    if (message === "" || message.length < 10 || !textPattern.test(message)) {
        alert("⚠ Message must be at least 10 letters and contain only text");
        return false;
    }

    return true;
  }

  // ✅ OpenStreetMap initialize (Default Pakistan)
  var map = L.map('map').setView([30.3753, 69.3451], 6); // Center Pakistan

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
  }).addTo(map);

  var marker = L.marker([24.8607, 67.0011]).addTo(map) // Karachi marker
    .bindPopup('📍 Default Location: Karachi, Pakistan')
    .openPopup();

  // ✅ Detect user location
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(position) {
      var userLoc = [position.coords.latitude, position.coords.longitude];
      map.setView(userLoc, 12);
      marker.setLatLng(userLoc).bindPopup("📍 You are here!").openPopup();
    }, function() {
      alert("⚠ Location access denied. Showing Pakistan as default.");
    });
  }
</script>

<?php include "footer.php"; ?>

<?php
if (isset($_POST['btn_add'])) {
   $name = $_POST['name'];
   $email = $_POST['email'];
   $sub = $_POST['subject'];
   $mess = $_POST['message'];
   $insert = "INSERT INTO contact (name,email,subject,message) VALUES ('$name','$email','$sub','$mess')";
   $result = mysqli_query($conn, $insert);
   if ($result) {
      echo "<script>alert('✅ Your message has been sent successfully!');</script>";
   } else {
      echo "<script>alert('❌ Failed to send message. Try again.');</script>";
   }
}
?>
