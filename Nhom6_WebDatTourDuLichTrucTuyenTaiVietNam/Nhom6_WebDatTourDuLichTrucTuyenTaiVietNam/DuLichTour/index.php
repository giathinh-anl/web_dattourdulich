<?php
session_start();
require_once('includes/config.php');

if (isset($_POST['signin'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "SELECT id_email, matkhau FROM nguoidung WHERE id_email=:email AND matkhau=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        $_SESSION['login'] = $email;
        $_SESSION['mng'] = "Đăng nhập thành công!";
        session_write_close();
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['mng'] = "Sai email hoặc mật khẩu!";
        session_write_close();
        header("Location: signin.php");
        exit();
    }
}
?>

<?php include('includes/thongke.php') ?>
<!DOCTYPE HTML>
<html>
<head>
	<title>HU2NT TOUR</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link href="https://fonts.googleapis.com/css?family=Lato:300,300i,400,400i,700,700i,900,900i%7CMerriweather:300,300i,400,400i,700,700i,900,900i" rel="stylesheet">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style1.css">
	<link rel="stylesheet" id="cpswitch" href="css/green.css">
	<link rel="stylesheet" href="css/responsive.css">
	<link rel="stylesheet" href="css/owl.carousel.css">
	<link rel="stylesheet" href="css/owl.theme.css">
	<link rel="stylesheet" href="css/flexslider.css" type="text/css" />
	<link rel="stylesheet" href="css/datepicker.css">
	<link rel="stylesheet" href="css/magnific-popup.css">
	<script type="applijewelleryion/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
	<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
	<link href="css/style.css" rel='stylesheet' type='text/css' />
	<link href='//fonts.googleapis.com/css?family=Open+Sans:400,700,600' rel='stylesheet' type='text/css'>
	<link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700,300' rel='stylesheet' type='text/css'>
	<link href='//fonts.googleapis.com/css?family=Oswald' rel='stylesheet' type='text/css'>
	<link href="css/font-awesome.css" rel="stylesheet">

	<script src="js/bootstrap.min.js"></script>

	<link href="css/animate.css" rel="stylesheet" type="text/css" media="all">
	<script src="js/wow.min.js"></script>
	<script>
		new WOW().init();
	</script>

</head>
<body>
	<?php include('includes/header.php');?>

	<?php
	if (isset($_SESSION['mng'])) {
    echo '<script>alert("'.$_SESSION['mng'].'");</script>';
    unset($_SESSION['mng']);
	} ?>

	<section class="flexslider-container" id="flexslider-container-1">

		<div class="flexslider slider" id="slider-1">
			<ul class="slides">


			<li class="item-2" style="background: linear-gradient(rgba(0,0,0,0.3),rgba(0,0,0,0.3)),url(images/nen.webp) 100% 0%;
			background-size:cover;
			height:100%;">
			<div class=" meta">         
				<div class="container">
					<h2>Tour</h2>
					<h1>Việt Nam</h1>
				</div>
			</div>
		</li>

	</ul>
</div>

<div class="search-tabs" id="search-tabs-1">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">

				<div class="tab-content">

					<div id="tour" class="tab-pane in active">
						<form action="search.php" method="get" name="timkiem">
							<div class="row">

								<div class="col-xs-12 col-sm-12 col-md-5 col-lg-4">
									<div class="row">

										<div class="col-xs-12 col-sm-6 col-md-6">
											<label>Nơi xuất phát</label>
											<div class="form-group left-icon">
												<input type="text" class="form-control" placeholder="Nơi xuất phát" name="search" >
												<i class="fa fa-map-marker"></i>
											</div>
										</div>

										<div class="col-xs-12 col-sm-6 col-md-6">
											<label>Điểm đến:</label>
											<div class="form-group left-icon">
												<input type="text" class="form-control" placeholder="Điểm đến" name="search1" >
												<i class="fa fa-map-marker"></i>
											</div>
										</div>

									</div>                      
								</div>

								<div class="col-xs-12 col-sm-12 col-md-5 col-lg-4">
									<div class="row">

										<div class="col-xs-6 col-sm-6 col-md-6">
											<label>Khởi hành:</label>
											<div class="form-group left-icon">
												<input type="date" class="form-control dpd1" placeholder="Ngày đi" name="search2">
												<i class="fa fa-calendar"></i>
											</div>
										</div>

										<div class="col-xs-6 col-sm-6 col-md-6">
											<label>Kết thúc:</label>
											<div class="form-group left-icon">
												<input type="date" class="form-control dpd2" placeholder="Ngày về" name="search3">
												<i class="fa fa-calendar"></i>
											</div>
										</div>

									</div>                    
								</div>

								<div class="col-xs-12 col-sm-12 col-md-2 col-lg-2">
									<label>Tên tour:</label>
									<div class="form-group left-icon">
										<input type="text" class="form-control" placeholder="Tên tour" name="search4">
										<i class="fa fa-suitcase "></i>
									</div>
								</div>

								<div class="col-xs-12 col-sm-12 col-md-12 col-lg-2 search-btn">
									<button name="submit" class="btn btn-orange" style="margin-bottom: -65px;">Tìm kiếm</button>
								</div>

							</div>
						</form>
					</div>

				</div>
			</div>
		</div>
	</div>
</div>

</section>

<br/><br/><br/><br/>	<br/><br/>	


</div>
</div>

<!--=============== TOUR OFFERS ===============-->
<section id="tour-offers" class="section-padding">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<div class="page-heading">
					<h2>TOUR Mới Nhất</h2>
					<hr class="heading-line" />
				</div>
				<div class="owl-carousel owl-theme owl-custom-arrow" id="owl-tour-offers">
					<?php $sql = "SELECT * from goidulich order by rand()";
					$query = $dbh->prepare($sql);
					$query->execute();
					$results=$query->fetchAll(PDO::FETCH_OBJ);
					$cnt=1;
					if($query->rowCount() > 0)
					{
						foreach($results as $result)
							{	?>
								<div class="item">
									<div class="main-block tour-block">
										<div class="main-img">
											<a href="tour-detail.php?pkgid=<?php echo htmlentities($result->id_goi);?>">
												<img src="images/tour/<?php echo htmlentities($result->hinhanh);?>" class="img-responsive" alt="tour-img" style="width: 360px; height: 240px;"/>
											</a>
										</div>
										<div class="offer-price-2">
											<ul class="list-unstyled">
												<li class="price"><?php echo number_format($result->giagoi);?> VNĐ<h4 style="float: right; margin-left: -160px; margin-right: 40px;"></h4><a href="tour-detail.php?pkgid=<?php echo htmlentities($result->id_goi);?>" ><span class="arrow"><i class="fa fa-angle-right"></i></span></a></li>
											</ul>
										</div>
										<div class="main-info tour-info">
											<div class="main-title tour-title" style="height: 200;">
												<a style="font-size: 15px;" href="tour-detail.php?pkgid=<?php echo htmlentities($result->id_goi);?>"> <?php echo htmlentities($result->tengoi);?></a>
												<p><?php echo htmlentities($result->vitri);?></p>
												
												<p style="font-size: 13px; color: #444;">
        										<?php echo htmlentities($result->chitietgoi); ?></p>

												<div class="rating">
													<span><i class="fa fa-star orange"></i></span>
													<span><i class="fa fa-star orange"></i></span>
													<span><i class="fa fa-star orange"></i></span>
													<span><i class="fa fa-star orange"></i></span>
													<span><i class="fa fa-star grey"></i></span>
												</div>
											</div>
										</div>
									</div>
								</div>
							<?php }} ?>
						</div>

						<div class="view-all text-center">
							<a href="tour-list.php" class="btn btn-orange">Xem thêm</a>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--=============== features  ===============-->
		<section id="best-features" class="banner-padding black-features">
			<div class="container">
				<div class="row">
					<div class="col-sm-6 col-md-3">
						<div class="b-feature-block">
							<span><i class="fa fa-dollar"></i></span>
							<h3>Giả cả hợp lý</h3>
						</div>
					</div>
					<div class="col-sm-6 col-md-3">
						<div class="b-feature-block">
							<span><i class="fa fa-lock"></i></span>
							<h3>An toàn và bảo mật</h3>
						</div>
					</div>
					<div class="col-sm-6 col-md-3">
						<div class="b-feature-block">
							<span><i class="fa fa-thumbs-up"></i></span>
							<h3>Đảm bảo chất lượng</h3>
						</div>
					</div>
					<div class="col-sm-6 col-md-3">
						<div class="b-feature-block">
							<span><i class="fa fa-bars"></i></span>
							<h3>Nhiều lựa chọn</h3>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section id="latest-blog" class="section-padding">
				<div class="container">
					<div class="row">
						<div class="col-sm-12">
							<div class="page-heading">
								<h2>BLOG mới nhất</h2>
								<hr class="heading-line" />
							</div>

							<div class="row">
								<?php $sql = "SELECT * from blog order by rand() limit 4";
								$query = $dbh->prepare($sql);
								$query->execute();
								$results=$query->fetchAll(PDO::FETCH_OBJ);
								$cnt=1;
								if($query->rowCount() > 0)
								{
									foreach($results as $result)
										{	?>
											<div class="col-sm-6 col-md-3">
												<div class="main-block latest-block">
													<div class="main-img latest-img" style="width: 262px; 
													height: 210px;">
													<a href="blog-detail.php?pkgid=<?php echo htmlentities($result->id_blog);?>">
														<img src="images/blog/<?php echo htmlentities($result->hinhanh);?>" style="width: 262px; 
														height: 210px;"/>
													</a>
												</div>

												<div class="latest-info" style="    padding: 20px 20px;">
													<ul class="list-unstyled" >
														<li><span ><i class="fa fa-calendar-minus-o"></i></span><?php echo htmlentities($result->ngaydang);?><span class="author" style="float: left;
														margin-right: -135px;"></br> Tác giả: <a href="#" ><?php echo htmlentities($result->nguoiviet);?></a></span></li>
													</ul>
												</div>

												<div class="main-info latest-desc" style="
												height: 215px;
												">
												<div class="row">
													<div class="col-xs-10 col-sm-10 main-title">
														<a style="font-size: 15px;" href="blog-detail.php?pkgid=<?php echo htmlentities($result->id_blog);?>"><?php echo htmlentities($result->chude);?></a>
														<p style="text-overflow:ellipsis; height: 100px; width:230px; overflow: auto;" ><?php echo htmlentities($result->tomtat);?></p>
													</div>
												</div>

												<span class="arrow"><a href="blog-detail.php?pkgid=<?php echo htmlentities($result->id_blog);?>"><i class="fa fa-angle-right"></i></a></span>
											</div>
										</div>
									</div>
								<?php }} ?>
							</div>

							<div class="view-all text-center">
								<a href="blog-list.php" class="btn btn-orange">Xem thêm</a>
							</div>
						</div>
					</div>
				</div>
			</section>


		<script>
			$(document).ready(function(){
				$('.online-support').hide();
				$('.support-icon-right h3').click(function(e){
					e.stopPropagation();
					$('.online-support').slideToggle();
				});
				$('.online-support').click(function(e){
					e.stopPropagation();
				});
				$(document).click(function(){
					$('.online-support').slideUp();
				});
			});
		</script>

		<span style="font-size: 14px; color: rgb(87, 87, 87); font-family: ProximaNovaSemiBold, 'Helvetica Neue', Helvetica, Arial, sans-serif; line-height: 30px;"></span>



		<style>
			.support-icon-right {
				background: #F0F3EF;
				position: fixed;
				right: 0;
				bottom: 0;
				z-index: 9;
				overflow: hidden;
				width: 250px;
				color: #fff!important;
				-webkit-transition: all 0.3s;
				-moz-transition: all 0.3s;
				-ms-transition: all 0.3s;
				-o-transition: all 0.3s;
				transition: all 0.3s;
			}

			.support-icon-right h3 {
				text-transform: uppercase;
				font-weight: bold;
				font-size: 13px!important;
				font-family: Arial;
				color: #fff!important;
				margin: 0!important;
				background-color: #5CB85C;
				cursor: pointer;
			}

			.support-icon-right i {
				background-color: #D9534F;
				padding: 15px 15px 12px 15px;
				margin-right: 15px;
			}
			.online-support {
				display: none;
			}
			a.btn:link, a.btn:visited
			{
				color:white;
				text-decoration:none;
			}

			a.btn:hover
			{
				color:white;
				font-weight:bold;
				background: #9999ff;
			}

			a.btn:active
			{
				background:yellow;
			}


			.search-tabs .tab-content .tab-pane .btn:link, .search-tabs .tab-content .tab-pane .btn:visited
			{
				color:white;
				text-decoration:none;
			}

			.search-tabs .tab-content .tab-pane .btn:hover
			{
				color:white;
				font-weight:bold;
				background: #9999ff;
			}

			.search-tabs .tab-content .tab-pane .btn:active
			{
				background:yellow;
			}

			.search-tabs .tab-content .tab-pane .btn:link, a.btn:visited
			{
				color:white;
				text-decoration:none;
			}

			.search-tabs .tab-content .tab-pane .btn:hover
			{
				color:white;
				font-weight:bold;
				background: #9999ff;
			}

			a.btn:active
			{
				background:yellow;
			}

		</style>
			<?php include('includes/footer.php');?>

			<?php include('includes/signup.php');?>			

			<?php include('includes/signin.php');?>			

			<?php include('includes/write-us.php');?>			
		</body>
		
		<script src="js/jquery.min.js"></script>
		<script src="js/jquery.magnific-popup.min.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/jquery.flexslider.js"></script>
		<script src="js/bootstrap-datepicker.js"></script>
		<script src="js/owl.carousel.min.js"></script>
		<script src="js/custom-navigation.js"></script>
		<script src="js/custom-flex.js"></script>
		<script src="js/custom-owl.js"></script>
		<script src="js/custom-date-picker.js"></script>
		<script src="js/custom-video.js"></script>
		</html>

		<style type="text/css">
			.view-all {
				margin-top: 0px;}
				.section-padding {
					padding-top: 30px;
					padding-bottom: 80px;
				}
				.clearfix{
					margin-bottom: 15px;
				}
			</style>