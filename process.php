<?php
    extract($_REQUEST);
    $file=fopen("formdata.html", "a");

    fwrite($file, "Name: "."&nbsp;");
    fwrite($file, $name."<br>");
    fwrite($file, "Email: "."&nbsp;");
    fwrite($file, $email."<br>");
    fwrite($file, "Message: "."&nbsp;");
    fwrite($file, $message."<br>"."<br>"."<br>");
    fclose($file);
    header("location: contact.html#submitted");
?>