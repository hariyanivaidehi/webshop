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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ContactUs</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: #F8F6F2;
            color: #333;
        }
    
        .hero {
            background: url('images/Background.jpg') center/cover no-repeat;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-text {
            font-size: 14px;
            font-weight: bold;
            color: white;
            background: rgba(0, 0, 0, 0.5);
            padding: 10px 20px;
            border-radius: 5px;
        }
        .contact {
            text-align: center;
            padding: 50px;
        }

        .contact-content {
            display: flex;
            justify-content: center;
            gap: 70px;
            margin-top: 60px;
        }

        .contact-info {
            max-width: 300px;
            text-align: left;
        }

        .contact-info p {
            margin-bottom: 5px;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 200px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .contact-form button {
            background: #A79A8D;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            border-radius: 100px;
        }

      
    </style>
</head>
<body>

    <section class="hero">
    <div class="hero-content">
            <h1>Contact Us</h1>
    </section>
    
    <section class="contact">
        <p>Have questions? We may have your answer in our FAQ section – Take a quick look <a href="#">here</a>!</p>
        <h4>CONTACT US VIA THE FORM BELOW & WE’LL GET BACK TO YOU AS SOON AS WE CAN.</h4>

        <div class="contact-content">
            <div class="contact-info">
                <p><strong>Email:</strong> Webshop@gmail.com</p>
                <p><strong>Phone:</strong> 7046011413</p>
                <p><strong>Address:</strong>Near Parekh college, Gayatri Nagar Road., Near Municipal School Number 6 Bhavnagar Di, Mahuva, Gujarat 364290</p>
                <div class="social-icons">
                    <p><a href="#">Instagram<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M20.947 8.305a6.53 6.53 0 0 0-.419-2.216 4.61 4.61 0 0 0-2.633-2.633 6.606 6.606 0 0 0-2.186-.42c-.962-.043-1.267-.055-3.709-.055s-2.755 0-3.71.055a6.606 6.606 0 0 0-2.185.42 4.607 4.607 0 0 0-2.633 2.633 6.554 6.554 0 0 0-.419 2.185c-.043.963-.056 1.268-.056 3.71s0 2.754.056 3.71c.015.748.156 1.486.419 2.187a4.61 4.61 0 0 0 2.634 2.632 6.584 6.584 0 0 0 2.185.45c.963.043 1.268.056 3.71.056s2.755 0 3.71-.056a6.59 6.59 0 0 0 2.186-.419 4.615 4.615 0 0 0 2.633-2.633c.263-.7.404-1.438.419-2.187.043-.962.056-1.267.056-3.71-.002-2.442-.002-2.752-.058-3.709zm-8.953 8.297c-2.554 0-4.623-2.069-4.623-4.623s2.069-4.623 4.623-4.623a4.623 4.623 0 0 1 0 9.246zm4.807-8.339a1.077 1.077 0 0 1-1.078-1.078 1.077 1.077 0 1 1 2.155 0c0 .596-.482 1.078-1.077 1.078z"></path><circle cx="11.994" cy="11.979" r="3.003"></circle></svg>
                    <p><a href="#">Facebook<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22.336 22.336 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202h3.312z"></path></svg></a> </p>
                    <p><a href="#">Twitter<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M19.633 7.997c.013.175.013.349.013.523 0 5.325-4.053 11.461-11.46 11.461-2.282 0-4.402-.661-6.186-1.809.324.037.636.05.973.05a8.07 8.07 0 0 0 5.001-1.721 4.036 4.036 0 0 1-3.767-2.793c.249.037.499.062.761.062.361 0 .724-.05 1.061-.137a4.027 4.027 0 0 1-3.23-3.953v-.05c.537.299 1.16.486 1.82.511a4.022 4.022 0 0 1-1.796-3.354c0-.748.199-1.434.548-2.032a11.457 11.457 0 0 0 8.306 4.215c-.062-.3-.1-.611-.1-.923a4.026 4.026 0 0 1 4.028-4.028c1.16 0 2.207.486 2.943 1.272a7.957 7.957 0 0 0 2.556-.973 4.02 4.02 0 0 1-1.771 2.22 8.073 8.073 0 0 0 2.319-.624 8.645 8.645 0 0 1-2.019 2.083z"></path></svg></a><p>
                    <p><a href="#">LinkedIn<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><circle cx="4.983" cy="5.009" r="2.188"></circle><path d="M9.237 8.855v12.139h3.769v-6.003c0-1.584.298-3.118 2.262-3.118 1.937 0 1.961 1.811 1.961 3.218v5.904H21v-6.657c0-3.27-.704-5.783-4.526-5.783-1.835 0-3.065 1.007-3.568 1.96h-.051v-1.66H9.237zm-6.142 0H6.87v12.139H3.095z"></path></svg></a></p>
                </div>
            </div>
            
            <form class="contact-form" method="POST">
                <input type="text" name="name" placeholder="Name" required>
                <input type="text" name="phone" placeholder="Phone" required>
                <input type="email" name="email" placeholder="Email" required>
                <textarea name="message" placeholder="Message" required></textarea>
                <button type="submit" name="submit">Submit</button>
            </form>
        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
            <div class="h-100">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3722.7060444804065!2d71.75671257430766!3d21.08439968586705!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be23b2c00000001%3A0xf5ff0269aed311a9!2sSmt.%20K.%20B.%20Parekh%20College%20of%20Computer%20Science!5e0!3m2!1sen!2sin!4v1741749715427!5m2!1sen!2sin"
                     width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
    </section>
</body>
</html>

<script>
    // Show main content after 2 seconds and hide the loading screen
    window.onload = () => {
        setTimeout(() => {
            const loadingScreen = document.getElementById('loading-screen');
            const mainContent = document.getElementById('main-content');

            loadingScreen.style.display = 'none'; // Hide loading screen
            mainContent.style.display = 'block'; // Show main content
        }, 2000); // Delay of 2 seconds
    };
</script>
<?php
    include("Connection.php");
    if(isset($_POST["submit"]))
    {
        $name=$_POST["name"];
        $phone=$_POST["phone"];
        $email=$_POST["email"];
        $message=$_POST["message"];
        
        $insert="insert into usermessage(name,phone,email,message) values('$name','$phone','$email','$message')";
        $result=mysqli_query($conn,$insert);
        if($result)
        {
            echo("<script> alert('Your Message Has Been Sent To Us');  window.location.href='index.php' </script>");
        }
        else
        {
            echo("<script> alert('Failed To Send You Message'); </script>");
        }
    }
?>
<?php
    include('Footer.php');
?>
