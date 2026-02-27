<?php
include "../db.php";
$id = $_GET['id'];
 
$get = mysqli_query($conn, "SELECT * FROM services WHERE service_id = $id");
$service = mysqli_fetch_assoc($get);
 
if (isset($_POST['update'])) {
  $name = $_POST['service_name'];
  $desc = $_POST['description'];
  $rate = $_POST['hourly_rate'];
  $active = $_POST['is_active'];
 
  mysqli_query($conn, "UPDATE services
    SET service_name='$name', description='$desc', hourly_rate='$rate', is_active='$active'
    WHERE service_id=$id");
 
  header("Location: services_list.php");
  exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Service</title></head>
<body>
<?php include "../nav.php"; ?>
 
<h2>Edit Service</h2>
 
<form method="post">
  <label>Service Name</label><br>
  <input type="text" name="service_name" value="<?php echo $service['service_name']; ?>"><br><br>
 
  <label>Description</label><br>
  <textarea name="description" rows="4" cols="40"><?php echo $service['description']; ?></textarea><br><br>
 
  <label>Hourly Rate</label><br>
  <input type="text" name="hourly_rate" value="<?php echo $service['hourly_rate']; ?>"><br><br>
 
  <label>Active</label><br>
  <select name="is_active">
    <option value="1" <?php if($service['is_active']==1) echo "selected"; ?>>Yes</option>
    <option value="0" <?php if($service['is_active']==0) echo "selected"; ?>>No</option>
  </select><br><br>
 
  <button type="submit" name="update">Update</button>
</form>
</body>
</html>

<style>
    body{
        font-fammilt:Arial, sans-serif;
        background-color: #7aaace;
    }

    h2{
        text-allign: center;
        font-size:32px;
        padding:6px;
       }
    
    form{
        width:100%;
        max-width:400px;
        margin:20px auto;
        background: #F7F8F0;
        padding:30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        border-radius:8px;
    }

    input{
        width:100%;
        padding:10px;
        vorder:1px solid #ddd;
        border-radius:4px;
        font-size:16px;
    }

    textarea{
        width:100%;
        padding:10px;
        vorder:1px solid #ddd;
        border-radius:4px;
        font-size:16px;
    }

    button{
        width:100%;
        padding:12px;
        background-color:#355873;
        color:white;
        vorder:none;
        border-radius:4px;
        font-size:16px;
        cursor:pointer;
    }

    button:hover{
        background-color:#2C4561;
    }

    select{
        width:18%;
        padding:12px;
        background-color:#355873;
        color:white;
        vorder:none;
        border-radius:4px;
        font-size:16px;
        cursor:pointer;
    }

</style>