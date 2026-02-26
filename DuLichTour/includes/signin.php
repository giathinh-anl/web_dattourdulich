<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('config.php');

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
	if (!headers_sent()) {
		header("Location: index.php");
		exit();
	} else {
		echo "<script>window.location.href='index.php';</script>";
		exit();
	}
}
}
?>

<div class="modal fade" id="myModal4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
				<div class="modal-dialog" role="document">
					<div class="modal-content modal-info">
						<div class="modal-header" >
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>						
						</div>
						<div class="modal-body modal-spa" style="padding: 15px;">
							<div class="login-grids">
								<div class="login">
										<div class="login-left">
												<ul  style="list-style: none; margin-left: -18px;">
													<li><a class="fb" href="#"><i></i>Facebook</a></li>
													<li><a class="goog" href="#"><i></i>Google</a></li>
													
												</ul>
											</div>
									<div class="login-right">
										<form method="post">
											<h3>Đăng nhập </h3>
	<input type="text" name="email" id="email" placeholder="Enter your Email"  required="">	
	<input type="password" name="password" id="password" placeholder="Password" value="" required="" style="
    margin-bottom: 10px;
"	>	
											<h4><a href="#" data-toggle="modal" data-target="#forgotModal" style="font-size: 15px;">Quên mật khẩu</a></h4>
											
											<input type="submit" name="signin" value="Đăng nhập">
										</form>
									</div>
									<div class="clearfix"></div>								
								</div>
								<p style="margin-top: 15px;
    margin-bottom: -10px;">Khi đăng nhập là bạn đã đồng ý với<a href="page.php?type=Điều khoản">Điều khoản</a> và <a href="page.php?type=Chính sách và bảo mật">Chính sách bảo mật</a></p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Forgot Password Modal -->
			<div class="modal fade" id="forgotModal" tabindex="-1" role="dialog" aria-labelledby="forgotModalLabel">
				<div class="modal-dialog modal-sm" role="document">
					<div class="modal-content" style="border-radius: 25px; box-shadow: 0 20px 40px rgba(0,0,0,0.4); border: none; overflow: hidden; animation: modalSlideIn 0.5s ease-out;">
						<div class="modal-header" style="background: linear-gradient(135deg, #007BFF, #0056b3); color: white; border-radius: 25px 25px 0 0; text-align: center; border-bottom: none; padding: 30px 20px; position: relative;">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 15px; right: 20px; color: white; font-size: 32px; opacity: 0.9; transition: opacity 0.3s, transform 0.3s;"><span aria-hidden="true">&times;</span></button>
							<h4 class="modal-title" id="forgotModalLabel" style="margin: 0; font-weight: 700; font-size: 22px;"><i class="fa fa-key" style="margin-right: 10px;"></i>Khôi phục mật khẩu</h4>
						</div>
						<div class="modal-body" style="padding: 35px 30px; background: linear-gradient(135deg, #f8f9fa, #e9ecef);">
							<form name="chngpwd" method="post" action="forgot-password.php" onSubmit="return valid();">
								<div class="form-group" style="margin-bottom: 20px;">
									<label for="email" style="font-weight: 600; color: #495057; margin-bottom: 8px;"><i class="fa fa-envelope" style="margin-right: 8px;"></i>Email</label>
									<div class="input-group">
										<input type="email" name="email" class="form-control" id="email" placeholder="Nhập email của bạn" required="" style="border-radius: 12px; padding: 14px 15px; border: 2px solid #ced4da; font-size: 15px; transition: all 0.3s; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);">
										<div class="input-group-append">
											<span class="input-group-text" style="border-radius: 0 12px 12px 0; border: 2px solid #ced4da; background: white;"><i class="fa fa-envelope input-icon"></i></span>
										</div>
									</div>
								</div>
								<div class="form-group" style="margin-bottom: 20px;">
									<label for="newpassword" style="font-weight: 600; color: #495057; margin-bottom: 8px;"><i class="fa fa-lock" style="margin-right: 8px;"></i>Mật khẩu mới</label>
									<div class="input-group">
										<input type="password" class="form-control" name="newpassword" id="newpassword" placeholder="Nhập mật khẩu mới" required="" style="border-radius: 12px; padding: 14px 15px; border: 2px solid #ced4da; font-size: 15px; transition: all 0.3s; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);">
										<div class="input-group-append">
											<span class="input-group-text" style="border-radius: 0 12px 12px 0; border: 2px solid #ced4da; background: white;"><i class="fa fa-lock input-icon"></i></span>
										</div>
									</div>
								</div>
								<div class="form-group" style="margin-bottom: 30px;">
									<label for="confirmpassword" style="font-weight: 600; color: #495057; margin-bottom: 8px;"><i class="fa fa-lock" style="margin-right: 8px;"></i>Xác nhận mật khẩu</label>
									<div class="input-group">
										<input type="password" class="form-control" name="confirmpassword" id="confirmpassword" placeholder="Nhập lại mật khẩu mới" required="" style="border-radius: 12px; padding: 14px 15px; border: 2px solid #ced4da; font-size: 15px; transition: all 0.3s; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);">
										<div class="input-group-append">
											<span class="input-group-text" style="border-radius: 0 12px 12px 0; border: 2px solid #ced4da; background: white;"><i class="fa fa-lock input-icon"></i></span>
										</div>
									</div>
								</div>
								<button type="submit" name="submit50" class="btn btn-primary btn-block" style="border-radius: 30px; padding: 15px; font-weight: 700; font-size: 18px; background: linear-gradient(135deg, #007BFF, #0056b3); border: none; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,123,255,0.3); position: relative; overflow: hidden;">
									<i class="fa fa-refresh" style="margin-right: 8px;"></i>Khôi phục mật khẩu
									<span class="ripple" style="position: absolute; border-radius: 50%; background: rgba(255,255,255,0.6); transform: scale(0); animation-fill-mode: forwards; pointer-events: none;"></span>
								</button>
							</form>
						</div>
					</div>
				</div>
			</div>

			<script type="text/javascript">
function valid()
{
if(document.chngpwd.newpassword.value!= document.chngpwd.confirmpassword.value)
{
alert("Mật khẩu mới không khớp  !!");
document.chngpwd.confirmpassword.focus();
return false;
}
return true;
}
</script>

			<style>
				@keyframes modalSlideIn {
					from { transform: translateY(-50px); opacity: 0; }
					to { transform: translateY(0); opacity: 1; }
				}
				@keyframes pulse {
					0% { transform: scale(1); }
					50% { transform: scale(1.1); }
					100% { transform: scale(1); }
				}
				@keyframes ripple {
					to { transform: scale(4); opacity: 0; }
				}
				.animated {
					animation-duration: 1s;
					animation-fill-mode: both;
				}
				.bounce {
					animation-name: bounce;
				}
				.pulse {
					animation-name: pulse;
				}
				.input-icon {
					transition: color 0.3s;
				}
				.form-control:focus + .input-icon {
					color: #28a745;
				}
				.btn:hover .ripple {
					animation: ripple 0.6s linear;
				}
			</style>

			<style type="text/css">
				.login-right h3 {
    color: #4CB320;
    font-weight: normal;
    font-size: 17px;
}
.login-left {
    float: left;
    width: 42%;
}
.login-right {
    float: right;
    width: 51%;
}
.login-right input[type="text"], .login-right input[type="password"] {
    width: 100%;
    padding: 10px;
    font-weight: normal;
    background: none;
    border: 1px solid #E6E4E4;
    color: #D2D1D1;
    outline: none;
    font-size: 14px;
    margin-top: 20px;
}
h1, h2, h3, h4, h5, h6 {
    margin: 0;
    font-family: 'Roboto Condensed', sans-serif;
}
.login-right input[type="submit"] {
    background: #4CB320;
    color: #fff;
    font-size: 20px;
    border: none;
    width: 100%;
    outline: none;
    padding: 10px 15px;
    transition: 0.5s all;
    -webkit-transition: 0.5s all;
    -moz-transition: 0.5s all;
    -o-transition: 0.5s all;
    margin-top: 20px;
} 
.login-left ul li a.fb {
    background: #3b5998;
    margin-bottom: 10px;  width: 220px;
    margin-left: -23px; margin-top: 45px;
}
.login-left ul li a {
    padding: 9px 12px;
    display: block;
    text-align: left;
    color: #fff;
    text-decoration: none;
}
.login-left ul li a.goog {
    background: #dc4e41;
    width: 220px;
    margin-left: -23px;
}
.login-left ul li a:hover {
    opacity: .7;
}
.modal-header {
    width: 50px;
    float: right;
    padding: 15px;
    border-bottom: 1px solid #e5e5e5;
}
			</style>