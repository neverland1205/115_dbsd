<?php  //123
require("about_me.php");
echo "W14 EX03<br/>";
echo "<HR>";

$sql = "SELECT * FROM students";

if (isset($_POST["Query"])) {
    // 取得 SQL 指令
    $sql = trim($_POST["Sql"]);
    if (function_exists("get_magic_quotes_gpc") && get_magic_quotes_gpc()) {
        $sql = stripslashes($sql);
    }

    echo "SQL指令:<b>" . htmlspecialchars($sql, ENT_QUOTES, "UTF-8") . "</b><br/>";

    $link = @new mysqli("localhost", "root", "", "myschool_c113181108");
    if ($link->connect_errno) {
        echo "連線錯誤代碼: " . $link->connect_errno . "<br/>";
        echo "連線錯誤訊息: " . htmlspecialchars($link->connect_error, ENT_QUOTES, "UTF-8") . "<br/>";
    } else {
        $link->set_charset("utf8mb4");
        $result = @$link->query($sql);

        if ($link->errno != 0) {
            echo "錯誤代碼: " . $link->errno . "<br/>";
            echo "錯誤訊息: " . htmlspecialchars($link->error, ENT_QUOTES, "UTF-8") . "<br/>";
        } elseif ($result instanceof mysqli_result) {
            echo "<br/><table border=1>";
            echo "<tr>";
            while ($meta = $result->fetch_field()) {
                echo "<td>" . htmlspecialchars($meta->name, ENT_QUOTES, "UTF-8") . "</td>";
            }
            echo "</tr>";

            $total_fields = $result->field_count;
            while ($rows = $result->fetch_array(MYSQLI_NUM)) {
                echo "<tr>";
                for ($i = 0; $i < $total_fields; $i++) {
                    echo "<td>" . htmlspecialchars((string)$rows[$i], ENT_QUOTES, "UTF-8") . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";

            $total_records = $result->num_rows;
            echo "記錄總數: $total_records 筆<br/><br/>";
            $result->free();
        } else {
            echo "<br/>指令執行成功，影響筆數: " . $link->affected_rows . " 筆<br/><br/>";
        }

        $link->close();
    }
}
?>

<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>">
    <textarea name="Sql" cols="50" rows="4"><?php echo htmlspecialchars($sql, ENT_QUOTES, "UTF-8"); ?></textarea><br/>
    <input type="submit" name="Query" value="OK">
</form>