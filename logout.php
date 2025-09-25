<?php
session_start();
session_destroy();
header("Location: kode.php");
exit;
