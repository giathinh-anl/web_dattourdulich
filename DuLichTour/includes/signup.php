<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('config.php');

if (isset($_POST['submit'])) {
    $fname = isset($_POST['fname']) ? $_POST['fname'] : '';
    $mnumber = isset($_POST['mobilenumber']) ? $_POST['mobilenumber'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? md5($_POST['password']) : '';

    if (!empty($fname) && !empty($mnumber) && !empty($email) && !empty($password)) {
        $sql = "INSERT INTO nguoidung(hoten, sdt_nd, id_email, matkhau) 
                VALUES(:fname, :mnumber, :email, :password)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $fname);
        $query->bindParam(':mnumber', $mnumber);
        $query->bindParam(':email', $email);
        $query->bindParam(':password', $password);
        $query->execute();

        $_SESSION['login'] = $email;
        $_SESSION['mng'] = "Đăng ký thành công!";

        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        // Handle missing fields
        $_SESSION['mng'] = "Vui lòng điền đầy đủ thông tin!";
        echo "<script>window.location.href='index.php';</script>";
        exit();
    }
}

?>
<script>
function checkAvailability() {
$("#loaderIcon").show();
jQuery.ajax({
url: "check_availability.php",
data:'emailid='+$("#email").val(),
type: "POST",
success:function(data){
$("#user-availability-status").html(data);
$("#loaderIcon").hide();
},
error:function (){}
});
}

function checkPasswordMatch() {
    var password = $("#password").val();
    var confirmPassword = $("#confirmpassword").val();

    if (password != confirmPassword) {
        $("#password-match-status").html("<span style='color:red'>Mật khẩu không khớp</span>");
        $("#submit").prop('disabled', true);
    } else {
        $("#password-match-status").html("<span style='color:green'>Mật khẩu khớp</span>");
        $("#submit").prop('disabled', false);
    }
}

function validateForm() {
    var password = $("#password").val();
    var confirmPassword = $("#confirmpassword").val();

    if (password != confirmPassword) {
        alert("Mật khẩu không khớp!");
        return false;
    }
    return true;
}
</script>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>						
						</div>
							<section>
								<div class="modal-body modal-spa">
									<div class="login-grids">
										<div class="login">
											<div class="login-left">
												<ul  style="list-style: none; margin-left: -18px;">
													<li><a class="fb" href="#"><i></i>Facebook</a></li>
													<li><a class="goog" href="#"><i></i>Google</a></li>
												</ul>
											</div>
											<div class="login-right">
												<form name="signup" method="post" onsubmit="return validateForm()">
													<h3>Tạo tài khoản </h3>
					

				<input type="text" value="" placeholder="Họ tên" name="fname" autocomplete="off" required="">
				<input type="text" value="" placeholder="Số điện thoại" maxlength="10" name="mobilenumber" autocomplete="off" required="">
		<input type="text" value="" placeholder="Email" name="email" id="email" onBlur="checkAvailability()" autocomplete="off"  required="">	
		 <span id="user-availability-status" style="font-size:12px;"></span> 
	<input type="password" value="" placeholder="Mật khẩu" name="password" id="password" onkeyup="checkPasswordMatch()" required="">
	<input type="password" value="" placeholder="Xác nhận mật khẩu" name="confirmpassword" id="confirmpassword" onkeyup="checkPasswordMatch()" required="">
	<span id="password-match-status" style="font-size:12px;"></span>
													<input type="submit" name="submit" id="submit" value="Đăng ký">
												</form>
											</div>
												<div class="clearfix"></div>								
										</div>
											<p  style="margin-top: 15px;
    margin-bottom: -10px;">Bằng cách đăng ký, bạn đồng ý với chúng tôi <a href="page.php?type=Điều khoản">Điều khoản</a> và <a href="page.php?type=Chính sách và bảo mật">Chính sách bảo mật</a></p>
									</div>
								</div>
							</section>
					</div>
				</div>
			</div>