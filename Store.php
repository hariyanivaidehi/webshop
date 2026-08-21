<?php 
  session_start();
  if(!isset($_SESSION["phone"]))
  {
    header("location:login.php");
  }
?>
<?php
    include('Header.php');
    include('Loading-screen.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Fashion Store</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body 
        {
          background-color: #f8f9fa;
          font-family: 'Open Sans', sans-serif;
        }
        .main
        {
          max-width: 1200px;
          margin: 0 auto;
        }
        .cards 
        {
          display: flex;
          flex-wrap: wrap;
          list-style: none;
          padding: 0;
          justify-content: center;
        }
        .cards_item 
        {
          padding: 1rem;
          width: 300px;
        }
        .card 
        {
          background: #fff;
          border-radius: 10px;
          box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
          overflow: hidden;
          text-align: center;
          padding: 20px;
          position: relative; 
        }
        .card img 
        {
          width: 100%;
          height: auto;
          border-bottom: 2px solid #f8f9fa;
          aspect-ratio : 1;
          border-radius:5px;   
        }
        .btn_wishlist {
          position: absolute;
          top: 10px;
          right: 25px;
          background-color: transparent;
          color: #fff; 
          border: none;
          font-size: 24px;
          cursor: pointer;
          z-index: 10;
        transition: color 0.3s ease;
      }

        .card_content 
        {
          padding: 15px;
        }
        .card_title 
        {
          font-size: 1.2rem;
          font-weight: 700;
          margin: 10px 0;
        }
        .card_text 
        {
          font-size: 0.9rem;
          color: #555;
        }
        .btn_product
        {
          background: #91766e;
          border: 2px solid #888;
          background-color: transparent;
          color: black;
          padding: 10px; 
          border-radius: 5px;
          text-transform: uppercase;
          font-size: 0.7rem;
          transition: 0.3s;
          display: inline-block;
          margin-top: 10px;
          cursor: pointer;
        }
        .btn_product:hover 
        {
          background: #000;
          color: #fff;
        }
    </style>
</head>

<body>
  <form method="POST">
    <div class="container text-center py-5">
        <h1 class="display-4">Fashion Store</h1>
    </div>
    <div class="main">
        <ul class="cards">
        <?php
            include('Connection.php');
            $select="SELECT * FROM store";
            $result=mysqli_query($conn,$select);
            foreach($result as  $r)
            {
              echo "<li class='cards_item'>
                      <div class='card'>
                        <a href='wishlist.php?pid=$r[pid]' class='btn_wishlist'><i class='bx bx-heart'></i></a>
                    <img src='$r[image]' alt='$r[name]'>
                    <div class='card_content'>
                      <h2 class='card_title'>$r[name]</h2>
                        <p class='card_text'>Price: $r[price]</p>
                        <p class='card_text'>Status: $r[status]</p>
                        <p class='card_text'>$r[description]</p>
                        <a href='addtocart.php?pid=$r[pid]' class='btn_product' style='padding:5px;'>Add to Cart<i class='bx bxs-cart'></i></a>
                        <a href='buynow.php?pid=$r[pid]' class='btn_product' style='padding:5px;'>Buy Now<i class='bx bxs-chevrons-right'></i></a>
                  </div>
              </div>
            </li>";
          }
        ?>
        </ul>
    </div>
  </form>
</body>
</html>

<script>
    window.onload = () => {
        setTimeout(() => {
            const loadingScreen = document.getElementById('loading-screen');
            const mainContent = document.getElementById('main-content');

            loadingScreen.style.display = 'none';
            mainContent.style.display = 'block'; 
        }, 2000); 
    };
</script>

<?php
    include('Footer.php');
?>
