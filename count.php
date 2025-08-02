<?php include 'includes/session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>count</title>
    <!-- CSS LINK --><!-- 
    <link rel="stylesheet" href="{% static 'css/dashcss/dashboard.css' %}">
 -->
    <!-- Bootsrap links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="..." crossorigin="anonymous" />
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery first, then Bootstrap JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.min.css">

    <style>
        
.vertical-nav {
    min-width: 17rem;
    width: 17rem;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.1);
    transition: all 0.4s;
  }
  
  .page-content {
    width: calc(100% - 17rem);
    margin-left: 17rem;
    transition: all 0.4s;
    margin-left: 18%;
  }
  
  /* for toggle behavior */
  
  #sidebar.active {
    margin-left: -17rem;
  }
  
  #content.active {
    width: 100%;
    margin: 0;
  }
  
  @media (max-width: 768px) {
    #sidebar {
      margin-left: -17rem;
    }
    #sidebar.active {
      margin-left: 0;
    }
    #content {
      width: 100%;
      margin: 0;
    }
    #content.active {
      margin-left: 17rem;
      width: calc(100% - 17rem);
    }
  }

  body {
    background: #599fd9;
    background: -webkit-linear-gradient(to right, #599fd9, #c2e59c);
    background: linear-gradient(to right, #599fd9, #c2e59c);
    min-height: 100vh;
    overflow-x: hidden;
  }


  .counter {
    background-color: #f5f5f5b8;
    padding: 20px 0;
    border-radius: 5px;
    margin-left: 23%;
    }
    
    .counter1 {
    background-color: #f5f5f5b8;
    padding: 20px 0;
    border-radius: 5px;
    margin-left: 23%;
    }


.count-text {
    font-size: 13px;
    font-weight: normal;
    margin-top: 10px;
    margin-bottom: 0;

    text-align: center;
}

.fw-bold{
  margin-left: 10px;

}

@media (max-width: 768px) {
            .vertical-nav {
                margin-left: -17rem;
            }

            .vertical-nav.active {
                margin-left: 0;
            }

            .page-content {
                width: 100%;
                margin: 0;
            }

            .page-content.active {
                margin-left: 17rem;
                width: calc(100% - 17rem);
            }
        }

        @media (max-width: 576px) {
            .counter, .counter1 {
                margin-left: 0;
                padding: 20px 10px;
                width: 298px;
            }

            .page-content {
                padding: 1rem;
            }
        }
 </style>
 </head>
 <body>
  
  <div class="page-content p-5 page-wrapper w-50" id="content">
    <div>
   <div class="content-wrapper counter">
    <div class="container" >
        <div class="row" >
            <br/>
           <div class="col text-center py-4" >
            <h2> Total Voting Count</h2>
             <?php
                include'includes/config.php';
                $query=mysqli_query($conn,"SELECT *, COUNT(count)AS total FROM users");
                while($row=mysqli_fetch_array($query))
                {
                ?>
            <h3 class=''><span><?php echo $row['total']; ?></span></h3> 
            <?php } ?>
            </div>
             </div>

             </div>
    </div>    
</div>
    </div>



<table class="table w-50 counter1">
    <div class='text-center'>    
        <h2>Date-Wise Voting Count</h2>
    </div>
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">Count</th>
    </tr>
  </thead>
  <tbody>
<tr>
    <th scope="row">1</th>
    <td>17/05/2024</td>
    <td>
         <?php
                include'includes/config.php';
                $query=mysqli_query($conn,"SELECT *, COUNT(count)AS total FROM users WHERE date='2024-05-17'");
                while($row=mysqli_fetch_array($query))
                {
                ?>
            <h3 class=''><span><?php echo $row['total']; ?></span></h3> 
            <?php } ?>
    </td>
</tr>
    <tr>
      <th scope="row">2</th>
      <td>18/05/2024</td>
      <td> <?php
                include'includes/config.php';
                $query=mysqli_query($conn,"SELECT *, COUNT(count)AS total FROM users  WHERE date='2024-05-18'");
                while($row=mysqli_fetch_array($query))
                {
                ?>
            <h3 class=''><span><?php echo $row['total']; ?></span></h3> 
            <?php } ?></td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>19/05/2024</td>
      <td> <?php
                include'includes/config.php';
                $query=mysqli_query($conn,"SELECT *, COUNT(count)AS total FROM users WHERE date='2024-05-19'");
                while($row=mysqli_fetch_array($query))
                {
                ?>
            <h3 class=''><span><?php echo $row['total']; ?></span></h3> 
            <?php } ?></td>
    </tr>
     <tr>
      <th scope="row">3</th>
      <td>20/05/2024</td>
      <td> <?php
                include'includes/config.php';
                $query=mysqli_query($conn,"SELECT *, COUNT(count)AS total FROM users WHERE date='2024-05-20'");
                while($row=mysqli_fetch_array($query))
                {
                ?>
            <h3 class=''><?php echo $row['total']; ?></h3> 
            <?php } ?></td>
    </tr>
  </tbody>
</table>


</body>
</html>