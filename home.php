<?php 
	session_start();
	if(isset($_SESSION['name']))
	{
		include "layouts/header2.php"; 
		include "config.php"; 
		
		$sql="SELECT * FROM `chat`";

		$query = mysqli_query($conn,$sql);
?>
<style>
  h2{
color:white;
  }
  label{
color:white;
  }
  span{
	  color: #8c64d0ff;
	  font-weight:bold;
  }
  .container {
    margin-top: 3%;
    width: 60%;
    background-color: #eb619fff;
    padding-right:10%;
    padding-left:10%;
  }
  .btn-primary {
    background-color: #da33f0ff;
	}
	.display-chat{
		height:300px;
		background-color: #97177eff;
		margin-bottom:4%;
		overflow:auto;
		padding:15px;
	}
	.message{
		background-color: #72018669;
		color: white;
		border-radius: 5px;
		padding: 5px;
		margin-bottom: 3%;
	}
  </style>

<div class="container">
  <center><h2>Que bueno que nos prefieras, Bienvenido... <span style="color: #edeaeeff;"><?php echo $_SESSION['name']; ?> !</span></h2>
  <br><br>
	<label>Clic abajo para ingresar al chat</label><br>
	<br><br>
	<a href="chatpage.php" class="btn btn-primary">Abre el chat</a>
  
</div>

</body>
</html>
<?php
	}
	else
	{
		header('location:index.php');
	}
?>