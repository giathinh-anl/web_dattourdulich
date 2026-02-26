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
    $sql_update = "UPDATE hoadon SET payment_status = 'deposited' WHERE id_hoadon = :bkid";
    $query_update = $dbh->prepare($sql_update);
    $query_update->bindParam(':bkid', $bkid, PDO::PARAM_INT);
    $query_update->execute();
    
    $_SESSION['payment_success'] = "Xác nhận chuyển khoản thành công cho hóa đơn BKG-0$bkid. Vui lòng chờ xác nhận từ hệ thống.";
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

    <section class="innerpage-wrapper" style="padding: 50px 0; background: linear-gradient(135deg, #f5f7fa, #c3cfe2); min-height: 80vh;">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-8 col-sm-offset-2">
                    <div class="payment-card" style="background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 50px; text-align: center; animation: fadeInUp 1s ease-in;">
                        <div style="margin-bottom: 30px;">
                            <i class="fa fa-credit-card" style="font-size: 50px; color: #007BFF; margin-bottom: 10px;"></i>
                            <h2 style="color: #007BFF; margin-bottom: 10px; font-weight: bold;">Thanh toán chuyển khoản</h2>
                            <p style="color: #6c757d; font-size: 16px;">Hoàn tất đặt tour của bạn một cách an toàn</p>
                        </div>
                        
                        <h3 style="color: #333; margin-bottom: 30px; font-weight: 600;"><i class="fa fa-map-marker" style="color: #28a745;"></i> Tour: <?php echo htmlentities($result->tengoi); ?></h3>
                        
                        <div class="payment-details" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); padding: 25px; border-radius: 15px; margin-bottom: 30px; border-left: 5px solid #007BFF;">
                            <h4 style="color: #495057; margin-bottom: 15px;"><i class="fa fa-info-circle"></i> Chi tiết thanh toán</h4>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p style="font-size: 14px; margin: 5px 0;"><strong><i class="fa fa-hashtag"></i> Mã hóa đơn:</strong><br>BKG-0<?php echo $result->id_hoadon; ?></p>
                                </div>
                                <div class="col-sm-4">
                                    <p style="font-size: 14px; margin: 5px 0;"><strong><i class="fa fa-money"></i> Tổng tiền:</strong><br><?php echo number_format($result->tongtien); ?> VND</p>
                                </div>
                                <div class="col-sm-4">
                                    <p style="font-size: 14px; margin: 5px 0;"><strong><i class="fa fa-percent"></i> Đặt cọc (50%):</strong><br><?php echo number_format($result->tongtien * 0.5); ?> VND</p>
                                </div>
                            </div>
                        </div>

                        <div class="payment-notice" style="background: linear-gradient(135deg, #e9ecef, #dee2e6); padding: 30px; border-radius: 15px; margin-bottom: 30px; border-left: 5px solid #28a745;">
                            <h4 style="color: #495057; margin-bottom: 20px;"><i class="fa fa-university"></i> Thông tin chuyển khoản</h4>
                            <div class="row">
                                <div class="col-sm-6">
                                    <p style="font-size: 14px; line-height: 1.8; margin: 5px 0;">
                                       <strong><i class="fa fa-bank"></i> Ngân hàng:</strong> VP Bank<br>
                                       <strong><i class="fa fa-credit-card"></i> Số tài khoản:</strong> 99966066888<br>
                                       <strong><i class="fa fa-user"></i> Chủ tài khoản:</strong> Nguyễn Văn A<br>
                                       <strong><i class="fa fa-comment"></i> Nội dung:</strong> Đặt cọc tour BKG-0<?php echo $result->id_hoadon; ?>
                                    </p>
                                </div>
                                <div class="col-sm-6 text-center">
                                    <img src="images/qr.jpg" alt="QR Code" style="width: 150px; height: 150px; border: 3px solid #007BFF; border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                    <p style="font-size: 12px; color: #6c757d; margin-top: 10px;">Quét mã QR để chuyển khoản nhanh</p>
                                </div>
                            </div>
                        </div>

                        <form method="post">
                            <div class="form-group">
                                <p style="font-size: 14px; color: #6c757d; margin-bottom: 20px;"><i class="fa fa-exclamation-triangle"></i> Vui lòng chuyển khoản đúng số tiền và nội dung, sau đó nhấn nút bên dưới để xác nhận.</p>
                            </div>
                            <button type="submit" name="confirm_bank" class="btn btn-block" style="background: linear-gradient(135deg, #007BFF, #0056b3); border: none; border-radius: 30px; padding: 18px; font-size: 18px; font-weight: bold; color: white; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,123,255,0.3);" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 6px 20px rgba(0,123,255,0.4)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(0,123,255,0.3)'">
                                <i class="fa fa-check"></i> Xác nhận đã chuyển khoản
                            </button>
                        </form>
                    </div>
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