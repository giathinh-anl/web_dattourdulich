<?php
error_reporting(0);
if(isset($_POST['submit_help']))
{
	if(!isset($_SESSION['login'])) {
		$_SESSION['msg'] = "Vui lòng đăng nhập để gửi trợ giúp";
		echo "<script type='text/javascript'> document.location = 'index.php'; </script>";
		exit();
	}
	$issue=$_POST['issue'];
	$description=$_POST['description'];
	$email=$_SESSION['login'];
	$sql="INSERT INTO  trogiup(emailgui,chude,noidung) VALUES(:email,:issue,:description)";
	$query = $dbh->prepare($sql);
	$query->bindParam(':issue',$issue,PDO::PARAM_STR);
	$query->bindParam(':description',$description,PDO::PARAM_STR);
	$query->bindParam(':email',$email,PDO::PARAM_STR);
	$query->execute();
	$lastInsertId = $dbh->lastInsertId();
	if($lastInsertId) 
	{
		$_SESSION['msg']="Thông tin được gửi thành công";
		echo "<script type='text/javascript'> document.location = 'thankyou.php'; </script>";
	}
	else 
	{
		$_SESSION['msg']="Lỗi. Vui lòng thử lại";
		echo "<script type='text/javascript'> document.location = 'thankyou.php'; </script>";
	}
}
?>	

<div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content" style="border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
			<div class="modal-header" style="border-bottom: none; position: relative;">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 10px; right: 15px; color: #25a725; opacity: 1;"><span aria-hidden="true">&times;</span></button>
			</div>
			<section>
				<form name="help" method="post">
					<div class="modal-body modal-spa" style="padding: 30px;">
						<div class="writ">
							<h2 style="text-align: center; font-weight: bold; color: #25a725; margin-bottom: 20px;"><i class="fa fa-question-circle"></i> Trợ giúp</h2>
							<p style="text-align: center; color: #666; margin-bottom: 20px;">Chúng tôi luôn sẵn sàng hỗ trợ bạn. Vui lòng chọn loại trợ giúp và mô tả vấn đề của bạn.</p>
							<div class="form-group">
								<label for="issue" style="font-weight: bold; color: #25a725;"><i class="fa fa-list"></i> Loại trợ giúp:</label>
								<input type="text" list="issues" id="issue" name="issue" class="form-control" placeholder="Chọn hoặc nhập loại trợ giúp" required="" style="border: 2px solid #50e693; border-radius: 5px; padding: 10px;">
								<datalist id="issues">
									<option value="Đặt tour">Đặt tour</option>
									<option value="Hủy tour">Hủy tour</option>
									<option value="Hoàn tiền">Hoàn tiền</option>
									<option value="Khác">Khác</option>
								</datalist>
							</div>
							
							<div class="form-group">
								<label for="description" style="font-weight: bold; color: #25a725;"><i class="fa fa-edit"></i> Mô tả vấn đề:</label>
								<textarea class="form-control" id="description" name="description" placeholder="Hãy mô tả chi tiết vấn đề của bạn..." required="" style="border: 2px solid #50e693; border-radius: 5px; padding: 10px; resize: vertical;" rows="4"></textarea>
							</div>
							
							<div class="text-center">
								<button type="submit" name="submit_help" class="btn btn-success btn-lg" style="background: linear-gradient(135deg, #25a725, #50e693); border: none; border-radius: 25px; padding: 10px 30px; font-size: 16px; font-weight: bold;">
									<i class="fa fa-paper-plane"></i> Gửi yêu cầu
								</button>
							</div>
						</div>
					</div>
				</form>
			</section>
		</div>
	</div>
</div>