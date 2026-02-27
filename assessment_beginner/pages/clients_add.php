<?php
include "../db.php";
 
$message = "";
 
if (isset($_POST['save'])) {
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
 
  if ($full_name == "" || $email == "") {
    $message = "Name and Email are required!";
  } else {
    $sql = "INSERT INTO clients (full_name, email, phone, address)
            VALUES ('$full_name', '$email', '$phone', '$address')";
    mysqli_query($conn, $sql);
    header("Location: clients_list.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add Client</title></head>
<body>
<?php include "../nav.php"; ?>
 
<h2>Add Client</h2>
<p style="color:red;"><?php echo $message; ?></p>
 
<form method="post">
  <label>Full Name*</label><br>
  <input type="text" name="full_name"><br><br>
 
  <label>Email*</label><br>
  <input type="text" name="email"><br><br>
 
  <label>Phone</label><br>
  <input type="text" name="phone"><br><br>
 
  <label>Address</label><br>
  <input type="text" name="address"><br><br>
 
  <button type="submit" name="save">Save</button>
</form>
</body>
</html>

<style>
    body{
        font-family:Arial, sans-serif;
        background-color: #7AAACE;
    }

    h2{
        text-align: center;
        font-size: 32px;
        padding:6px;
    }

    form{
        width:100%;
        max-width: 400px;
        margin: 20px auto;
        background: #F7F8F0;
        padding: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        border-radius: 8px
    }

    input{
      width:100%;
      padding:10px;
      border:1px solid #ddd;
      border-radius:4px;
      font-size:16px;
    }

    button{
      width:100%;
      padding:12px;
      background-color: #355872;
      color:white;
      border:none;
      border-radius:4px;
      font-size:16px;
      cursor:pointer;
    }

    button:hover{
      background-color: #2C4561;
    }

    label[for="full_name"]::after{
      content:"*";
      color:red;
    }
</style>