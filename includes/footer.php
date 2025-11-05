<!-- footer.php -->
<footer class="ftco-footer ftco-bg-dark ftco-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-md">
        <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2">Vacation Rental</h2>
          <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
          <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
            <li class="ftco-animate"><a href="#"><span class="fa fa-twitter"></span></a></li>
            <li class="ftco-animate"><a href="#"><span class="fa fa-facebook"></span></a></li>
            <li class="ftco-animate"><a href="#"><span class="fa fa-instagram"></span></a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
        <div class="ftco-footer-widget mb-4 ml-md-4">
          <h2 class="ftco-heading-2">Services</h2>
          <ul class="list-unstyled">
            <li><a href="#"><span class="fa fa-chevron-right mr-2"></span>Map Direction</a></li>
            <li><a href="#"><span class="fa fa-chevron-right mr-2"></span>Accomodation Services</a></li>
            <li><a href="#"><span class="fa fa-chevron-right mr-2"></span>Great Experience</a></li>
            <li><a href="#"><span class="fa fa-chevron-right mr-2"></span>Perfect central location</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
        <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2">Tag cloud</h2>
          <ul class="list-unstyled tag-cloud m-0 p-0">
            <li><a href="#" class="tag-cloud-link">apartment</a></li>
            <li><a href="#" class="tag-cloud-link">home</a></li>
            <li><a href="#" class="tag-cloud-link">vacation</a></li>
            <li><a href="#" class="tag-cloud-link">rental</a></li>
            <li><a href="#" class="tag-cloud-link">rent</a></li>
            <li><a href="#" class="tag-cloud-link">house</a></li>
            <li><a href="#" class="tag-cloud-link">place</a></li>
            <li><a href="#" class="tag-cloud-link">drinks</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
        <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2">Subcribe</h2>
          <form action="#" class="subscribe-form">
            <div class="form-group">
              <input type="text" class="form-control mb-2 text-center" placeholder="Enter email address">
              <input type="submit" value="Submit" class="form-control submit px-3">
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12 text-center">
        <p>
          Copyright &copy;2025 All rights reserved | This template is made with <i class="fa fa-heart" aria-hidden="true"></i> by Colorlib.com
        </p>
        <p>Terms | Privacy | Compliances</p>
      </div>
    </div>
  </div>
</footer>

<!-- JS Scripts -->
<script src="<?php echo APPURL; ?>/js/jquery.min.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery-migrate-3.0.1.min.js"></script>
<script src="<?php echo APPURL; ?>/js/popper.min.js"></script>
<script src="<?php echo APPURL; ?>/js/bootstrap.min.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.easing.1.3.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.waypoints.min.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.stellar.min.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.animateNumber.min.js"></script>
<script src="<?php echo APPURL; ?>/js/bootstrap-datepicker.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.timepicker.min.js"></script>
<script src="<?php echo APPURL; ?>/js/owl.carousel.min.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.magnific-popup.min.js"></script>
<script src="<?php echo APPURL; ?>/js/scrollax.min.js"></script>

<!-- ✅ Google Maps (tu nueva API Key activa) -->
<script async
  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBPCRKF7hNCjhp224mAswuKbMDHIBVqHtA&callback=initMap">
</script>

<!-- Script del mapa -->
<script>
  function initMap() {
    const mapElement = document.getElementById("map");
    if (mapElement) {
      const map = new google.maps.Map(mapElement, {
        center: { lat: 40.7128, lng: -74.0060 }, // Nueva York (puedes cambiarlo)
        zoom: 12,
      });

      new google.maps.Marker({
        position: { lat: 40.7128, lng: -74.0060 },
        map,
        title: "Vacation Rental",
      });
    }
  }
</script>

<script src="<?php echo APPURL; ?>/js/google-map.js"></script>
<script src="<?php echo APPURL; ?>/js/main.js"></script>
</body>
</html>
