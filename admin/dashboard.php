<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
$_SESSION['alogin'] = 'admin';
include('includes/config.php');
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Quản trị Tour du lịch</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- CSS -->
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="css/morris.css" type="text/css"/>
<link href="css/font-awesome.css" rel="stylesheet"> 
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css">
<link rel="stylesheet" type="text/css" href="css/table-style.css" />
<link rel="stylesheet" type="text/css" href="css/basictable.css" />
<!-- Fonts -->
<link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css'/>
<link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>

<style>
    .dashboard-container {
        display: flex;
        min-height: 100vh;
        background-color: #f5f5f5;
    }
    .main-content {
        flex: 1;
        padding: 20px;
        margin-left: 250px; /* Match sidebar width */
    }
    .errorWrap, .succWrap {
        padding: 10px;
        margin: 0 0 20px 0;
        background: #fff;
        -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    }
    .errorWrap {
        border-left: 4px solid #dd3d36;
    }
    .succWrap{
        border-left: 4px solid #5cb85c;
    }
</style>
</head>
<body>
<div class="dashboard-container">
    <?php include('includes/sidebarmenu.php'); ?>
    
    <div class="main-content">
        <?php include('includes/header.php'); ?>
        <?php include('includes/main.php'); ?>
    </div>
</div>

<!-- JS -->
<script src="<?php echo BASE_URL; ?>js/jquery-2.1.4.min.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/raphael-min.js"></script>
<script src="js/morris.js"></script>
<script src="js/Chart.js"></script>
</body>
</html>