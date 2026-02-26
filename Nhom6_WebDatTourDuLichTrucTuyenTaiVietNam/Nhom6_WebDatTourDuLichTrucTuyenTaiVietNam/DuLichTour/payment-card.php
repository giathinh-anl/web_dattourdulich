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
</head>
<body>
    <?php include('includes/header.php'); ?>

    <section class="page-cover dashboard">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="page-title">Thanh toán bằng thẻ</h1>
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

                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="form-group">
                            <label>Số thẻ</label>
                            <input type="text" name="card_number" class="form-control" placeholder="xxxx xxxx xxxx xxxx" required>
                        </div>
                        <div class="form-group">
                            <label>Tên trên thẻ</label>
                            <input type="text" name="card_holder" class="form-control" placeholder="Tên trên thẻ" required>
                        </div>
                        <div class="row">
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label>Ngày hết hạn</label>
                                    <input type="text" name="expiry_date" class="form-control" placeholder="MM/YY" required>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label>CVV</label>
                                    <input type="text" name="cvv" class="form-control" placeholder="CVV" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="submit_payment" class="btn btn-block btn-orange">Thanh toán</button>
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