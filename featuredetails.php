<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Features</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(135deg, #f5f5f5 0%, #eaeaea 100%);
            font-family: 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        h2 {
            text-align: center;
            color: #007BFF;
            font-size: 36px;
            margin: 30px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            animation: fadeIn 1s ease-in-out;
        }

        .service-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .service-box {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin: 15px;
            width: calc(33.33% - 30px);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
        }

        .service-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 15px;
            background: rgba(0, 123, 255, 0.15);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .service-box:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .service-box:hover::before {
            opacity: 1;
        }

        .service-box b {
            display: block;
            font-size: 24px;
            margin-bottom: 10px;
            color: #007BFF;
            font-weight: bold;
        }

        .service-box span {
            color: #555;
            font-size: 16px;
            line-height: 1.5;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .service-box {
                width: calc(50% - 30px);
            }
        }

        @media (max-width: 480px) {
            .service-box {
                width: 100%;
            }
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.service-box').mouseenter(function () {
                $(this).css('transform', 'scale(1.05)');
            }).mouseleave(function () {
                $(this).css('transform', 'scale(1)');
            });
        });
    </script>
</head>

<body>
    <h2>Features</h2>
    <div id="services" class="service-container">
        <div class="service-box">
            <b>24/7 Availability</b>
            <span>Community global is a powerful society management tool that helps you manage accounting, complaints, utility bills, visitors, facility staff...</span>
        </div>
        <div class="service-box">
            <b>Member Reports</b>
            <span>This smart website provides all the member details of a particular housing society.</span>
        </div>
        <div class="service-box">
            <b>User Management</b>
            <span>The system allows the registration and management of resident profiles, including tenants and owners. Admins can track their contact details, apartment/unit numbers, move-in/out details, and more.</span>
        </div>
        <div class="service-box">
            <b>Facility Booking</b>
            <span>Residents can check availability and book common facilities like clubhouses, sports courts, and community halls for events, meetings, or gatherings.</span>
        </div>
        <div class="service-box">
            <b>Event Organization</b>
            <span>Creation and management of society events and activities, RSVP functionality for events.</span>
        </div>
        <div class="service-box">
            <b>Reports and Analytics</b>
            <span>Dashboard with key metrics (occupancy rates, financial health). Custom report generation for various aspects of society management.</span>
        </div>
    </div>
</body>

</html>
