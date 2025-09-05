<?php
  include('connect.php');

  // SHIvam Kumar SAhu

  if(isset($_POST['formSubmit'])){
    $name = $_POST['name'];
    $image = $_FILES['image']['name'];
    $tempName = $_FILES['image']['tmp_name'];

    $extension = ['jpg', 'png', 'webp', 'jpeg'];

    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $targetPath = "upload/" . $image;
    
    if(in_array($ext, $extension)){
        if (uploadImage($tempName, $targetPath)) {
            $sql = "INSERT INTO category (name, image) VALUES ('$name', '$targetPath')";
            if (mysqli_query($conn, $sql)) {
                header('location:index.php');
            } else {
                echo "Data insertion failed: " . mysqli_error($conn);
            }
        } else {
            echo "Failed to move uploaded file. Error code: " . $_FILES['image']['error'];
        }
    }else{
        echo "Extension not acceptable.";
    }
  }

  function sum($first, $second){
    return $first+$second;
  }

  function substract($first, $second){
    return $first-$second;
  }

  function multiplication($first, $second){
    return $first*$second;
  }

  function uploadImage($tempName, $targetPath){
        return move_uploaded_file($tempName, $targetPath);
  }

?>