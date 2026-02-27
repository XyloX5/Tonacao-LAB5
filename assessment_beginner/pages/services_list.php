<?php
include "../db.php";
$result = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Services</title></head>
<body>
<?php include "../nav.php"; ?>
 
<h2>Services</h2>
 
<table class="table_list" border="1" cellpadding="8">
  <tr>
    <th>ID</th><th>Name</th><th>Rate</th><th>Active</th><th>Action</th>
  </tr>
  <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?php echo $row['service_id']; ?></td>
      <td><?php echo $row['service_name']; ?></td>
      <td>₱<?php echo number_format($row['hourly_rate'],2); ?></td>
      <td><?php echo $row['is_active'] ? "Yes" : "No"; ?></td>
      <td><a href="services_edit.php?id=<?php echo $row['service_id']; ?>">Edit</a></td>
    </tr>
  <?php } ?>
</table>
</body>
</html>

<style>
    body{
        font-family:Arial, sans-serif;
        background-color: #7AAACE;
    }

    h2{
        text-align: center;
        font-size:32px;
        padding:6px;
    }

    .table_list{
        width:100%;
        max-width:400px;
        margin:20px auto;
        background: #F7F8F0;
        padding:30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        border-radius:8px;
    }

    .table_list th{
        background-color: #355872;
        color: white;
    }
</style>