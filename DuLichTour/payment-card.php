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

// Lấy thông tin hóa đơn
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

// Xử lý thanh toán demo
if (isset($_POST['submit_payment'])) {
    $card_number = $_POST['card_number'];
    $card_holder = $_POST['card_holder'];
    $expiry_date = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];

    // Giả lập kiểm tra thẻ (trong thực tế, cần gọi API Stripe)
    if (strlen($card_number) >= 4 && $card_holder && $expiry_date && strlen($cvv) >= 3) {
        // Cập nhật trạng thái thanh toán
        $sql_update = "UPDATE hoadon SET payment_status = 'deposited' WHERE id_hoadon = :bkid";
        $query_update = $dbh->prepare($sql_update);
        $query_update->bindParam(':bkid', $bkid, PDO::PARAM_INT);
        $query_update->execute();
        
        $_SESSION['payment_success'] = "Thanh toán đặt cọc 50% (" . number_format($result->tongtien * 0.5) . " VND) thành công cho hóa đơn BKG-0$bkid.";
        header('location:booking.php');
        exit();
    } else {
        $error = "Thông tin thẻ không hợp lệ. Vui lòng kiểm tra lại.";
    }
}
?>

<html lang="en">
<head>
    <title>Thanh toán bằng thẻ</title>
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
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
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
                            <h2 style="color: #007BFF; margin-bottom: 10px; font-weight: bold;">Thanh toán bằng thẻ</h2>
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

                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger" style="border-radius: 10px; margin-bottom: 20px;"><i class="fa fa-exclamation-triangle"></i> <?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="card-form" style="background: linear-gradient(135deg, #e9ecef, #dee2e6); padding: 30px; border-radius: 15px; margin-bottom: 30px; border-left: 5px solid #28a745;">
                                <h4 style="color: #495057; margin-bottom: 20px;"><i class="fa fa-credit-card"></i> Thông tin thẻ</h4>
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #495057;"><i class="fa fa-credit-card"></i> Số thẻ</label>
                                    <input type="text" name="card_number" class="form-control" placeholder="xxxx xxxx xxxx xxxx" required style="border-radius: 10px; border: 2px solid #ced4da; padding: 10px;">
                                </div>
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #495057;"><i class="fa fa-user"></i> Tên trên thẻ</label>
                                    <input type="text" name="card_holder" class="form-control" placeholder="Tên trên thẻ" required style="border-radius: 10px; border: 2px solid #ced4da; padding: 10px;">
                                </div>
                                <div class="row">
                                    <div class="col-xs-6">
                                        <div class="form-group">
                                            <label style="font-weight: bold; color: #495057;"><i class="fa fa-calendar"></i> Ngày hết hạn</label>
                                            <input type="text" name="expiry_date" class="form-control" placeholder="MM/YY" required style="border-radius: 10px; border: 2px solid #ced4da; padding: 10px;">
                                        </div>
                                    </div>
                                    <div class="col-xs-6">
                                        <div class="form-group">
                                            <label style="font-weight: bold; color: #495057;"><i class="fa fa-lock"></i> CVV</label>
                                            <input type="text" name="cvv" class="form-control" placeholder="CVV" required style="border-radius: 10px; border: 2px solid #ced4da; padding: 10px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="submit_payment" class="btn btn-block" style="background: linear-gradient(135deg, #007BFF, #0056b3); border: none; border-radius: 30px; padding: 18px; font-size: 18px; font-weight: bold; color: white; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,123,255,0.3);" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 6px 20px rgba(0,123,255,0.4)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(0,123,255,0.3)'">
                                <i class="fa fa-check"></i> Thanh toán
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