<?php
include "../db.php";
$result = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_id DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Clients</title></head>
<body>
<?php include "../nav.php"; ?>
 
<h2>Clients</h2>
<p><a href="clients_add.php">+ Add Client</a></p>
 
<table class="table-box" border="1" cellpadding="8">
  <tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
  </tr>
  <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?php echo $row['client_id']; ?></td>
      <td><?php echo $row['full_name']; ?></td>
      <td><?php echo $row['email']; ?></td>
      <td><?php echo $row['phone']; ?></td>
      <td>
        <a href="clients_edit.php?id=<?php echo $row['client_id']; ?>">Edit</a>
      </td>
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
        padding: 6px;
    }

    .table-box{
        width: 80%;
        margin: 20px auto;
        background: #F7F8F0;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .table-box th{
        background-color: #355872;
        color: white;
    }
</style>


