<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
{    
    header('location:index.php');
}
else{ 
    // Code for replying to help request
    if(isset($_POST['reply']))
    {
        $eid=intval($_GET['eid']);
        $traloi=$_POST['traloi'];
        
        $sql = "UPDATE trogiup SET traloi=:traloi, ngaytraloi=CURRENT_TIMESTAMP WHERE id_trogiup=:eid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':traloi',$traloi, PDO::PARAM_STR);
        $query->bindParam(':eid',$eid, PDO::PARAM_STR);
        $query->execute();
        
        $msg="Đã gửi phản hồi thành công";
    }
    ?>
    <!DOCTYPE HTML>
    <html>
    <head>
        <title>Quản lý yêu cầu hỗ trợ</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
        <link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
        <link href="css/style.css" rel='stylesheet' type='text/css' />
        <link rel="stylesheet" href="css/morris.css" type="text/css"/>
        <link href="css/font-awesome.css" rel="stylesheet"> 
        <script src="js/jquery-2.1.4.min.js"></script>
        <link rel="stylesheet" type="text/css" href="css/table-style.css" />
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="css/basictable.css" />
        <script type="text/javascript" src="js/jquery.basictable.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
        <script src="http://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.semanticui.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.3.1/semantic.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.3.1/semantic.min.css">
        <script type="text/javascript">
            $(document).ready(function() {
                var dt= $('#table').DataTable({
                    "dom": '<"pull-right"f>t<"row mt-1" <"col-sm-3" l><"col-sm-6" <"pull-right" p>>>',
                    "language": {
                        "lengthMenu": "Hiển thị _MENU_ trên 1 trang",
                        "zeroRecords": "Không tìm thấy nội dung cần tìm",
                        "infoEmpty": "Chưa có nội dung",
                        "infoFiltered": "(filtered from _MAX_ total records)",
                        "sSearch":"Tìm kiếm",
                        "oPaginate": {
                            "sFirst": "Đầu",
                            "sPrevious": "Trước",
                            "sNext": "Tiếp",
                            "sLast": "Cuối"
                        }
                    }
                });
            });
        </script>
        <style>
            .errorWrap {
                padding: 10px;
                margin: 0 0 20px 0;
                background: #fff;
                border-left: 4px solid #dd3d36;
                -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
                box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            }
            .succWrap{
                padding: 10px;
                margin: 0 0 20px 0;
                background: #fff;
                border-left: 4px solid #5cb85c;
                -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
                box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            }
            .logo-w3-agile{
                background-color: #1B93E1 !important;
            }
            .btn-primary {
                background-color: #1B93E1 !important;
            }
            table th{
                background-color: #1B93E1;
            }
            .reply-box {
                margin-top: 20px;
                padding: 15px;
                border: 1px solid #ddd;
                border-radius: 5px;
                background-color: #f9f9f9;
            }
        </style>
    </head> 
    <body>
        <div class="page-container">
            <div class="left-content">
                <div class="mother-grid-inner">
                    <?php $page_title = 'Quản lý yêu cầu hỗ trợ'; include('includes/header.php');?>
                    <div class="clearfix"> </div>    
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Trang chủ</a><i class="fa fa-angle-right"></i>Quản lý yêu cầu hỗ trợ</li>
                </ol>
                <div class="agile-grids">    
                    <?php if($error){?><div class="errorWrap"><strong>Lỗi</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                    else if($msg){?><div class="succWrap"><strong>Thành công</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                    <div class="agile-tables">
                        <div class="w3l-table-info">
                            <table id="table">
                                <thead>
                                    <tr>
                                        <th>Mã yêu cầu</th>
                                        <th>Email người gửi</th>
                                        <th>Chủ đề</th>
                                        <th>Nội dung</th>
                                        <th>Ngày gửi</th>
                                        <th>Trả lời</th>
                                        <th>Ngày trả lời</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT * FROM trogiup ORDER BY ngaygui DESC";
                                    $query = $dbh -> prepare($sql);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);

                                    if($query->rowCount() > 0)
                                    {
                                        foreach($results as $result)
                                        {                ?>        
                                            <tr>
                                                <td>#HELP-<?php echo htmlentities($result->id_trogiup);?></td>
                                                <td><?php echo htmlentities($result->emailgui);?></td>
                                                <td><?php echo htmlentities($result->chude);?></td>
                                                <td><?php echo htmlentities($result->noidung);?></td>
                                                <td><?php echo date("d-m-Y H:i", strtotime($result->ngaygui)); ?></td>
                                                <td><?php echo htmlentities($result->traloi);?></td>
                                                <td>
                                                    <?php 
                                                    if($result->ngaytraloi != "0000-00-00 00:00:00") {
                                                        echo date("d-m-Y H:i", strtotime($result->ngaytraloi)); 
                                                    } else {
                                                        echo "Chưa trả lời";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php if(empty($result->traloi)) { ?>
                                                        <a href="manageissues.php?eid=<?php echo htmlentities($result->id_trogiup);?>#reply-form">
                                                            <button type="button" class="btn btn-primary">Trả lời</button>
                                                        </a>
                                                    <?php } else { ?>
                                                        <button type="button" class="btn btn-success" disabled>Đã trả lời</button>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } }?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Reply Form -->
                        <?php if(isset($_GET['eid'])) { 
                            $eid=intval($_GET['eid']);
                            $sql = "SELECT * FROM trogiup WHERE id_trogiup=:eid";
                            $query = $dbh->prepare($sql);
                            $query->bindParam(':eid',$eid, PDO::PARAM_STR);
                            $query->execute();
                            $result=$query->fetch(PDO::FETCH_OBJ);
                            ?>
                            <div class="reply-box" id="reply-form">
                                <h3>Trả lời yêu cầu #HELP-<?php echo htmlentities($result->id_trogiup);?></h3>
                                <form method="post">
                                    <div class="form-group">
                                        <label>Chủ đề:</label>
                                        <input type="text" class="form-control" value="<?php echo htmlentities($result->chude);?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Nội dung yêu cầu:</label>
                                        <textarea class="form-control" rows="3" readonly><?php echo htmlentities($result->noidung);?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Nội dung trả lời:</label>
                                        <textarea class="form-control" name="traloi" rows="5" required></textarea>
                                    </div>
                                    <button type="submit" name="reply" class="btn btn-primary">Gửi trả lời</button>
                                    <a href="manageissues.php" class="btn btn-default">Hủy bỏ</a>
                                </form>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <?php include('includes/footer.php');?>
            </div>
            <?php include('includes/sidebarmenu.php');?>
            <div class="clearfix"></div>        
        </div>
        <script src="js/jquery.nicescroll.js"></script>
        <script src="js/scripts.js"></script>
        <script src="js/bootstrap.min.js"></script> 
    </body>
    </html>
<?php } ?>