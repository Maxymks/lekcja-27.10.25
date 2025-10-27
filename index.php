<?php 

$mySQLconnect = new mysqli("localhost","root", "", "crud");

if ($mySQLconnect->connect_error)  {
    echo "Wystapił Błąd i nie udało się 
    połączyć z bazą dannych:". 
    $mySQLconnect->connect_error;

}else{
    echo "połączono z bazą danych!  </br>";
    
    $sql = 'SELECT * FROM users';
    $result = $mySQLconnect->query($sql);

}

?> 

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud php</title>
</head>
<body>
    <main>
<?php
if ($result) { 
    while($row = mysqli_fetch_assoc
    ($result)) {
        echo 
        '<div class="user-card">'. 
        '<img src="' . $row
        ['avatar'] .  '">' . 
        '<span>' . $row['name'] . 
        '</span>' . 
        '<span>' . $row 
        ['lastname'] . '</span>' . 
        '</diV>';
    }
}
?>


</main>
<style>  
</style>
</body>
</html>