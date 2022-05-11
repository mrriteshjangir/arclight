

<!-- banner -->
	<div class="banner1 white">
		<div class="container white">
			<div class="row">
				<div class="col-md-6 text-center">
					<p><i class="fa fa-map-marker orange" aria-hidden="true"></i> Plot No.91, Ganesh Nagar,
						Nandanvan,Nagpur-440009.</p>
				</div>
				<div class="col-md-6 text-center">
					<p><i class="fa fa-phone orange" aria-hidden="true"></i><a href="tel:+91-9511746078"> +91 9511746078
						</a> <i class="fa fa-phone orange" aria-hidden="true"></i><a href="tel:+91-8855039194"> +91
							8855039194</a></p>
				</div>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>
	<div class="banner2 jarallax sticky">
		<div class="header">
			<div class="container">
				<nav class="navbar navbar-default">
					<div class="navbar-header navbar-left">
						<button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
							data-target="#bs-example-navbar-collapse-1">
							<span class="sr-only">Toggle navigation</span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
						</button>
						<h1><a class="navbar-brand" href="index.php">ARCLIGHT<span class="text-center"
									style="display:block;font-size:12px;line-height: 1px">Let’s lights your
									life</span></a></h1>
					</div>
					<!-- Collect the nav links, forms, and other content for toggling -->
					<div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
						<nav class="cl-effect-13" id="cl-effect-13">
							<ul class="nav navbar-nav">
								<li><a <?php if ($thisPage=="index"){ echo "class='active'"; }?> href="index.php">Home</a></li>
								<li><a <?php if ($thisPage=="about"){ echo "class='active'";} ?> href="about.php">About Us</a></li>
								<li><a <?php if ($thisPage=="gallery"){ echo "class='active'"; }?> href="gallery.php">Gallery</a></li>
								<li><a <?php if ($thisPage=="contact"){ echo "class='active'"; }?> href="contact.php">Contact Us</a></li>
							</ul>
							<div class="w3_agile_login">
								<div class="cd-main-header">
									<a class="cd-search-trigger" href="#cd-search"> <span></span></a>
									<!-- cd-header-buttons -->
								</div>
								<div id="cd-search" class="cd-search">
									<form action="#" method="post">
										<input name="Search" type="search" placeholder="Search...">
									</form>
								</div>
							</div>
							<div class="clearfix"> </div>
						</nav>
					</div>
				</nav>
			</div>
		</div>
		<div id="myCarousel" class="carousel slide" data-ride="carousel">
			<!-- Indicators -->
			<ol class="carousel-indicators">
				<li data-target="#myCarousel" data-slide-to="0" class="active"></li>
				<li data-target="#myCarousel" data-slide-to="1"></li>
				<li data-target="#myCarousel" data-slide-to="2"></li>
			</ol>

			<!-- Wrapper for slides -->
			<div class="carousel-inner">
				<div class="item active slide2">
					<img src="images/banner/1.jpg" class="img" alt="Tranformers" style="height:100%;width:100%;">
					
				</div>

				<div class="item slide2">
					<img src="images/banner/2.jpg" class="img" alt="Solar Panels" style="height: 100%;width:100%">
					
				</div>

				<div class="item slide2">
					<img src="images/banner/3.jpg" class="img" alt="Highly Secure MCB" style="height:100%;width:100%">
					
				</div>

			</div>

			<!-- Left and right controls -->
			<a class="left carousel-control" href="#myCarousel" data-slide="prev">
				<span class="glyphicon glyphicon-chevron-left"></span>
				<span class="sr-only">Previous</span>
			</a>
			<a class="right carousel-control" href="#myCarousel" data-slide="next">
				<span class="glyphicon glyphicon-chevron-right"></span>
				<span class="sr-only">Next</span>
			</a>
		</div>
	</div>
	<!-- //banner -->