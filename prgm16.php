<html>
<body>

<h2>Electricity Bill Calculator</h2>

<?php
$name = $consumer = "";
$units = "";
$errors = [];

function clean($d){
    return htmlspecialchars(stripslashes(trim($d)));
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = clean($_POST["name"]);
    $consumer = clean($_POST["consumer"]);
    $units = clean($_POST["units"]);

    if($name=="") $errors[]="Name required";
    if($consumer=="") $errors[]="Consumer number required";
    if($units=="" || !is_numeric($units) || $units<0) $errors[]="Enter valid units";

    if(empty($errors)){
        if($units<=100) $amount = $units*5;
        elseif($units<=200) $amount = (100*5) + ($units-100)*7.5;
        else $amount = (100*5) + (100*7.5) + ($units-200)*10;

        echo "<h3>Bill Details</h3>";
        echo "Name: $name<br>";
        echo "Consumer No: $consumer<br>";
        echo "Units: $units<br>";
        echo "Total Bill: Rs. $amount<br><br>";
        echo "<a href=''>Calculate Again</a>";
        exit();
    }
}

if(!empty($errors)){
    echo "<ul>";
    foreach($errors as $e){
        echo "<li>$e</li>";
    }
    echo "</ul>";
}
?>

<form method="post" action="">
    Name:<br>
    <input type="text" name="name" value="<?php echo $name; ?>"><br><br>

    Consumer Number:<br>
    <input type="text" name="consumer" value="<?php echo $consumer; ?>"><br><br>

    Units Used:<br>
    <input type="text" name="units" value="<?php echo $units; ?>"><br><br>

    <input type="submit" value="Calculate">
</form>

</body>
</html>
