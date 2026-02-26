<div class="sidebar-menu">
    <header class="logo1">
        <a href="#" class="sidebar-icon"> <span class="fa fa-bars"></span> </a> 
    </header>
    <div style="border-top:1px solid rgba(255, 255, 255, 0.1)"></div>
    <div class="menu">
        <ul id="menu">
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            
            <li class="menu-academico">
                <a href="#"><i class="fas fa-suitcase-rolling"></i><span>Quản lý Tour</span> <span class="fa fa-angle-right" style="float: right"></span></a>
                <ul class="menu-academico-sub">
                    <li><a href="create-package.php">Tạo tour mới</a></li>
                    <li><a href="manage-packages.php">Danh sách tour</a></li>
                </ul>
            </li>

            <li class="menu-academico">
                <a href="#"><i class="fas fa-newspaper"></i><span>Quản lý Blog</span> <span class="fa fa-angle-right" style="float: right"></span></a>
                <ul class="menu-academico-sub">
                    <li><a href="create-blog.php">Tạo bài viết</a></li>
                    <li><a href="manage-blog.php">Danh sách bài viết</a></li>
                </ul>
            </li>

            <li class="menu-academico">
                <a href="#"><i class="fas fa-map-marked-alt"></i><span>Quản lý Tỉnh</span> <span class="fa fa-angle-right" style="float: right"></span></a>
                <ul class="menu-academico-sub">
                    <li><a href="create-province.php">Thêm tỉnh</a></li>
                    <li><a href="manage-province.php">Danh sách tỉnh</a></li>
                </ul>
            </li>

            <li><a href="manage-bookings.php"><i class="fas fa-file-invoice-dollar"></i><span>Hóa đơn</span></a></li>
            
            <li><a href="manage-users.php"><i class="fa fa-users"></i><span>Người dùng</span></a></li>

            <li><a href="manageissues.php"><i class="fas fa-question-circle"></i><span>Trợ giúp</span></a></li>
            
            <li><a href="manage-pages.php"><i class="fas fa-file-alt"></i><span>Văn bản</span></a></li>
            
            <li class="menu-academico">
                <a href="#"><i class="fas fa-user-cog"></i><span>Tài khoản</span> <span class="fa fa-angle-right" style="float: right"></span></a>
                <ul class="menu-academico-sub">
                    <li><a href="change-password.php">Đổi mật khẩu</a></li>
                    <li><a href="logout.php">Đăng xuất</a></li>
                </ul>
            </li>
        </ul>
    </div>
</div>

<style>
.sidebar-menu {
    width: 250px;
    background: #2c3e50;
    position: fixed;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 1000;
    transition: all 0.3s;
}

.sidebar-menu .logo1 {
    padding: 15px;
    background: #34495e;
    text-align: center;
}

.sidebar-menu .menu {
    padding: 20px 0;
}

.sidebar-menu ul#menu {
    padding: 0;
    margin: 0;
    list-style: none;
}

.sidebar-menu ul#menu > li {
    position: relative;
}

.sidebar-menu ul#menu > li > a {
    display: block;
    padding: 12px 20px;
    color: #b8c7ce;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s;
}

.sidebar-menu ul#menu > li > a:hover,
.sidebar-menu ul#menu > li > a.active {
    background: #1a2226;
    color: #fff;
}

.sidebar-menu ul#menu > li > a > i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
}

/* Submenu styles */
.sidebar-menu .menu-academico-sub {
    display: none;
    padding: 0;
    margin: 0;
    background: #2c3e50;
    list-style: none;
}

.sidebar-menu .menu-academico-sub li a {
    display: block;
    padding: 10px 20px 10px 40px;
    color: #b8c7ce;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.3s;
}

.sidebar-menu .menu-academico-sub li a:hover {
    background: #1a2226;
    color: #fff;
}

.sidebar-menu .fa-angle-right {
    transition: transform 0.3s;
}

/* Hover effect for menu items with submenu */
.sidebar-menu .menu-academico:hover .menu-academico-sub {
    display: block;
}

.sidebar-menu .menu-academico:hover .fa-angle-right {
    transform: rotate(90deg);
}

/* Active menu item */
.sidebar-menu ul#menu > li.active > a {
    background: #1a2226;
    color: #fff;
    border-left: 3px solid #3c8dbc;
}
</style>

<script>
$(document).ready(function() {
    // Close sidebar on mobile
    $('.sidebar-icon').click(function() {
        $('.sidebar-menu').toggleClass('collapsed');
        $('.main-content').toggleClass('expanded');
    });
});
</script>