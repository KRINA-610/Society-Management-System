<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Contacts</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f9f9f9;
            color: #333;
            padding: 40px;
            transition: background-color 0.3s ease;
        }

        h1 {
            color: #4b0082;
            font-size: 36px;
            text-align: center;
            margin-bottom: 30px;
        }

        /* Emergency Contact Cards */
        .contact-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .contact-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInCard 0.7s ease;
        }

        .contact-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .contact-card h3 {
            margin-bottom: 15px;
            font-size: 24px;
            color: #4b0082;
        }

        .contact-card p {
            color: #555;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .contact-card .contact-info {
            font-size: 18px;
            color: #4b0082;
        }

        .contact-card .contact-info a {
            color: #4b0082;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-card .contact-info a:hover {
            color: #6a0dad;
        }

        /* Animation for Contact Cards */
        @keyframes fadeInCard {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .contact-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <h1>Emergency Contacts</h1>

    <!-- Emergency Contact Cards -->
    <div class="contact-cards">
        <!-- Plumber -->
        <div class="contact-card">
            <h3>Plumber</h3>
            <p>For plumbing issues like leaking pipes, clogged drains, or water heater problems, contact a plumber immediately.</p>
            <div class="contact-info">
                <p><strong>Phone:</strong> <a href="tel:+100123456789">+1 001 234 56789</a></p>
                <p><strong>Email:</strong> <a href="mailto:plumber@example.com">plumber@example.com</a></p>
            </div>
        </div>

        <!-- Electrician -->
        <div class="contact-card">
            <h3>Electrician</h3>
            <p>For electrical issues such as power outages, faulty wiring, or any emergencies, contact an electrician.</p>
            <div class="contact-info">
                <p><strong>Phone:</strong> <a href="tel:+100987654321">+1 009 876 54321</a></p>
                <p><strong>Email:</strong> <a href="mailto:electrician@example.com">electrician@example.com</a></p>
            </div>
        </div>

        <!-- Gas Leakage Repair -->
        <div class="contact-card">
            <h3>Gas Leakage Repair</h3>
            <p>If you suspect a gas leak, immediately contact a gas leakage repair service to ensure safety.</p>
            <div class="contact-info">
                <p><strong>Phone:</strong> <a href="tel:+100666777888">+1 006 667 77888</a></p>
                <p><strong>Email:</strong> <a href="mailto:gasrepair@example.com">gasrepair@example.com</a></p>
            </div>
        </div>

        <!-- Cleaning Services -->
        <div class="contact-card">
            <h3>Cleaning Services</h3>
            <p>For professional home, office, or industrial cleaning services, contact our trusted cleaning professionals.</p>
            <div class="contact-info">
                <p><strong>Phone:</strong> <a href="tel:+100888999000">+1 008 889 99000</a></p>
                <p><strong>Email:</strong> <a href="mailto:cleaning@example.com">cleaning@example.com</a></p>
            </div>
        </div>

        <!-- Elevator Repair -->
        <div class="contact-card">
            <h3>Elevator Repair</h3>
            <p>If your elevator is out of service or malfunctioning, contact an elevator repair service immediately.</p>
            <div class="contact-info">
                <p><strong>Phone:</strong> <a href="tel:+100333222111">+1 003 332 22111</a></p>
                <p><strong>Email:</strong> <a href="mailto:elevatorrepair@example.com">elevatorrepair@example.com</a></p>
            </div>
        </div>

        <!-- Carpenter -->
        <div class="contact-card">
            <h3>Carpenter</h3>
            <p>For woodwork, furniture repairs, installations, or custom carpentry, contact a carpenter.</p>
            <div class="contact-info">
                <p><strong>Phone:</strong> <a href="tel:+100223344556">+1 002 233 44556</a></p>
                <p><strong>Email:</strong> <a href="mailto:carpenter@example.com">carpenter@example.com</a></p>
            </div>
        </div>
    </div>

</body>

</html>
