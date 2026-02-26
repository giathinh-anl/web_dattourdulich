<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(!isset($_SESSION['login'])){
    header("Location: index.php");
    exit();
}
?>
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
	<style>
		@keyframes bounceIn {
			0% { transform: scale(0.3); opacity: 0; }
			50% { transform: scale(1.05); }
			70% { transform: scale(0.9); }
			100% { transform: scale(1); opacity: 1; }
		}
	</style>

</head>
<body>
<?php include('includes/header.php');?>
<div class="banner-1 ">
	<div class="container">
	</div>
</div>
<div class="contact" style="height: 400px; padding: 50px 0; display: flex; justify-content: center; align-items: center;">
	<div class="container" style="text-align: center; width: 100%;">
		<div style="max-width: 600px; margin: 0 auto;">
			<div class="con-top animated wow fadeInUp animated" data-wow-duration="1200ms" data-wow-delay="500ms" style="visibility: visible; animation-duration: 1200ms; animation-delay: 500ms; animation-name: fadeInUp; text-align: center;" >	
				<div class="alert alert-success" role="alert" style="font-size: 20px; padding: 30px; border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); background: rgba(255,255,255,0.95); border: 2px solid #28a745; animation: bounceIn 1s; display: inline-block; width: 100%;">
					<i class="fa fa-check-circle" style="font-size: 36px; color: #28a745; margin-bottom: 15px;"></i><br>
					<strong>Thành công!</strong><br>
					<?php 
						echo htmlentities($_SESSION['msg']); 
						unset($_SESSION['msg']);
					?><br><br>
					<button type="button" onclick="window.location.href='index.php'" class="btn btn-primary" style="background: #007BFF; border: none; border-radius: 25px; padding: 10px 30px; font-size: 16px; font-weight: bold; color: white; transition: background 0.3s;" onmouseover="this.style.background='#0056b3'" onmouseout="this.style.background='#007BFF'">Xác nhận</button>
				</div>
			</div>
		
			<div class="clearfix"></div>
	</div>
</div>
</div>

<?php include('includes/footer.php');?>
<?php include('includes/signup.php');?>	
<?php include('includes/signin.php');?>	
<?php include('includes/write-us.php');?>	
<script>
    setTimeout(function(){
        window.location.href = "index.php";
    }, 5000); 
</script>
</body>
</html>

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