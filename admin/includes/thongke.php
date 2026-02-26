<?php
if(strlen($_SESSION['alogin'])==0) { 
    header('location:index.php');
} else {
    // Count users
    $sql = "SELECT id_nguoidung from nguoidung";
    $query = $dbh->prepare($sql);
    $query->execute();
    $cnt = $query->rowCount();
    
    // Count bookings
    $sql1 = "SELECT id_hoadon from hoadon";
    $query1 = $dbh->prepare($sql1);
    $query1->execute();
    $cnt1 = $query1->rowCount();
    
    // Count feedback
    $sql2 = "SELECT id_gopy from gopy";
    $query2 = $dbh->prepare($sql2);
    $query2->execute();
    $cnt2 = $query2->rowCount();
    
    // Count tours
    $sql3 = "SELECT id_goi from goidulich";
    $query3 = $dbh->prepare($sql3);
    $query3->execute();
    $goi = $query3->rowCount();
    
    // Count help requests
    $sql5 = "SELECT id_trogiup from trogiup";
    $query5 = $dbh->prepare($sql5);
    $query5->execute();
    $cnt5 = $query5->rowCount();
    
    // Count blogs
    $sql = "SELECT id_blog from blog";
    $query = $dbh->prepare($sql);
    $query->execute();
    $blog = $query->rowCount();
}
?>