<?php
session_start();
include('header.php');
?>
    <style>
        h1 {
            color: #e63946;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
        .location-card {
            border-radius: 15px;
            background: white;
            padding: 30px;
            max-width: 100vw;
            margin: 0 auto;
            text-align: center;
        }
        iframe {
            border-radius: 10px;
            width: 100%;
            height: 400px;
            border: none;
            margin-bottom: 20px;
        }
        .contact-info {
            font-size: 1.1rem;
            color: #333;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="container-fluid my-5">
        <div class="location-card">
            <h1>Our Location</h1>
            <p>Come visit us at our restaurant in  SHALIMAR ROAD OPP STREET #10 T CHOWK NEAR MODEL TOWN MULTAN</p>

            <!-- Embedded Google Map with Gulgasht Colony coordinates -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d31735.123456789!2d71.46933!3d30.21850!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1690000000000!5m2!1sen!2s"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

        </div>
    </div>

<?php
include('footer.php');
?>
