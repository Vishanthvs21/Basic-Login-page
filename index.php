<?php
session_start();
if(isset($_session['user'])){
    header("Location: dashboard.php");
}else{
    header("Location: login.php");
}
exit;