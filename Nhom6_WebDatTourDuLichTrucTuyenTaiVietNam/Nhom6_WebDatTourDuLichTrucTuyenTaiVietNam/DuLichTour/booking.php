<?php
session_start();
error_reporting(E_ALL);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit();
}

// Xử lý hủy tour
if (isset($_REQUEST['bkid'])) {
    $bid = intval($_GET['bkid']);
    $status = 2;
    $cancelby = 'u';
    $sql = "UPDATE hoadon SET trangthai = :status, huy = :cancelby, ngaycapnhat = NOW() WHERE id_hoadon = :bid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':status', $status, PDO::PARAM_INT);
    $query->bindParam(':cancelby', $cancelby, PDO::PARAM_STR);
    $query->bindParam(':bid', $bid, PDO::PARAM_INT);
    try {
        $query->execute();
        $msg = "Hủy tour thành công";
    } catch (PDOException $e) {
        $error = "Lỗi khi hủy tour: " . $e->getMessage();
    }
}
?>

<html lang="en">
<head>
    <title>Bookings</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="images/favicon.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,300i,400,400i,700,700i,900,900i%7CMerriweather:300,300i,400,400i,700,700i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" id="cpswitch" href="css/green.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body id="booking">
    <?php include('includes/header.php') ?>

    <!--========= PAGE-COVER ==========-->
    <section class="page-cover dashboard">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="page-title">Tour đã đặt</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php">Trang chủ</a></li>
                        <li class="active">Tour đã đặt</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!--===== INNERPAGE-WRAPPER ====-->
    <section class="innerpage-wrapper">
        <div id="dashboard" class="innerpage-section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="dashboard-heading">
                            <h2>Thông tin<span> người dùng</span></h2>
                            <p>Danh sách tour đã đặt</p>
                        </div>

                        <div class="dashboard-wrapper">
                            <div class="row">
                                <div class="col-xs-12 col-sm-2 col-md-2 dashboard-nav">
                                    <ul class="nav nav-tabs nav-stacked text-center">
                                        <li><a href="issuetickets.php"><span><i class="fa fa-question-circle"></i></span>Trợ giúp</a></li>
                                        <li><a href="profile.php"><span><i class="fa fa-user"></i></span>Hồ sơ</a></li>
                                        <li class="active"><a href="#"><span><i class="fa fa-briefcase"></i></span>Đặt tour</a></li>
                                        <li><a href="password.php"><span><i class="fa fa-lock"></i></span>Thay đổi mật khẩu</a></li>
                                        <li><a href="cards.php"><span><i class="fa fa-credit-card"></i></span>Thẻ của tôi</a></li>
                                    </ul>
                                </div>

                                <div class="col-xs-12 col-sm-10 col-md-10 dashboard-content booking-trips">
                                    <?php if (isset($error)) { ?>
                                        <div class="errorWrap"><strong>Lỗi</strong>: <?php echo htmlentities($error); ?></div>
                                    <?php } elseif (isset($msg)) { ?>
                                        <div class="succWrap"><strong>Hoàn thành</strong>: <?php echo htmlentities($msg); ?></div>
                                    <?php } elseif (isset($_SESSION['payment_success'])) { ?>
                                        <div class="succWrap"><strong>Hoàn thành</strong>: <?php echo htmlentities($_SESSION['payment_success']); unset($_SESSION['payment_success']); ?></div>
                                    <?php } ?>

                                    <div class="dashboard-listing booking-listing">
                                        <div class="dash-listing-heading">
                                            <h3>Tất cả tour đã đặt</h3>
                                        </div>

                                        <?php
                                        $uemail = $_SESSION['login'];
                                        // Truy vấn tất cả các tour đã đặt của người dùng
                                        $sql = "SELECT hoadon.id_hoadon as bookid, hoadon.id_goi as pkgid, goidulich.tengoi as packagename, goidulich.ngayxuatphat as ngdi, goidulich.ngayve as sngay, goidulich.giagoi as giagoi, goidulich.giatreem as giatreem, goidulich.giatrenho as giatrenho, goidulich.noixuatphat, goidulich.vitri, goidulich.ten_tinh, goidulich.phuongtien, hoadon.nguoilon as nguoilon, hoadon.treem as treem, hoadon.trenho as trenho, hoadon.embe as embe, hoadon.ghichu as comment, hoadon.trangthai as status, hoadon.ngaydat as regdate, hoadon.huy as cancelby, hoadon.ngaycapnhat as upddate, hoadon.payment_method, hoadon.payment_status 
                                                FROM hoadon 
                                                JOIN goidulich ON goidulich.id_goi = hoadon.id_goi 
                                                WHERE hoadon.email_nguoidung = :uemail";
                                        $query = $dbh->prepare($sql);
                                        $query->bindParam(':uemail', $uemail, PDO::PARAM_STR);
                                        $query->execute();
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                        $cnt = 1;

                                        if ($query->rowCount() > 0) {
                                            foreach ($results as $result) { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-hover booking-table">
                                                        <tbody>
                                                            <tr>
                                                                <td class="dash-list-icon booking-list-date">
                                                                    <div class="b-date">
                                                                        <h3><?php echo htmlentities($cnt); ?></h3>
                                                                        <p>Mã: BKG-0<?php echo htmlentities($result->bookid); ?></p>
                                                                    </div>
                                                                </td>
                                                                <td class="dash-list-text booking-list-detail">
                                                                    <a href="tour-detail.php?pkgid=<?php echo htmlentities($result->pkgid); ?>">
                                                                        <h3 style="color: #7e4fa9"><?php echo htmlentities($result->packagename); ?></h3>
                                                                    </a>
                                                                    <ul class="list-unstyled booking-info">
                                                                        <li><span>Điểm xuất phát: </span><?php echo htmlentities($result->noixuatphat); ?></li>
                                                                        <li><span>Điểm đến: </span><?php echo htmlentities($result->vitri); ?>, <?php echo htmlentities($result->ten_tinh); ?></li>
                                                                        <li><span>Phương tiện: </span><?php echo htmlentities($result->phuongtien); ?></li>
                                                                        <li><span>Khởi hành: </span><?php echo date("d-m-Y", strtotime($result->ngdi)); ?> | <span>Kết thúc: </span><?php echo date("d-m-Y", strtotime($result->sngay)); ?></li>
                                                                        <li><span>Đã đặt gồm: </span><?php echo $result->nguoilon; ?> Người lớn | <?php echo $result->treem; ?> Trẻ em | <?php echo $result->trenho; ?> Trẻ nhỏ | <?php echo $result->embe; ?> Em bé</li>
                                                                        <li><span>Tổng tiền: </span><?php echo number_format($result->giagoi * $result->nguoilon + $result->giatreem * $result->treem + $result->giatrenho * $result->trenho); ?> VND</li>
                                                                        <li><span>Phương thức thanh toán: </span>
                                                                            <?php
                                                                            switch ($result->payment_method) {
                                                                                case 'card':
                                                                                    echo 'Thẻ thanh toán';
                                                                                    break;
                                                                                case 'bank':
                                                                                    echo 'Chuyển khoản ngân hàng';
                                                                                    break;
                                                                                case 'cash':
                                                                                    echo 'Tiền mặt';
                                                                                    break;
                                                                                default:
                                                                                    echo 'Chưa chọn';
                                                                            }
                                                                            ?>
                                                                        </li>
                                                                        <li><span>Trạng thái thanh toán: </span>
                                                                            <?php
                                                                            switch ($result->payment_status) {
                                                                                case 'deposited':
                                                                                    echo 'Đã đặt cọc';
                                                                                    break;
                                                                                case 'paid':
                                                                                    echo 'Đã thanh toán';
                                                                                    break;
                                                                                default:
                                                                                    echo 'Chưa thanh toán';
                                                                            }
                                                                            ?>
                                                                        </li>
                                                                        <li><span>Ghi chú: </span><?php echo htmlentities($result->comment); ?></li>
                                                                        <li><span>Ngày đặt: </span><?php echo date("d-m-Y H:i:s", strtotime($result->regdate)); ?></li>
                                                                        <?php if (isset($result->ngaycapnhat) && !empty($result->ngaycapnhat)) { ?>
                                                                            <li><span>Ngày cập nhật: </span><?php echo date("d-m-Y H:i:s", strtotime($result->ngaycapnhat)); ?></li>
                                                                        <?php } ?>
                                                                    </ul>
                                                                </td>
                                                                <td class="dash-list-status">
                                                                    <?php
                                                                    if ($result->status == 0) {
                                                                        echo '<span class="label label-warning">Chờ xác nhận</span>';
                                                                    } elseif ($result->status == 1) {
                                                                        echo '<span class="label label-success">Đã xác nhận</span>';
                                                                    } elseif ($result->status == 2) {
                                                                        if ($result->cancelby == 'u') {
                                                                            echo '<span class="label label-danger">Bạn đã hủy</span>';
                                                                        } else {
                                                                            echo '<span class="label label-danger">Quản trị viên đã hủy</span>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php if ($result->status == 0) { ?>
                                                                        <a href="booking.php?bkid=<?php echo $result->bookid; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn hủy tour này? Nếu cần hỗ trợ, vui lòng liên hệ hotline 1900.888.');">Hủy tour</a>
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php $cnt++;
                                            }
                                        } else { ?>
                                            <div class="alert alert-info">Bạn chưa có tour nào được đặt.</div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php include('includes/footer.php'); ?>
        <?php include('includes/signup.php'); ?>
        <?php include('includes/signin.php'); ?>
        <?php include('includes/write-us.php'); ?>

        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/custom-navigation.js"></script>
</body>
</html>

<style type="text/css">
    .dashboard-nav .nav-tabs li.active a:link, .dashboard-nav .nav-tabs li.active a:visited {
        color: white;
        text-decoration: none;
    }
    
    .dashboard-nav .nav-tabs li.active a:hover {
        color: white;
        font-weight: bold;
        background: #faa61a;
    }
    
    .dashboard-nav .nav-tabs li.active a:active {
        background: #faa61a;
    }
    
    p, ul, a, .btn, span, input, select, textarea, label, table, .meta h2, blockquote, small, .newsletter h2, .cruise-offer-text h3, .package h2, .welcome-message h2, #hot-tour h3, #hot-tour h2, #message-banner h2, .member-name h3, #error-text h2, .company-name, #coming-soon-text h2, .booking-form-block .selected-price, #dashboard h2, #dashboard h3, #dashboard h4, #web-name, .tvl-insurance-info .innerpage-heading h1, .big-heading h2, .traveler-info h3, .list-group-heading {
        font-family: initial;
    }
    
    .booking-listing table {
        width: 100%;
        margin-bottom: 20px;
        border-collapse: collapse;
    }
    
    .booking-listing td {
        vertical-align: middle !important;
        padding: 15px;
    }
    
    .booking-info li {
        margin-bottom: 10px;
        font-size: 14px;
    }
    
    .booking-info li span {
        font-weight: bold;
    }
    
    .dash-list-status .label {
        font-size: 14px;
        padding: 8px 12px;
    }
    
    .label-warning {
        background-color: #f0ad4e;
    }
    
    .label-success {
        background-color: #5cb85c;
    }
    
    .label-danger {
        background-color: #d9534f;
    }
    
    .booking-table {
        background: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    
    .booking-table h3 {
        margin: 0 0 10px 0;
    }
</style>