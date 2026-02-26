<?php
session_start();
error_reporting(E_ALL);
include('includes/config.php');

// Kiểm tra pkgid
if (!isset($_GET['pkgid']) || !is_numeric($_GET['pkgid'])) {
    $error = "ID tour không hợp lệ.";
}

try {
    if (isset($_POST['submit22'])) {
        $pid = intval($_GET['pkgid']);
        $useremail = $_SESSION['login'];
        $nguoilon = intval($_POST['nguoilon']);
        $treem = intval($_POST['treem']);
        $trenho = intval($_POST['trenho']);
        $embe = intval($_POST['embe']);
        $comment = $_POST['comment'];
        $payment_method = $_POST['thanhtoan'];
        $status = 0; // Mặc định là chờ xử lý
        $payment_status = 'pending'; // Mặc định trạng thái thanh toán

        // Validate số lượng
        if ($nguoilon < 1) {
            $error = "Phải có ít nhất 1 người lớn";
        } elseif ($treem < 0 || $trenho < 0 || $embe < 0) {
            $error = "Số lượng không được âm";
        } else {
            // Tính tổng tiền
            $sql_price = "SELECT giagoi, giatreem, giatrenho FROM goidulich WHERE id_goi = :pid";
            $query_price = $dbh->prepare($sql_price);
            $query_price->bindParam(':pid', $pid, PDO::PARAM_INT);
            $query_price->execute();
            $price = $query_price->fetch(PDO::FETCH_OBJ);

            if (!$price) {
                $error = "Không tìm thấy thông tin giá tour";
            } else {
                $total_price = $price->giagoi * $nguoilon + $price->giatreem * $treem + $price->giatrenho * $trenho;

                // Lưu vào database (bỏ cột tongtien)
                $sql = "INSERT INTO hoadon (id_goi, email_nguoidung, nguoilon, treem, trenho, embe, ghichu, trangthai, payment_method, payment_status, tongtien) 
                        VALUES (:pid, :useremail, :nguoilon, :treem, :trenho, :embe, :comment, :status, :payment_method, :payment_status, :tongtien)";
                $query = $dbh->prepare($sql);
                $query->bindParam(':pid', $pid, PDO::PARAM_INT);
                $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
                $query->bindParam(':nguoilon', $nguoilon, PDO::PARAM_INT);
                $query->bindParam(':treem', $treem, PDO::PARAM_INT);
                $query->bindParam(':trenho', $trenho, PDO::PARAM_INT);
                $query->bindParam(':embe', $embe, PDO::PARAM_INT);
                $query->bindParam(':comment', $comment, PDO::PARAM_STR);
                $query->bindParam(':status', $status, PDO::PARAM_INT);
                $query->bindParam(':payment_method', $payment_method, PDO::PARAM_STR);
                $query->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);
                $query->bindParam(':tongtien', $total_price, PDO::PARAM_INT);

                if ($query->execute()) {
                    $lastInsertId = $dbh->lastInsertId();
                    $_SESSION['booking_id'] = $lastInsertId;
                    $_SESSION['total_price'] = $total_price;
                    $_SESSION['payment_method'] = $payment_method;

                    // Chuyển hướng dựa trên phương thức thanh toán
                    if ($payment_method == 'card') {
                        header("Location: payment-card.php?bkid=$lastInsertId");
                        exit();
                    } elseif ($payment_method == 'bank') {
                        header("Location: payment-bank.php?bkid=$lastInsertId");
                        exit();
                    } else {
                        $msg = "Đặt tour thành công! Mã đặt tour của bạn là BKG-0" . $lastInsertId . 
                               ". Vui lòng thanh toán 50% giá trị tour (" . number_format($total_price * 0.5) . " VND) tại văn phòng trong vòng 24h.";
                    }
                } else {
                    $error = "Có lỗi xảy ra khi đặt tour. Vui lòng thử lại.";
                }
            }
        }
    }

    if (!isset($error)) {
        $pid = intval($_GET['pkgid']);
        $sql = "SELECT * FROM goidulich WHERE id_goi = :pid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':pid', $pid, PDO::PARAM_INT);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_OBJ);

        if (!$result) {
            $error = "Không tìm thấy thông tin tour.";
        }
    }

} catch (PDOException $e) {
    $error = "Lỗi cơ sở dữ liệu: " . $e->getMessage();
}
?>

<html lang="en">
<head>
    <title>Chi tiết</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,300i,400,400i,700,700i,900,900i%7CMerriweather:300,300i,400,400i,700,700i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" id="cpswitch" href="css/green.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/datepicker.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/slick-theme.css">
</head>

<body>
    <!--====== LOADER =====-->
    <div class="loader"></div>

    <!--======== SEARCH-OVERLAY =========-->       
    <div class="overlay">
        <a href="javascript:void(0)" id="close-button" class="closebtn">×</a>
        <div class="overlay-content">
            <div class="form-center">
                <form>
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search..." required />
                            <span class="input-group-btn"><button type="submit" class="btn"><span><i class="fa fa-search"></i></span></button></span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--============= TOP-BAR ===========-->
    <?php include('includes/header.php') ?>

    <!--============= PAGE-COVER =============-->
    <section class="page-cover" id="cover-car-detail">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="page-title">Đặt Tour</h1>
                    <ul class="breadcrumb">
                        <li><h4><a href="index.php">Trang Chủ</a></h4></li>
                        <li class="active">Chi Tiết</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <?php if (isset($error)) { ?>
        <div class="container">
            <div class="alert alert-danger"><?php echo htmlentities($error); ?></div>
        </div>
    <?php } elseif (isset($msg)) { ?>
        <div class="container">
            <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
        </div>
    <?php } ?>
    
    <?php if (isset($result) && $result) { ?>
        <section class="innerpage-wrapper">
            <div id="car-details" class="innerpage-section-padding">
                <div class="container">
                    <div class="row">        	
                        <!-- Form đặt tour -->
                        <div class="col-xs-12 col-sm-12 col-md-3 side-bar left-side-bar">
                            <div class="side-bar-block booking-form-block">
                                <h2 class="selected-price"><?php echo number_format($result->giagoi); ?> VND</h2>
                                
                                <div class="booking-form">
                                    <h2><?php echo htmlentities($result->tengoi); ?></h2>
                                    <form name="book" method="post" onsubmit="return validateForm()">
                                        <div class="form-group">
                                            <label>Mã tour:</label>
                                            <p class="form-control-static">BKG-0<?php echo htmlentities($result->id_goi); ?></p>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label><i class="fas fa-plane-departure"></i> Khởi hành:</label>
                                            <p class="form-control-static"><?php echo date("d-m-Y", strtotime($result->ngayxuatphat)); ?></p>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label><i class="fas fa-clock"></i> Giờ xuất phát:</label>
                                            <p class="form-control-static"><?php echo htmlentities($result->giodi); ?></p>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label><i class="fas fa-plane-arrival"></i> Kết thúc:</label>
                                            <p class="form-control-static"><?php echo date("d-m-Y", strtotime($result->ngayve)); ?></p>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label><i class="fas fa-motorcycle"></i> Phương tiện:</label>
                                            <p class="form-control-static"><?php echo htmlentities($result->phuongtien); ?></p>
                                        </div>
                                        
                                        <!-- Các trường nhập số lượng -->
                                        <div class="form-group">
                                            <label>Người lớn (trên 15 tuổi):</label>
                                            <input name="nguoilon" id="nguoilon" type="number" min="1" class="form-control" 
                                                   value="<?php echo isset($_POST['nguoilon']) ? $_POST['nguoilon'] : 1 ?>" 
                                                   onchange="calculateTotal()" required>
                                            <small class="text-muted"><?php echo number_format($result->giagoi); ?> VND/người</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Trẻ em (8-15 tuổi):</label>
                                            <input name="treem" id="treem" type="number" min="0" class="form-control" 
                                                   value="<?php echo isset($_POST['treem']) ? $_POST['treem'] : 0 ?>" 
                                                   onchange="calculateTotal()">
                                            <small class="text-muted"><?php echo number_format($result->giatreem); ?> VND/trẻ</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Trẻ nhỏ (3-8 tuổi):</label>
                                            <input name="trenho" id="trenho" type="number" min="0" class="form-control" 
                                                   value="<?php echo isset($_POST['trenho']) ? $_POST['trenho'] : 0 ?>" 
                                                   onchange="calculateTotal()">
                                            <small class="text-muted"><?php echo number_format($result->giatrenho); ?> VND/trẻ</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Em bé (dưới 3 tuổi):</label>
                                            <input name="embe" id="embe" type="number" min="0" class="form-control" 
                                                   value="<?php echo isset($_POST['embe']) ? $_POST['embe'] : 0 ?>" 
                                                   onchange="calculateTotal()">
                                            <small class="text-muted">Miễn phí</small>
                                        </div>
                                        
                                        <!-- Hiển thị tổng tiền -->
                                        <div class="form-group">
                                            <label>Tổng tiền:</label>
                                            <div id="tongTien" class="total-price">0 đ</div>
                                            <div id="deposit" class="deposit-price">Đặt cọc 50%: 0 đ</div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Ghi chú:</label>
                                            <textarea name="comment" class="form-control" rows="2" placeholder="Ghi chú đặc biệt (nếu có)"></textarea>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Phương thức thanh toán:</label>
                                            <select class="form-control" name="thanhtoan" required>
                                                <option value="">-- Chọn phương thức --</option>
                                                <option value="bank">Chuyển khoản ngân hàng</option>
                                                <option value="cash">Tiền mặt tại văn phòng</option>
                                                <option value="card">Thẻ thanh toán</option>
                                            </select>
                                        </div>
                                        
                                        <div class="payment-notice">
                                            <p><strong>Lưu ý:</strong> Vui lòng thanh toán 50% giá trị tour trong vòng 24h để giữ chỗ. Hệ thống sẽ tự động hủy nếu không nhận được thanh toán.</p>
                                        </div>
                                        
                                        <?php if (!empty($_SESSION['login'])) { ?>
                                            <button type="submit" name="submit22" class="btn btn-block btn-orange">Đặt tour ngay</button>
                                        <?php } else { ?>
                                            <a href="#" data-toggle="modal" data-target="#myModal4" class="btn btn-block btn-primary">Đăng nhập để đặt tour</a>
                                        <?php } ?>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Chi tiết tour -->
                        <div class="col-xs-12 col-sm-12 col-md-9 col-lg-9 content-side">
                            <div class="detail-slider">
                                <div class="feature-slider">
                                    <img src="images/tour/<?php echo htmlentities($result->hinhanh); ?>" class="img-responsive" alt="feature-img">
                                </div>
                                
                                <div class="tour-content">
                                    <!-- Giới thiệu -->
                                    <div class="tour-section">
                                        <h2><i class="fas fa-info-circle"></i> Giới thiệu</h2>
                                        <h4><strong>Điểm xuất phát:</strong> <?php echo htmlentities($result->noixuatphat); ?></h4>
                                        <h4><strong>Điểm đến:</strong> <?php echo htmlentities($result->vitri); ?> </h4>
                                        
                                        <h2>Mô tả tour</h2>
                                        <div class="tour-description">
                                            <h4><?php echo nl2br(htmlentities($result->chitietgoi)); ?></h4>
                                        </div>
                                    </div>
                                    
                                    <!-- Chương trình -->
                                    <div class="tour-section">
                                        <h2><i class="fas fa-list-alt"></i> Chương trình</h2>
                                        <h3><?php echo nl2br(htmlentities($result->chuongtrinh)); ?></h3>
                                    </div>
                                    
                                    <!-- Lưu ý -->
                                    <div class="tour-section">
                                        <h2><i class="fas fa-exclamation-circle"></i> Lưu ý</h2>
                                        <h3><?php echo nl2br(htmlentities($result->luuy)); ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php } else { ?>
        <div class="container">
            <div class="alert alert-danger">Không tìm thấy thông tin tour.</div>
        </div>
    <?php } ?>

    <!--======================= FOOTER =======================-->
    <?php include('includes/footer.php') ?>
    
    <?php include('includes/signup.php'); ?>         
    <?php include('includes/signin.php'); ?>         
    <?php include('includes/write-us.php'); ?>           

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
    
    <script>
        // Tính toán tổng tiền
        function calculateTotal() {
            var nguoilon = parseInt(document.getElementById("nguoilon").value) || 0;
            var treem = parseInt(document.getElementById("treem").value) || 0;
            var trenho = parseInt(document.getElementById("trenho").value) || 0;
            var embe = parseInt(document.getElementById("embe").value) || 0;
            
            // Lấy giá từ PHP
            var gia_nguoilon = <?php echo isset($result) && $result ? $result->giagoi : 0; ?>;
            var gia_treem = <?php echo isset($result) && $result ? $result->giatreem : 0; ?>;
            var gia_trenho = <?php echo isset($result) && $result ? $result->giatrenho : 0; ?>;
            
            // Tính tổng
            var tong = nguoilon * gia_nguoilon + treem * gia_treem + trenho * gia_trenho;
            var datcoc = tong * 0.5;
            
            // Hiển thị
            document.getElementById("tongTien").innerHTML = tong.toLocaleString() + " VND";
            document.getElementById("deposit").innerHTML = "Đặt cọc 50%: " + datcoc.toLocaleString() + " VND";
        }
        
        // Validate form
        function validateForm() {
            var nguoilon = parseInt(document.getElementById("nguoilon").value);
            var treem = parseInt(document.getElementById("treem").value) || 0;
            var trenho = parseInt(document.getElementById("trenho").value) || 0;
            var embe = parseInt(document.getElementById("embe").value) || 0;
            
            if (nguoilon < 1) {
                alert("Phải có ít nhất 1 người lớn");
                return false;
            }
            if (treem < 0 || trenho < 0 || embe < 0) {
                alert("Số lượng không được âm");
                return false;
            }
            return true;
        }
        
        // Tính tổng tiền ngay khi load trang
        window.onload = calculateTotal;

        // Tắt loader khi trang tải xong
        $(window).on("load", function() {
            $(".loader").fadeOut("slow");
        });
    </script>
    
    <style>
        .booking-form-block {
            position: sticky;
            top: 20px;
        }
        
        .total-price {
            font-size: 24px;
            font-weight: bold;
            color: #faa61a;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 4px;
            text-align: center;
        }
        
        .deposit-price {
            font-size: 16px;
            color: #d9534f;
            margin-top: 5px;
        }
        
        .price-table {
            margin-top: 20px;
        }
        
        .price-table th {
            background: #f5f5f5;
        }
        
        .tour-section {
            margin-top: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e6e7e8;
        }
        
        .tour-section h2 {
            color: #faa61a;
            margin-bottom: 15px;
        }
        
        .tour-section h4 {
            margin-top: 20px;
            color: #333;
        }
        
        .tour-description {
            line-height: 1.8;
        }
        
        .payment-notice {
            background: #fff8e1;
            padding: 10px;
            border-left: 4px solid #ffc107;
            margin-bottom: 15px;
        }
        
        .payment-notice p {
            margin: 0;
        }
    </style>
</body>
</html>