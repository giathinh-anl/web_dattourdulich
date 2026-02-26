<div class="header-main" style="background: linear-gradient(135deg, var(--primary-blue), #66b2ff); box-shadow: 0 4px 20px rgba(0,0,0,0.15); padding: 15px 30px; position: relative; border-bottom: 3px solid var(--primary-blue-dark);">
	<div class="logo-w3-agile" style="text-align: center; flex: 1; animation: fadeIn 1s ease-in;">
		<h1 style="margin: 0; font-size: clamp(16px, 1.8vw, 26px); font-weight: 700; color: white; text-shadow: 1px 1px 3px rgba(0,0,0,0.25); font-family: 'Poppins', 'Arial', sans-serif; letter-spacing: 0.5px; transition: transform 0.3s;">
			<i class="fa fa-plane" style="margin-right: 8px; animation: bounce 2s infinite; color: rgba(255,255,255,0.95); font-size: 22px; display: inline-block; vertical-align: middle;"></i>
			<span class="title-text" style="display:block; flex:1 1 0; min-width:0; text-align:center;"><a href="dashboard.php" style="color: white; text-decoration: none; transition: color 0.3s; display:block; white-space:normal;" onmouseover="this.style.color='#cfeafd'" onmouseout="this.style.color='white'"><?php echo isset($page_title) ? htmlentities($page_title) : 'Hệ thống quản lý đặt tour'; ?></a></span>
		</h1>
	</div>

	<div class="profile_details w3l" style="position: relative; margin-left: auto; display: flex; align-items: center; min-width: 160px;">
		<ul style="margin: 0; padding: 0; list-style: none;">
			<li class="dropdown profile_details_drop">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false" style="display: flex; align-items: center; color: white; text-decoration: none; padding: 12px 15px; border-radius: 25px; background: rgba(255,255,255,0.1); transition: all 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.1);" onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='scale(1.05)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='scale(1)'">
					<div class="profile_img" style="margin-right: 12px;">
						<span class="prfil-img" style="display: inline-block; width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-blue-light), #e9f7ff); text-align: center; line-height: 45px; box-shadow: 0 3px 8px rgba(0,0,0,0.2); border: 2px solid #d0e8ff; transition: transform 0.3s;" onmouseover="this.style.transform='rotate(10deg)'" onmouseout="this.style.transform='rotate(0deg)'">
							<img src="images/User-icon.png" alt="User" style="width: 35px; height: 35px; border-radius: 50%;">
						</span>
					</div>
					<div class="user-name" style="text-align: left;">
						<p style="margin: 0; font-size: 16px; font-weight: bold;">Tài khoản</p>
						<span style="font-size: 13px; opacity: 0.9;">Quản trị viên</span>
					</div>
				</a>
				<ul class="dropdown-menu drp-mnu" style="left: auto; right: 0; min-width: 220px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); border: none; margin-top: 10px; animation: slideDown 0.3s ease;">
<li><a href="change-password.php" style="padding: 12px 18px; display: block; color: #333; text-decoration: none; transition: background 0.3s; border-radius: 5px;" onmouseover="this.style.background='#e9f7ff'" onmouseout="this.style.background='transparent'"><i class="glyphicon glyphicon-cog" style="margin-right: 12px; color: var(--primary-blue);"></i> Đổi mật khẩu</a></li>
					<li><a href="logout.php" style="padding: 12px 18px; display: block; color: #333; text-decoration: none; transition: background 0.3s; border-radius: 5px;" onmouseover="this.style.background='#e9f7ff'" onmouseout="this.style.background='transparent'"><i class="glyphicon glyphicon-off" style="margin-right: 12px; color: var(--primary-blue);"></i> Đăng xuất</a></li>
				</ul>
			</li>
		</ul>
	</div>

	<div class="clearfix"></div>
</div>

<style>
:root { --primary-blue: #007bff; --primary-blue-dark: #0056b3; --primary-blue-light: #cfeafd; }
.header-main { padding: 20px 30px; display: flex; align-items: center; position: relative; }
.logo-w3-agile { display: flex; align-items: center; justify-content: center; flex: 1; background: transparent !important; padding: 0 !important; box-shadow: none !important; }
/* Title: responsive size, centered, single-line (nowrap) and reserve space for profile */
.logo-w3-agile h1 { margin: 0; display:flex; align-items:center; gap:6px; flex-wrap:nowrap; font-family: 'Poppins', 'Arial', sans-serif; font-weight: 700; font-size: clamp(16px, 1.8vw, 26px); letter-spacing: 0.5px; color: white; text-shadow: 1px 1px 3px rgba(0,0,0,0.25); transition: transform 0.3s; white-space: nowrap; overflow: hidden; max-width: calc(100% - 160px); text-align: center; }
.logo-w3-agile h1 .title-text { flex:1 1 0; min-width:0; display:block; max-width:100%; overflow: hidden; }
.logo-w3-agile h1 .title-text a { display:block; white-space:nowrap; text-align:center; overflow: hidden; text-overflow: ellipsis; max-width:100%; }
.logo-w3-agile h1 .fa-plane { flex:0 0 auto; font-size: 22px; }
.logo-w3-agile h1 a { background: transparent !important; padding: 0 !important; border-radius: 0 !important; box-shadow: none !important; color: inherit; text-decoration: none; transition: color 0.3s; display: inline-block; text-transform: uppercase; }
.profile_details { min-width: 200px; display: flex; align-items: center; justify-content: flex-end; }
.logo-w3-agile h1 a:hover { color: var(--primary-blue-light); }
/* Make profile part part of the flow and reserve space */
.profile_details { min-width: 160px; display: flex; align-items: center; justify-content: flex-end; }
/* Fallback: if any inner element adds a box, force it transparent */
.logo-w3-agile * { background: transparent !important; box-shadow: none !important; }
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-6px); }
    60% { transform: translateY(-3px); }
}
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">