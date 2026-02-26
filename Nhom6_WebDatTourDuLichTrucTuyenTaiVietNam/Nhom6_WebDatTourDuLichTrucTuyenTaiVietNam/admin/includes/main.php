<?php include('includes/thongke.php') ?>

<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h2><i class="fas fa-tachometer-alt"></i> Tổng quan hệ thống</h2>
        <p class="last-update">Cập nhật lúc: <?php echo date('H:i d/m/Y'); ?></p>
    </div>

    <div class="dashboard-cards">
        <div class="card-container">
            <!-- Hóa đơn -->
            <a href="manage-bookings.php" class="dashboard-card blue">
                <div class="card-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlentities($cnt1);?></h3>
                    <p>Hóa đơn</p>
                    <div class="card-footer">Xem chi tiết <i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="card-wave"></div>
            </a>
            
            <!-- Tour -->
            <a href="manage-packages.php" class="dashboard-card green">
                <div class="card-icon">
                    <i class="fas fa-suitcase-rolling"></i>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlentities($goi);?></h3>
                    <p>Tour</p>
                    <div class="card-footer">Xem chi tiết <i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="card-wave"></div>
            </a>
            <!-- Trợ giúp -->
            <a href="manageissues.php" class="dashboard-card purple">
                <div class="card-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlentities($cnt5);?></h3>
                    <p>Trợ giúp</p>
                    <div class="card-footer">Xem chi tiết <i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="card-wave"></div>
            </a>
            
            <!-- Blog -->
            <a href="manage-blog.php" class="dashboard-card teal">
                <div class="card-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlentities($blog);?></h3>
                    <p>Blog</p>
                    <div class="card-footer">Xem chi tiết <i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="card-wave"></div>
            </a>
            
            <!-- Người dùng -->
            <a href="manage-users.php" class="dashboard-card pink">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlentities($cnt);?></h3>
                    <p>Người dùng</p>
                    <div class="card-footer">Xem chi tiết <i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="card-wave"></div>
            </a>
        </div>
    </div>

    <!-- Biểu đồ thống kê -->
    <div class="charts-section">
        <div class="charts-row">
            <!-- Biểu đồ doanh số hóa đơn -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-line"></i> Doanh số hóa đơn theo tháng</h3>
                </div>
                <div class="chart-body">
                    <canvas id="bookingChart"></canvas>
                </div>
            </div>

            <!-- Biểu đồ Top 5 Tour -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-bar-chart"></i> Top 5 Tour được đặt nhiều nhất</h3>
                </div>
                <div class="chart-body">
                    <canvas id="tourChart"></canvas>
                </div>
            </div>
        </div>

        <div class="charts-row">
            <!-- Biểu đồ doanh số theo khu vực -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-map"></i> Doanh số theo khu vực</h3>
                </div>
                <div class="chart-body">
                    <canvas id="regionChart"></canvas>
                </div>
            </div>

            <!-- Biểu đồ phân bố trạng thái -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-pie-chart"></i> Phân bố trạng thái đơn hàng</h3>
                </div>
                <div class="chart-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="charts-row">
            <!-- Biểu đồ doanh số theo điều kiện -->
            <div class="chart-card full-width">
                <div class="chart-header">
                    <h3><i class="fas fa-weather"></i> Hoạt động đặt tour (7 ngày gần đây)</h3>
                </div>
                <div class="chart-body">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-wrapper {
    padding: 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.dashboard-header {
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.dashboard-header h2 {
    font-size: 24px;
    color: #333;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.dashboard-header h2 i {
    color: #1B93E1;
}

.last-update {
    color: #777;
    font-size: 14px;
    margin: 0;
}

.dashboard-cards {
    margin-top: 20px;
}

.card-container {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 25px;
    max-width: 1400px;
    margin: 0 auto;
}

.dashboard-card {
    background: white;
    border-radius: 12px;
    padding: 0;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: #333;
    position: relative;
    overflow: hidden;
    height: 180px;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
}

.card-icon {
    font-size: 28px;
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    position: absolute;
    top: 20px;
    right: 20px;
    transition: all 0.3s ease;
}

.dashboard-card:hover .card-icon {
    transform: scale(1.1);
}

.card-content {
    padding: 25px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    z-index: 2;
}

.card-content h3 {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
    color: #2c3e50;
}

.card-content p {
    margin: 5px 0 0;
    color: #7f8c8d;
    font-size: 16px;
}

.card-footer {
    margin-top: 15px;
    font-size: 14px;
    color: #7f8c8d;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

.dashboard-card:hover .card-footer {
    color: #2c3e50;
    transform: translateX(5px);
}

.card-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 30px;
    background-size: 20px 40px;
    background-image: radial-gradient(circle at 10px -15px, transparent 20px, currentColor 21px);
    opacity: 0.1;
}

/* Card colors */
.blue { color: #3498db; border-top: 4px solid #3498db; }
.green { color: #2ecc71; border-top: 4px solid #2ecc71; }
.orange { color: #e67e22; border-top: 4px solid #e67e22; }
.purple { color: #9b59b6; border-top: 4px solid #9b59b6; }
.teal { color: #1abc9c; border-top: 4px solid #1abc9c; }
.pink { color: #e84393; border-top: 4px solid #e84393; }

.blue .card-icon { background-color: #3498db; }
.green .card-icon { background-color: #2ecc71; }
.orange .card-icon { background-color: #e67e22; }
.purple .card-icon { background-color: #9b59b6; }
.teal .card-icon { background-color: #1abc9c; }
.pink .card-icon { background-color: #e84393; }

/* Responsive */
@media (max-width: 1200px) {
    .card-container {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .card-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .dashboard-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}

@media (max-width: 576px) {
    .card-container {
        grid-template-columns: 1fr;
    }
    
    .dashboard-card {
        height: 160px;
    }
}

/* Charts Section Styles */
.charts-section {
    margin-top: 40px;
}

.charts-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
    margin-bottom: 25px;
}

.chart-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    border-top: 4px solid #3498db;
}

.chart-card.full-width {
    grid-column: 1 / -1;
}

.chart-header {
    padding: 15px 20px;
    border-bottom: 1px solid #f0f0f0;
    background: linear-gradient(135deg, #f8f9fa 0%, #f0f3f7 100%);
}

.chart-header h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 8px;
}

.chart-header i {
    color: #3498db;
    font-size: 16px;
}

.chart-body {
    padding: 15px 20px;
    min-height: 300px;
    position: relative;
    background: #fff;
}

.chart-body canvas {
    max-height: 300px;
}

/* Responsive Charts */
@media (max-width: 1200px) {
    .charts-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .chart-card {
        margin-bottom: 20px;
    }
    
    .chart-header h3 {
        font-size: 14px;
    }
}
</style>

<!-- Chart.js Library from CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js" defer></script>

<script>
function initCharts() {
    if(typeof Chart === 'undefined') {
        setTimeout(initCharts, 500);
        return;
    }
    
    // Màu sắc giống Power BI
    const colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6', '#1abc9c'];
    
    // Chart 1: Booking Chart - Line
    var bookingCtx = document.getElementById('bookingChart');
    if(bookingCtx) {
        new Chart(bookingCtx, {
            type: 'line',
            data: {
                labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 
                         'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'],
                datasets: [{
                    label: 'Doanh số',
                    data: [25000, 35000, 30000, 40000, 50000, 45000, 55000, 60000, 52000, 48000, 42000, 38000],
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.05)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#3498db'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + 'đ';
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Chart 2: Tour Chart - Bar
    var tourCtx = document.getElementById('tourChart');
    if(tourCtx) {
        new Chart(tourCtx, {
            type: 'bar',
            data: {
                labels: ['Hà Nội - Hạ Long', 'TP.HCM - Mekong', 'Đà Nẵng - Hội An', 'Huế - Phong Nha', 'Nha Trang - Ninh'],
                datasets: [{
                    label: 'Số lượng đặt',
                    data: [45, 38, 42, 35, 28],
                    backgroundColor: ['#3498db', '#2ecc71', '#9b59b6', '#e67e22', '#e84393']
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
    
    // Chart 3: Region Chart - Horizontal Bar
    var regionCtx = document.getElementById('regionChart');
    if(regionCtx) {
        new Chart(regionCtx, {
            type: 'bar',
            data: {
                labels: ['Miền Đông', 'Miền Bắc', 'Miền Nam', 'Miền Tây'],
                datasets: [{
                    label: 'Doanh số',
                    data: [120000, 95000, 80000, 65000],
                    backgroundColor: '#3498db'
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
    
    // Chart 4: Status Chart - Doughnut
    var statusCtx = document.getElementById('statusChart');
    if(statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Đã thanh toán', 'Chờ xác nhận', 'Đang xử lý', 'Hoàn thành'],
                datasets: [{
                    data: [45, 20, 15, 20],
                    backgroundColor: ['#2ecc71', '#f39c12', '#3498db', '#9b59b6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    // Chart 5: Activity Chart - Line
    var activityCtx = document.getElementById('activityChart');
    if(activityCtx) {
        new Chart(activityCtx, {
            type: 'line',
            data: {
                labels: ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'],
                datasets: [{
                    label: 'Số đặt hàng',
                    data: [8, 12, 10, 15, 13, 18, 14],
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.05)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#3498db'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
}

// Chạy function khi trang load
if(document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCharts);
} else {
    initCharts();
}

window.addEventListener('load', initCharts);
</script>