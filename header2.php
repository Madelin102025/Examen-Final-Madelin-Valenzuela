<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Chat MB</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <link rel="icon" href="imagenes/favicon.ico" type="imagenes/x-icon">

    <script src="bootstrap/js/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <link rel="icon" href="imagenes/favicon.png" type="imagenes/x-icon">
    <style>
    body{
        background-image:url('imagenes/fondo1.png');
        background-repeat: repeat;
        background-isxe: cover;
        width:100%;
    }
    .navbar-inverse {
        background-color: #dd24e7a8;
        border-color: #93069aa8; 
    }
    .navbar-inverse .navbar-brand {
        color: white;
    }
    a:hover{
        color: #db4dc8ff;
    }
    .navbar-inverse .navbar-nav>li>a {
        color: white;
    }
    </style>
</head>
<body>

<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      <a class="navbar-brand" href="index.php">Chat MB </a>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav navbar-right">
        <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span> Salir </a></li>
      </ul>
    </div>
  </div>
</nav>
  