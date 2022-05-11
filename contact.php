<?php $thisPage="contact"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>Archlight | Contact Us</title>
	<?php include 'include/head.php';?>
</head>

<body>
	<!-- banner -->
	<?php include 'include/header.php';?>
	<!-- //banner -->
	<!-- mail -->
	<div class="container">
		<div class="row">
			<h3 class="wthree_head">Contact Us</h3>
			<p class="agileits_w3layouts_para w3_agile_para">Feel free to contact us! We are always happy to help.</p>

			<div class="col-md-4">
				<div class="text-center">
					<i class="fa fa-map-marker"></i>
					<h3>Address</h3>
					<address>Arclight engineering Pvt. Ltd.<br>
						91, Ganesh Nagar, Nandanvan,<br>
						Nagpur – 440009 (Maharashtra, India).
					</address>
				</div>
			</div>

			<div class="col-md-4">
				<div class="text-center">
					<i class="fa fa-phone" aria-hidden="true"></i>
					<h3>Mobile Number</h3>
					<p>Support:<a href="tel:+91-9511746078">+91-9511746078</a></p>
					<p>Sales:<a href="tel:+91-8855039194">+91-8855039194</a></p>
				</div>
			</div>

			<div class="col-md-4">
				<div class="text-center">
					<i class="fa fa-envelope" aria-hidden="true"></i>
					<h3>Email</h3>
					<p><a href="mailto:info@arclightengineering.com">info@arclightengineering.com</a></p>
					<p><a href="mailto:arclightengg@gmail.com">arclightengg@gmail.com</a></p>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<h3 class="wthree_head">On Map</h3>
		<iframe
			src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3721.4163977597864!2d79.11471531440914!3d21.135820989491776!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4c74559f93a75%3A0x98069a3fbc53792b!2sArclight %20engineering%20PVT.%20LTD.!5e0!3m2!1sen!2sin!4v1567142284420!5m2!1sen!2sin"
			width="100%" height="250" frameborder="1px" style="border:3px solid orangered;border-radius: 10px"
			allowfullscreen=""></iframe>
	</div>


	<div class="banner-bottom">
		<div class="container">
			<h3 class="wthree_head">get in touch with us</h3>
			<p class="agileits_w3layouts_para w3_agile_para" style="margin-bottom: 20px">Our team will respose you soon
				!</p>
			<form>
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<input type="text" class="form-control" id="exampleFormControlInput1"
								placeholder="Your Name">
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<input type="text" class="form-control" id="exampleFormControlInput1"
								placeholder="Email address">
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Subject">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<textarea type="text" placeholder="Type message here" class="form-control"
							id="exampleFormControlTextarea1" rows="5"></textarea>
					</div>
				</div>
				<div class="row text-center" style="margin-top: 2%">
					<div class="col-md-12">
						<button type="submit"  class="btn btn-primary">Submit</button>
					</div>
				</div>

			</form>
		</div>
	</div>
	<!-- //mail -->
	<!-- map -->
	
	<script type="text/javascript">
		// When the window has finished loading create our google map below
		google.maps.event.addDomListener(window, 'load', init);

		function init() {
			// Basic options for a simple Google Map
			// For more options see: https://developers.google.com/maps/documentation/javascript/reference#MapOptions
			var mapOptions = {
				// How zoomed in you want the map to start at (always required)
				zoom: 11,

				// The latitude and longitude to center the map (always required)
				center: new google.maps.LatLng(40.6700, -73.9400), // New York

				// How you would like to style the map. 
				// This is where you would paste any style found on Snazzy Maps.
				styles: [{ "featureType": "administrative", "elementType": "labels.text.fill", "stylers": [{ "color": "#444444" }] }, { "featureType": "administrative.neighborhood", "elementType": "labels.text", "stylers": [{ "visibility": "off" }] }, { "featureType": "administrative.neighborhood", "elementType": "labels.icon", "stylers": [{ "visibility": "on" }] }, { "featureType": "landscape", "elementType": "all", "stylers": [{ "color": "#f2f2f2" }] }, { "featureType": "poi", "elementType": "all", "stylers": [{ "visibility": "off" }] }, { "featureType": "poi.attraction", "elementType": "labels", "stylers": [{ "visibility": "on" }] }, { "featureType": "poi.attraction", "elementType": "labels.text", "stylers": [{ "visibility": "on" }] }, { "featureType": "poi.attraction", "elementType": "labels.icon", "stylers": [{ "visibility": "on" }] }, { "featureType": "poi.business", "elementType": "all", "stylers": [{ "visibility": "simplified" }] }, { "featureType": "poi.business", "elementType": "labels.text", "stylers": [{ "visibility": "on" }] }, { "featureType": "poi.business", "elementType": "labels.icon", "stylers": [{ "visibility": "on" }, { "weight": "1.10" }] }, { "featureType": "poi.government", "elementType": "labels", "stylers": [{ "visibility": "on" }] }, { "featureType": "poi.park", "elementType": "geometry", "stylers": [{ "visibility": "on" }] }, { "featureType": "poi.park", "elementType": "labels.text", "stylers": [{ "visibility": "simplified" }] }, { "featureType": "road", "elementType": "all", "stylers": [{ "saturation": -100 }, { "lightness": 45 }] }, { "featureType": "road.highway", "elementType": "all", "stylers": [{ "visibility": "simplified" }] }, { "featureType": "road.arterial", "elementType": "labels.text", "stylers": [{ "visibility": "on" }] }, { "featureType": "road.arterial", "elementType": "labels.icon", "stylers": [{ "visibility": "off" }] }, { "featureType": "road.local", "elementType": "labels.text", "stylers": [{ "visibility": "off" }] }, { "featureType": "transit", "elementType": "all", "stylers": [{ "visibility": "off" }] }, { "featureType": "water", "elementType": "all", "stylers": [{ "color": "#91bde7" }, { "visibility": "on" }] }]
			};

			// Get the HTML DOM element that will contain your map 
			// We are using a div with id="map" seen below in the <body>
			var mapElement = document.getElementById('map');

			// Create the Google Map using our element and options defined above
			var map = new google.maps.Map(mapElement, mapOptions);

			// Let's also add a marker while we're at it
			var marker = new google.maps.Marker({
				position: new google.maps.LatLng(40.6700, -73.9400),
				map: map,
				title: 'Snazzy!'
			});
		}
	</script>
	<!-- //map -->
	<script src="js/classie.js"></script>
	<script>
		(function () {
			// trim polyfill : https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/String/Trim
			if (!String.prototype.trim) {
				(function () {
					// Make sure we trim BOM and NBSP
					var rtrim = /^[\s\uFEFF\xA0]+|[\s\uFEFF\xA0]+$/g;
					String.prototype.trim = function () {
						return this.replace(rtrim, '');
					};
				})();
			}

			[].slice.call(document.querySelectorAll('input.input__field')).forEach(function (inputEl) {
				// in case the input is already filled..
				if (inputEl.value.trim() !== '') {
					classie.add(inputEl.parentNode, 'input--filled');
				}

				// events:
				inputEl.addEventListener('focus', onInputFocus);
				inputEl.addEventListener('blur', onInputBlur);
			});

			function onInputFocus(ev) {
				classie.add(ev.target.parentNode, 'input--filled');
			}

			function onInputBlur(ev) {
				if (ev.target.value.trim() === '') {
					classie.remove(ev.target.parentNode, 'input--filled');
				}
			}
		})();
	</script>

	<!-- footer -->
	<?php include 'include/footer.php';?>
</body>

</html>