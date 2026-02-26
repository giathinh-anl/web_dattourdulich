<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (!isset($_SESSION['login']) || !isset($_GET['bkid'])) {
    header('location:index.php');
    exit();
}

$bkid = intval($_GET['bkid']);
$useremail = $_SESSION['login'];

$sql = "SELECT hoadon.id_hoadon, hoadon.tongtien, goidulich.tengoi 
        FROM hoadon 
        JOIN goidulich ON hoadon.id_goi = goidulich.id_goi 
        WHERE hoadon.id_hoadon = :bkid AND hoadon.email_nguoidung = :useremail";
$query = $dbh->prepare($sql);
$query->bindParam(':bkid', $bkid, PDO::PARAM_INT);
$query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);

if (!$result) {
    header('location:booking.php');
    exit();
}

if (isset($_POST['confirm_bank'])) {

    $sql_update = "UPDATE hoadon
                   SET payment_status = 'paid',
                       trangthai = 1,
                       ngaycapnhat = NOW()
                   WHERE id_hoadon = :bkid
                     AND email_nguoidung = :useremail";

    $query_update = $dbh->prepare($sql_update);
    $query_update->bindParam(':bkid', $bkid, PDO::PARAM_INT);
    $query_update->bindParam(':useremail', $useremail, PDO::PARAM_STR);
    $query_update->execute();

    $_SESSION['payment_success'] = "Thanh toán thành công. Đơn đã được xác nhận.";
    header('location:booking.php');
    exit();
}

?>

<html lang="en">
<head>
    <title>Thanh toán chuyển khoản</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="icon" href="images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,300i,400,400i,700,700i,900,900i%7CMerriweather:300,300i,400,400i,700,700i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" id="cpswitch" href="css/green.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <?php include('includes/header.php'); ?>

    <section class="page-cover dashboard">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="page-title">Thanh toán chuyển khoản</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php">Trang chủ</a></li>
                        <li><a href="booking.php">Đặt tour</a></li>
                        <li class="active">Thanh toán</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="innerpage-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-sm-offset-3">
                    <h2>Thanh toán đặt cọc cho tour: <?php echo htmlentities($result->tengoi); ?></h2>
                    <p>Mã hóa đơn: BKG-0<?php echo $result->id_hoadon; ?></p>
                    <p>Tổng tiền: <?php echo number_format($result->tongtien); ?> VND</p>
                    <p>Số tiền đặt cọc (50%): <?php echo number_format($result->tongtien * 0.5); ?> VND</p>

                    <div class="payment-notice">
                        <p><strong>Thông tin chuyển khoản:</strong><br>
                           Ngân hàng: VP Bank<br>
                           Số tài khoản: 99966066888<br>
                           Chủ tài khoản: Nguyễn Văn A<br>
                           Nội dung: Đặt cọc tour BKG-0<?php echo $result->id_hoadon; ?></p>
                    </div>

                    <form method="post">
                        <div class="form-group">
                            <p>Vui lòng chuyển khoản đúng số tiền và nội dung, sau đó nhấn nút bên dưới để xác nhận.</p>
                        </div>
                        <button type="submit" name="confirm_bank" class="btn btn-block btn-orange">Xác nhận đã chuyển khoản</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include('includes/footer.php'); ?>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/custom-navigation.js"></script>
</body>
</html>