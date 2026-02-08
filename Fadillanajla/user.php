<?php
// ===============================
// KONEKSI DATABASE
// ===============================
$conn = mysqli_connect("localhost", "root", "", "akademikk");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ===============================
// CREATE TABLE user
// ===============================
$sql_create = "
CREATE TABLE IF NOT EXISTS user (
  user_id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(254) NOT NULL,
  email VARCHAR(50) NOT NULL,
  token CHAR(128) DEFAULT NULL,
  status CHAR(1) DEFAULT NULL,
  last_login DATETIME NULL,
  PRIMARY KEY (user_id),
  UNIQUE KEY username (username),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=latin1
";

if (mysqli_query($conn, $sql_create)) {
    echo "Tabel user berhasil dibuat<br>";
} else {
    echo "Gagal buat tabel: " . mysqli_error($conn) . "<br>";
}

// ===============================
// INSERT DATA USER
// ===============================
$sql_insert = "
INSERT INTO user (user_id, username, password, email, token, status, last_login)
VALUES ( 1,'admin','21232f297a57a5a743894a0e4a801fc3','fadillanajla864@gmail.com','00f453a6842f1883ca3be7b31a6626f0','1',NULL)";

if (mysqli_query($conn, $sql_insert)) {
    echo "Data admin berhasil ditambahkan";
} else {
    echo "Data gagal ditambahkan: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
