<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>webshop</title>
    <style>
        /* Loading screen styling */
#loading-screen {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

video {
    max-width: 10%;
    max-height: 10%;
}

/* Hide main content initially */
#main-content {
    display: none;
    padding: 20px;
    text-align: center;
}


    </style>
</head>
<body>
<div id="loading-screen">
    <video autoplay muted loop>
        <source src="images/load.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</div>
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

</body>
</html>
<!-- loading-screen.php -->

<!-- Loading Screen -->
