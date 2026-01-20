<?php
include 'include/db.php';

$message_status = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $msg     = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$msg')";

    if (mysqli_query($conn, $sql)) {
        $message_status = "<div style='padding:10px; background:#d4edda; color:#155724; border-radius:5px; margin-bottom:15px;'>
                                ✅ Your message has been sent successfully!
                           </div>";
    } else {
        $message_status = "<div style='padding:10px; background:#f8d7da; color:#721c24; border-radius:5px; margin-bottom:15px;'>
                                ❌ Error: " . mysqli_error($conn) . "
                           </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - SERVICE.net</title>
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #090132;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
        }

        h1, h2, h3 {
            color: #333;
        }

        section#about, #contact-us {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            margin-top: 40px;
        }

        #contact-us ul {
            list-style: none;
            padding-left: 0;
        }

        #contact-us ul li {
            margin-bottom: 10px;
        }

        #contact-us a {
            color: #3366cc;
            text-decoration: none;
        }

        #contact-us a:hover {
            text-decoration: underline;
        }

        form {
            max-width: 600px;
            margin-top: 30px;
        }

        form input,
        form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form button {
            background-color: #3366cc;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
        }

        form button:hover {
            background-color: #254a91;
        }
    </style>
</head>
<body>

<!-- Header -->
<?php include 'include/navbar.php'; ?>

<!-- Main Content -->
<main>
    <!-- About Section -->
    <section id="about" class="container">
        <h1>About Us</h1>
        <p>Welcome to <strong>Our SERVICE.net</strong>!</p>

        <p>At SERVICE.net, we believe that quality services should be just a click away. Our platform connects you with skilled professionals who are ready to deliver trusted, on-demand services right at your doorstep—whether it’s home cleaning, tech repairs, grooming, education, or web design.</p>

        <p>We started with a simple idea: to make everyday tasks easier and more convenient. From students needing academic help to busy homeowners looking for quick repairs, our goal is to provide reliable solutions across all walks of life.</p>

        <p>Every professional on our platform is thoroughly vetted to ensure top-quality service, so you can book with confidence. With transparent pricing, quick scheduling, and customer support that actually supports—you’re in good hands.</p>

        <p>SERVICE.net is more than just a service hub; it’s your personal assistant for life’s daily needs.</p>
    </section>

    <!-- Contact Us Section -->
    <section id="contact-us" class="container">
        <h2>Contact Us</h2>
        <p>If you have questions, feel free to <a href="#contact-form">reach out</a>! We’d love to hear from you.</p>

        <h3>Customer Support Hours</h3>
        <ul>
            <li>🕒 <strong>Monday – Friday:</strong> 8:00 AM – 8:00 PM (Local Time)</li>
            <li>🕒 <strong>Saturday – Sunday:</strong> 9:00 AM – 5:00 PM</li>
        </ul>

        <h3>Email Support</h3>
        <ul>
            <li>📧 General Inquiries: <a href="mailto:info@service.net">info@service.net</a></li>
            <li>📧 Support: <a href="mailto:support@service.net">support@service.net</a></li>
            <li>📧 Partner With Us: <a href="mailto:partners@service.net">partners@service.net</a></li>
        </ul>

        <h3>Phone Support</h3>
        <ul>
            <li>📞 Toll-Free: <a href="tel:18001234567">1-800-123-4567</a></li>
            <li>📞 Local: <a href="tel:5551234567">(555) 123-4567</a></li>
        </ul>

        <h3>Follow Us on Social Media</h3>
        <ul>
            <li>🔹 <a href="https://facebook.com/servicenet" target="_blank">Facebook</a></li>
            <li>🔹 <a href="https://twitter.com/servicenet" target="_blank">Twitter/X</a> — @servicenet</li>
            <li>🔹 <a href="https://instagram.com/service.net" target="_blank">Instagram</a> — @service.net</li>
            <li>🔹 <a href="https://linkedin.com/company/servicenet" target="_blank">LinkedIn</a></li>
        </ul>

        <p style="margin-top: 20px;">We’re here to make your life easier—don’t hesitate to get in touch!</p>

        <!-- Contact Form -->
        <h3 id="contact-form">Send Us a Message</h3>

        <!-- Show success/error message -->
        <?php if (!empty($message_status)) echo $message_status; ?>

        <form method="POST">
            <label for="name">Full Name *</label><br>
            <input type="text" id="name" name="name" required>

            <label for="email">Email Address *</label><br>
            <input type="email" id="email" name="email" required>

            <label for="subject">Subject</label><br>
            <input type="text" id="subject" name="subject">

            <label for="message">Message *</label><br>
            <textarea id="message" name="message" rows="6" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </section>
</main>

<!-- Footer -->
<?php include 'include/footer.php';?>

</body>
</html>
