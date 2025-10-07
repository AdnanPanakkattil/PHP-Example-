<?php
   session_start();
   if(isset($_SESSION['user_id'])){
      if($_SESSION['user_role'] == "admin"){

      }
      else{
        echo "go for user dashboard";
      }
   }
   else{
    header("Location: ../index.php");
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin:0;
            padding:0;
        }
        .dashboard_sidebar{
            position: fixed;
            top:0;
            background-color: #6a5acd;
            width: 200px;
            height:100%
        }
        .dashboard_sidebar ul li{
            list-style: none;
            text-align:center;
            color:weight;
        }
        .dashboard_sidebar ul li a{
            display:block;
            text-decoration:none;
            color: white;
            padding:10px;
        }
        .dashboard_sidebar ul li a:hover{
            background-color:gray;
        }
        .dashboard_main{
            padding:30px;
            margin-left:200px;
        }
    </style>
</head>
<body>
    <div class="dashboard_sidebar">
         <ul>
            <li><a href="addproduct.php">Add product</a></li>
            <li><a href="">View Order</a></li>
            <li><a href="logout.php">logout</a></li>
         </ul>
    </div>
    <div class="dashboard_main">
         <p>
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
         </p>
         <p>
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
         </p>
         <p>
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
            Lorem ipsum dolor sit amet 
            adipisicing elit. Voluptates 
            autem suscipit repellat quos 
            minus commodi delectus 
            qui ducimus. Laboriosam 
            necessitatibus molestias, sed ipsum 
            optio debitis ut quibusdam modi.
         </p>
    </div>
</body>
</html>