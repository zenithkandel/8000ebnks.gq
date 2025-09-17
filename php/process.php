<?php
    extract($_REQUEST);
    $file=fopen("userdata.txt","a");

    fwrite($file,"Name : ");
    fwrite($file, $username ."\n"."\n");
    fwrite($file,"Email : ");
    fwrite($file, $email ."\n"."\n");
    fwrite($file,"Message : ");
    fwrite($file, $message ."\n"."\n"."\n"."\n");
    fclose($file);
    header("location: file.php");
 ?>