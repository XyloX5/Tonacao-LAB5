<?php
include "../db.php";
 
$sql = "
SELECT p.*, b.booking_date, c.full_name
FROM payments p
JOIN bookings b ON p.booking_id = b.booking_id
JOIN clients c ON b.client_id = c.client_id
ORDER BY p.payment_id DESC
";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Payments</title></head>
<body>
<?php include "../nav.php"; ?>
 
<h2>Payments</h2>
 
<table class="tablepays" border="1" cellpadding="8">
  <tr>
    <th>ID</th><th>Client</th><th>Booking ID</th><th>Amount</th><th>Method</th><th>Date</th>
  </tr>
  <?php while($p = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?php echo $p['payment_id']; ?></td>
      <td><?php echo $p['full_name']; ?></td>
      <td><?php echo $p['booking_id']; ?></td>
      <td>₱<?php echo number_format($p['amount_paid'],2); ?></td>
      <td><?php echo $p['method']; ?></td>
      <td><?php echo $p['payment_date']; ?></td>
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
        font-size: 32px;
        padding:6px;
    }

    .tablepays{
        width: 80%;
        margin: 20px auto;
        background: #F7F8F0;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .tablepays th{
        background-color: #355872;
        color: white;
    }
</style>