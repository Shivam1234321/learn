
<?php
  include('connect.php');
  include('code.php');
?>

<form action="code.php" method="POST" enctype="multipart/form-data">
    <label for="">Name</label>
    <input type="text" name="name">
    <br/><br/>
    <label for="">Image</label>
    <input type="file" name="image" id="image" accept="image/*">
    <br/><br/>

    <button type="submit" name="formSubmit">Submit</button>
</form>


<table style="border: 1px solid; ">
    <tr>
        <th>Name</th>
        <th>Image</th>
    </tr>
    <?php
      $sql = "SELECT * FROM category";
      $result = mysqli_query($conn, $sql);
      
      if ($result->num_rows) {
            while ($data = mysqli_fetch_array($result)) {
                echo '<tr>
                    <td>'.$data['name'].'</td>
                    <td><img src="'.$data['image'].'" height="100"></td>
                </tr>';
            }
       } else { 
            echo '<tr>
                    <td colspan="2">Data not found</td>
                </tr>';
       }
    ?>
</table>