<?php
$cookie_name = "user";
$cookie_value = "mahasiswa";
$expiration_time = time() + (3600); // Cookie berlaku selama 1 jam (3600 detik)
$cookie_path = "/"; // Cookie tersedia di seluruh situs web

setcookie($cookie_name, $cookie_value, $expiration_time, $cookie_path);
?>
<html>
<body>
<?php
if(!isset($_COOKIE[$cookie_name])) {
    echo "Cookie bernama '" . $cookie_name . "' belum diatur!";
} else {
    echo "Cookie '" . $cookie_name . "' telah diatur!<br>";
    echo "Nilainya adalah: " . $_COOKIE[$cookie_name]; // Mengakses nilai cookie
}
?>
</body>
</html>
