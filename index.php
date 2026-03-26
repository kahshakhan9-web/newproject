<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
//index-array
$DATA = array("asim",20,"asim@gmail.com");
echo $DATA[0];
echo $DATA[1];
echo $DATA[2];

//associative-array
$assoc = array ("brand" => "ford", "model" => "mustang","year" => 2025);
foreach ($assoc as $x => $y){
    echo "<h1>" .$x.":".$y."</h1>"."<br>";
}

echo $assoc ["brand"]."<br>";
echo $assoc ["model"]."<br>";
echo $assoc ["year"]."<br>";

$role = "admin";
$gmail = "admin@gmail.com";
$pass = "admin123";

if ($role ==="admin" && $gmail==="admin@gmail.com" && $pass === "admin123" ){
    // echo "<script>window.location.href='admin.php'</script>";
}
 else{
    echo "error";
 }
?>
</body>
</html>