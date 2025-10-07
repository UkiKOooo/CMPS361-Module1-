<html>
<head>
    <title>first Php Page</title>
    <style>
        body{
            font-family: Arial,Helvetica,sans-serif;
            background-color:#f4f4f4;
            color:#333;
            text-align:center; /* 这个样式现在可以应用到 <h1> 了 */
            margin-top:50px;
        }
    </style>
</head>
<body> <?php
    // --- 调试代码：请保留，直到看到输出为止 ---
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    // ----------------------------------------

    // 你的代码
    $name = "Chen";
    
    // **重点：将 $name 包装在一个 <h1> 标签内**
    echo "<h1>" . $name . "</h1>";
?>

</body> </html>