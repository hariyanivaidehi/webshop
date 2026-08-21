<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>welcome Page</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;

        }
        body {
            height: 100vh;
            width: 100vw;
            background-color:rgb(108, 106, 106);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
        .container {
            width: 80vw;
            display: flex;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .container .left {
            width: 50%;
            position: relative;
        }
        .left video {
            width: 100%;
            height: 100%;
            border-radius: 10px;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            object-fit: cover;
            aspect-ratio: 1;
        }
        .left .heading {
            position: absolute;
            top: 20px;
            left : 20px;
            color: white;
            font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }
        .container .right {
            width: 50%;
            padding: 30px;
            position: relative;
            display: flex;
            align-items: center;
        }
        .right .menu {
            width: min-content;
            display: flex;
            align-items:center;
            gap: 1px;
            position: absolute;
            top:20px;
            right:20px;
        }
        .right .menu i{
            font-size:17px;
        }
        p {
            margin-bottom: 20px;
            color: #555;
            font-size: 18px;
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;

        }
        button {
            background-color: transparent;
            border: 2px solid #888;
            padding: 10px 20px;
            font-size: 11px;
            color: #444;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3S ease-in-out;
        }
        button:hover {
            background-color: #555;
            color: white;
        }
        .right .content {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            transform: translateY(100px);
        }
        .welcome-text {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 50px;
            font-weight: 900;
            font-family:arial;

        }
        .text-1 {
            right:0;
            color:white(235, 228, 235);
            letter-spacing: 1px;

        }
        .text-2 {
            left:0;
            letter-spacing: 1px;
            background-color: black;
            background-position: center;
            background-size: cover;
            -webkit-background-clip: text;
            color:transparent;
        }
        a{
            color:black;
        }
        a:hover{
            color:white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left">
            <video src="images/Video.mp4" autoplay muted loop ></video>
            <h1 class="heading">
                Shopping.
            </h1>
            <div class="welcome-text text-1">
                <span class="">Wel</span>
            </div>
        </div>
        <div class="right">
            <button class="menu"> 
                <i class='bx bx-menu'></i>
            <a href="header.php">    
            Menu</a></button>
            <div class="content">
                <p>
                    Shop at india's best online shopping site for Men,Women & Kids Fashion. Discover Wide
                    range of clothing
                </p>
                <button>
                    <a href="index.php" > VIEW AND ORDER</a>
                </button>
            </div>
            <div class="welcome-text text-2">
                <span class="">come</span>
            </div>
        </div>
    </div>
</body>
</html>
