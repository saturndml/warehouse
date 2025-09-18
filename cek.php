<?php
//jika belum ingin

if(isset($_SESSION['log'])){

} else {
    header('location:log.php');
}
?>