<?php
include("about_me.php");
echo "EX03<br/>"; // 修正：補上結尾的雙引號

$link =
    mysqli_connect("localhost", "root", "", "myschool")
    or die("failed to connect to MySQL database!<br/>");

echo "Connected database successfully!<br/>";

$sql = "SELECT * FROM students"; // SQL query string
echo "SQL query string $sql <br/>";

if ($result = mysqli_query($link, $sql)) {
    echo "Student data from myschool:<br/>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo $row["sno"] . "-" . $row["name"] . "<br/>";
    }
    mysqli_free_result($result);
}
mysqli_close($link);
?>