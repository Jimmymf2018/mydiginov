
<?php
$path = 'user/assets/Buku_Manual_MyDiginov_Ver.01.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename='.$path);
header('Content-Transfer-Encoding: binary');
header('Accept-Ranges: bytes');

readfile($path);
 