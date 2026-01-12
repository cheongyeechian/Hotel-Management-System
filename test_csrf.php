<?php
// Debug script to test CSRF form submission
session_start();
include 'config.php';

echo "<h2>CSRF Test Debug</h2>";
echo "<pre>";

echo "POST Data:\n";
print_r($_POST);

echo "\n\nSession Data:\n";
print_r($_SESSION);

if (isset($_POST['guestdetailsubmit'])) {
    echo "\n\nForm submitted!\n";
    
    $Name = $_POST['Name'] ?? '';
    $Email = $_POST['Email'] ?? '';
    $Country = $_POST['Country'] ?? '';
    $Phone = $_POST['Phone'] ?? '';
    $RoomType = $_POST['RoomType'] ?? '';
    $Bed = $_POST['Bed'] ?? '';
    $NoofRoom = $_POST['NoofRoom'] ?? '';
    $Meal = $_POST['Meal'] ?? '';
    $cin = $_POST['cin'] ?? '';
    $cout = $_POST['cout'] ?? '';
    
    echo "Name: $Name\n";
    echo "Email: $Email\n";
    echo "Country: $Country\n";
    
    if($Name == "" || $Email == "" || $Country == ""){
        echo "ERROR: Validation failed - missing required fields\n";
    } else {
        echo "Validation passed\n";
        $sta = "NotConfirm";
        
        // Fix the datediff function - MySQL syntax
        $sql = "INSERT INTO roombook(Name,Email,Country,Phone,RoomType,Bed,NoofRoom,Meal,cin,cout,stat,nodays) VALUES ('$Name','$Email','$Country','$Phone','$RoomType','$Bed','$NoofRoom','$Meal','$cin','$cout','$sta',DATEDIFF('$cout','$cin'))";
        
        echo "\nSQL Query:\n$sql\n\n";
        
        $result = mysqli_query($conn, $sql);
        
        if ($result) {
            echo "SUCCESS: Booking inserted! ID: " . mysqli_insert_id($conn) . "\n";
        } else {
            echo "ERROR: " . mysqli_error($conn) . "\n";
        }
    }
} else {
    echo "No form submission detected\n";
}

echo "</pre>";
?>

