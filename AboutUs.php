<?php 
  session_start();
   if(!isset($_SESSION["phone"]))
  {
    header("location:login.php");
   }
?>
<?php
    include('Header.php');
    include('loading-screen.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .hero {
            background: url('images/Background.jpg') no-repeat center center/cover;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: black;
            text-align: center;
        }
        .about {
            display: flex;
            padding: 50px;
            justify-content: space-around;
            align-items: center;
        }
        .about-text {
            max-width: 50%;
        }
        .about-image img {
            max-width: 80%;
            border-radius: 10px;
            height: 80%;
        }
        .features {
            display: flex;
            justify-content: center;
            gap: 70px; 
            flex-wrap: wrap; 
        }

        .feature {
            background: #f4f4f4;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            max-width: 250px;
            margin-bottom: 20px; 
        }

        .feature i {
            font-size: 40px;
            color: #888;
            margin-bottom: 10px;
        }

        .feature h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }

        .feature p {
            font-size: 14px;
            color: #666;
        }

        .why-choose-us, .team {
            text-align: center;
            padding: 50px;
        }
        .team-members {

            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .team-member img{
          height: 250px;
          width: 250px;
            border-radius: 50%;
        }
        .team-container {
          justify-content: space-around;
          display: flex;
          gap:100px;
        }
        .member {
            text-align: center;
        }
        .team-section{
          display: flex;
          flex-direction:column;
          align-items: center;
        }
    </style>
</head>
<body>
   
    <section class="hero">
        <div class="hero-content">
            <h1>About Us</h1>
            <p>A place for people who want not today’s ideas, but better ones.</p>
        </div>
    </section>

    <section class="about">
        <div class="about-text">
            <h2>"Our goals"</h2>
            <p>Welcome to webshop – your ultimate online shopping destination! We are dedicated to bringing you an exceptional shopping experience by offering a wide selection of high-quality products at affordable prices.</p>
           <p> Our mission is simple: to provide our customers with high-quality products at competitive prices, all while delivering exceptional customer service. Whether you’re searching for the perfect outfit, upgrading your tech gadgets, or finding something special for your home, we’ve got something for everyone. </p>
          
        </div>
        <div class="about-image">
            <img src="images/awlppr.jpg" alt="Team Leader">
        </div>
    </section>

    <section class="why-choose-us">
    <h2>Why Choose Us</h2>
    <div class="features">
        <div class="feature">
            <i class='bx bx-calendar'></i>
            <h3>Book An Appointment</h3>
            <p>First time clients receive 10% OFF on any full price service!! Book your appointment today and mention you’d like to receive the first time 10% OFF discount!</p>
        </div>
        <div class="feature">
            <i class='bx bx-shopping-bag'></i>
            <h3>Pick Up In Store</h3>
            <p>We Are Open..! Do you believe in love at first sight, then come at our store..</p>
        </div>
        <div class="feature">
            <i class='bx bx-gift'></i>
            <h3>Special Packaging</h3>
            <p>From the finest fabrics to the perfect fit, we take care of every detail – including the packaging. Because great fashion with a beautiful presentation.</p>
        </div>
        <div class="feature">
            <i class='bx bx-refresh'></i>
            <h3>Free Global Returns</h3>
            <p>Change your mind? No worries! If you don’t, returning is as easy as ordering.</p>
        </div>
    </div>
    </section>

    <section class="team-section">
        <h2>Meet Our Team</h2>
        <div class="team-container">
            <div class="team-member">
                <img src="images/team-1.jpg" alt="Team Member" height="150px" >
                <h3>John Doe</h3>
                <p>CEO & Founder</p>
                <div class="social-icons">
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22.336 22.336 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202h3.312z"></path></svg></a>
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M19.633 7.997c.013.175.013.349.013.523 0 5.325-4.053 11.461-11.46 11.461-2.282 0-4.402-.661-6.186-1.809.324.037.636.05.973.05a8.07 8.07 0 0 0 5.001-1.721 4.036 4.036 0 0 1-3.767-2.793c.249.037.499.062.761.062.361 0 .724-.05 1.061-.137a4.027 4.027 0 0 1-3.23-3.953v-.05c.537.299 1.16.486 1.82.511a4.022 4.022 0 0 1-1.796-3.354c0-.748.199-1.434.548-2.032a11.457 11.457 0 0 0 8.306 4.215c-.062-.3-.1-.611-.1-.923a4.026 4.026 0 0 1 4.028-4.028c1.16 0 2.207.486 2.943 1.272a7.957 7.957 0 0 0 2.556-.973 4.02 4.02 0 0 1-1.771 2.22 8.073 8.073 0 0 0 2.319-.624 8.645 8.645 0 0 1-2.019 2.083z"></path></svg></a>
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><circle cx="4.983" cy="5.009" r="2.188"></circle><path d="M9.237 8.855v12.139h3.769v-6.003c0-1.584.298-3.118 2.262-3.118 1.937 0 1.961 1.811 1.961 3.218v5.904H21v-6.657c0-3.27-.704-5.783-4.526-5.783-1.835 0-3.065 1.007-3.568 1.96h-.051v-1.66H9.237zm-6.142 0H6.87v12.139H3.095z"></path></svg></a>
                </div>
            </div>
            <div class="team-member">
                <img src="images/team-2.jpg" alt="Team Member" height="150px" >
                <h3>Jane Smith</h3>
                <p>Marketing Head</p>
                <div class="social-icons">
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22.336 22.336 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202h3.312z"></path></svg></a>
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M19.633 7.997c.013.175.013.349.013.523 0 5.325-4.053 11.461-11.46 11.461-2.282 0-4.402-.661-6.186-1.809.324.037.636.05.973.05a8.07 8.07 0 0 0 5.001-1.721 4.036 4.036 0 0 1-3.767-2.793c.249.037.499.062.761.062.361 0 .724-.05 1.061-.137a4.027 4.027 0 0 1-3.23-3.953v-.05c.537.299 1.16.486 1.82.511a4.022 4.022 0 0 1-1.796-3.354c0-.748.199-1.434.548-2.032a11.457 11.457 0 0 0 8.306 4.215c-.062-.3-.1-.611-.1-.923a4.026 4.026 0 0 1 4.028-4.028c1.16 0 2.207.486 2.943 1.272a7.957 7.957 0 0 0 2.556-.973 4.02 4.02 0 0 1-1.771 2.22 8.073 8.073 0 0 0 2.319-.624 8.645 8.645 0 0 1-2.019 2.083z"></path></svg></a>
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><circle cx="4.983" cy="5.009" r="2.188"></circle><path d="M9.237 8.855v12.139h3.769v-6.003c0-1.584.298-3.118 2.262-3.118 1.937 0 1.961 1.811 1.961 3.218v5.904H21v-6.657c0-3.27-.704-5.783-4.526-5.783-1.835 0-3.065 1.007-3.568 1.96h-.051v-1.66H9.237zm-6.142 0H6.87v12.139H3.095z"></path></svg></a>
                
                </div>
            </div>
            <div class="team-member">
                <img src="images/team-3.jpg" alt="Team Member" height="150px" >
                <h3>Mike Johnson</h3>
                <p>Lead Designer</p>
                <div class="social-icons">
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22.336 22.336 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202h3.312z"></path></svg></a>
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="M19.633 7.997c.013.175.013.349.013.523 0 5.325-4.053 11.461-11.46 11.461-2.282 0-4.402-.661-6.186-1.809.324.037.636.05.973.05a8.07 8.07 0 0 0 5.001-1.721 4.036 4.036 0 0 1-3.767-2.793c.249.037.499.062.761.062.361 0 .724-.05 1.061-.137a4.027 4.027 0 0 1-3.23-3.953v-.05c.537.299 1.16.486 1.82.511a4.022 4.022 0 0 1-1.796-3.354c0-.748.199-1.434.548-2.032a11.457 11.457 0 0 0 8.306 4.215c-.062-.3-.1-.611-.1-.923a4.026 4.026 0 0 1 4.028-4.028c1.16 0 2.207.486 2.943 1.272a7.957 7.957 0 0 0 2.556-.973 4.02 4.02 0 0 1-1.771 2.22 8.073 8.073 0 0 0 2.319-.624 8.645 8.645 0 0 1-2.019 2.083z"></path></svg></a>
                    <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><circle cx="4.983" cy="5.009" r="2.188"></circle><path d="M9.237 8.855v12.139h3.769v-6.003c0-1.584.298-3.118 2.262-3.118 1.937 0 1.961 1.811 1.961 3.218v5.904H21v-6.657c0-3.27-.704-5.783-4.526-5.783-1.835 0-3.065 1.007-3.568 1.96h-.051v-1.66H9.237zm-6.142 0H6.87v12.139H3.095z"></path></svg></a>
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
    include('Footer.php');
?>