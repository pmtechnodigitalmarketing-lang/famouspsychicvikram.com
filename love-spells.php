<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Love Spells</title>

    <style>
          /* General Reset */
		  * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'claus eggers sorensen';
            line-height: 1.6;
            color: #333;
            background-color: #f7f7f7;
        }

        html {
            scroll-behavior: smooth;
        }

        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Page Title Section */
        .page-title {
            background-color: #FF5722;
            padding: 60px 0;
            text-align: center;
            color: white;
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 2px;
            animation: slideInDown 1s ease-in-out;
			font-family: 'claus eggers sorensen';
        }

        @keyframes slideInDown {
            0% {
                transform: translateY(-50px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Service Section */
        .service-section {
            background-color: #ffffff;
            padding: 60px 0;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-top: -30px;
            animation: fadeInUp 1s ease-in-out;
        }

        @keyframes fadeInUp {
            0% {
                transform: translateY(30px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .service-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .service-heading h2 {
            font-size: 38px;
            color: #3F51B5;
            margin-bottom: 15px;
            font-weight: 600;
            animation: fadeInLeft 1.5s ease-in-out;
			font-family: 'claus eggers sorensen';
        }

        @keyframes fadeInLeft {
            0% {
                transform: translateX(-30px);
                opacity: 0;
            }
            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .service-description {
            font-size: 18px;
            color: #666;
            line-height: 1.8;
            text-align: justify;
            margin-bottom: 20px;
			font-family: 'claus eggers sorensen';
        }

        /* Card-style Section */
        .card-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            background-color: #FFEB3B;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 25px;
            width: 30%;
            transition: transform 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-10px);
            background-color: #FFC107;
        }

        .card h3 {
            font-size: 26px;
            margin-bottom: 15px;
            color: #333;
            font-weight: 600;
			font-family: 'claus eggers sorensen';
        }

        .card p {
            font-size: 22px;
            color: #555;
			font-family: 'claus eggers sorensen';
        }

        /* Button Styling */
        .btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            font-size: 18px;
            border-radius: 30px;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
            text-decoration: none;
            margin-top: 20px;
            transition: all 0.3s ease;
            font-family: 'claus eggers sorensen';
        }

        .btn:hover {
            background: #388E3C;
            transform: scale(1.1);
        }

        /* Sidebar Contact Form Styling */
        .contact-form {
            background-color: #fff;
            padding: 25px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-top: 40px;
            background: #FFC107;
        }

        .contact-form h3 {
            color: #333;
            font-size: 24px;
            font-weight: 600;
        }

        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .contact-form button {
            background-color: #FF5722;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 18px;
        }

        .contact-form button:hover {
            background-color: #D32F2F;
        }

        

        /* Footer Section */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .page-title {
                font-size: 32px;
                padding: 30px 0;
            }

            .service-heading h2 {
                font-size: 28px;
            }

            .service-description {
                font-size: 16px;
            }

            .card-container {
                flex-direction: column;
                align-items: center;
            }

            .card {
                width: 100%;
                margin-bottom: 20px;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            footer {
                padding: 10px;
                font-size: 14px;
            }
        }

        /* Extra Small Screens */
        @media (max-width: 480px) {
            .page-title {
                font-size: 24px;
                padding: 20px 0;
            }

            .service-heading h2 {
                font-size: 24px;
            }

            .service-description {
                font-size: 14px;
            }

            .card {
                padding: 20px;
            }

            .btn {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

    <!-- Header (example, replace with actual header) -->
    <?php include('header2.php'); ?>

    <!-- Page Title Section -->
    <section class="page-title">
        Love Spells
    </section>

    <!-- Service Section -->
    <section class="service-section">
        <div class="container">
            <div class="service-heading">
                <h2>Love Spells</h2>
            </div>
            <div class="service-description">
                <p style="font-size: 2.2rem; font-family: claus eggers sorensen">If you are seeking to attract true love, strengthen your relationship, or reunite with a lost partner, Love Spells can help you manifest deep emotional connections. This ancient practice harnesses spiritual energy to align love in your favor.</p>
                <p style="font-size: 2.2rem; font-family: claus eggers sorensen">A skilled spell caster uses powerful rituals and positive energy to remove obstacles in love, enhance passion, and bring harmony in relationships. Whether you are facing heartbreak, loneliness, or unfulfilled love, love spells can guide you towards happiness.</p>
                <p style="font-size: 2.2rem; font-family: claus eggers sorensen">Through carefully crafted spells and spiritual guidance, an expert can help you attract soulmate connections and ensure long-lasting love in your life. Experience the transformative power of Love Spells to bring joy and romance into your world.</p>
                <p style="font-size: 2.2rem; font-family: claus eggers sorensen">Let our expert spell caster guide you to a life filled with love, passion, and emotional fulfillment.</p>
            </div>

            <!-- Card-style Information Section -->
            <div class="card-container">
                <div class="card">
                    <h3>Attraction Spells</h3>
                    <p>Manifest love and attract the perfect partner into your life with powerful love spells.</p>
                </div>
                <div class="card">
                    <h3>Relationship Strengthening</h3>
                    <p>Enhance love, trust, and passion in your existing relationship through spiritual energy work.</p>
                </div>
                <div class="card">
                    <h3>Reunion Spells</h3>
                    <p>Reconnect with a lost love and bring back happiness into your life with expert love spell casting.</p>
                </div>
            </div>

            <a href="contact-us.php" class="btn">Get Help Now</a>
        </div>
    </section>

    <!-- Testimonials Section -->
    <?php include('testimonials.php'); ?>

    <!-- Locations Section -->
    <?php include('locations.php'); ?>

    <!-- Footer Section -->
    <?php include('footer.php'); ?>
    
</body>
</html>