<?php
class Ketnoi{
    public function ketnoi(){
        return mysqli_connect("localhost", "root", "", "qlphongkham1");
    }
    public function dongketnoi($con){
        if ($con) $con->close();
    }
}
?>