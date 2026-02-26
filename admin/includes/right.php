<div class="quick-actions">
    <div class="quick-action">
        <a href="create-package.php" class="action-btn">
            <i class="fas fa-plus-circle"></i>
            <span>Thêm tour mới</span>
        </a>
    </div>
    
    <div class="quick-action">
        <a href="create-blog.php" class="action-btn">
            <i class="fas fa-plus-circle"></i>
            <span>Thêm bài viết</span>
        </a>
    </div>
    
    <div class="quick-action">
        <a href="create-province.php" class="action-btn">
            <i class="fas fa-plus-circle"></i>
            <span>Thêm tỉnh</span>
        </a>
    </div>
</div>

<style>
.quick-actions {
    position: fixed;
    right: 20px;
    top: 80px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 999;
}

.quick-action {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.quick-action:hover {
    transform: translateY(-3px);
}

.action-btn {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    text-decoration: none;
    color: #333;
}

.action-btn i {
    font-size: 18px;
    margin-right: 10px;
    color: #3c8dbc;
}

.action-btn span {
    font-size: 14px;
}
</style>