<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "assessment_db";
 
$conn = mysqli_connect($host, $user, $pass, $dbname);
 
if (!$conn) {
  die("Database connection failed: " . mysqli_connect_error());
}
?>

<style>
  html{
    font-family: Arial, sans-serif;
    background-color: #7AAACE;
  }

  h2{
    text-align: center;
    font-size: 32px;
    padding: 6px;
  }

  .dashboard-box{
    font-size: 18px;
    width: 400px;
    margin: 40px auto;
    background: #F7F8F0;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  }

  ul{
    font-size: 18px;
    list-style: circle;
    padding: 5px 20px;
  }

  ul li{
    padding: 4px 0;
    border-bottom: 1px solid #355872;
  }

  p{
    text-align: center;
    font-size: 16px;
    color: black;
  }

  .linksss a{
    color: #d9e3ec;
  }

  .nav-box{
    background: #1e5799;
    padding: 15px 0px;
    display: flex;
    gap: 40px;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  }

  .nav-box a{
    color: white;
    text-decoration: none;
    font-size: 18px;
    font-weight: bold;
    padding: 8px 12px;
  }

  .nav-box a:hover{
    background-color: rgba(255,255,255,0.2);
    transform: translateY(-2px);
    text-decoration: underline;
  }

</style>
