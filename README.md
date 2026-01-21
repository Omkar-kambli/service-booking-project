Online Service Booking System
PHPMySQL

A web-based platform to book home services (like Electricians, Plumbers, Cleaners). It connects Customers, Vendors (Service Providers), and Admins in one place.

👥 User Roles
Customer: Can browse services, book appointments, and track status.
Vendor: Can manage their profile, add services, and approve/reject bookings.
Admin: Controls all users, manages categories, and views booking analytics (Charts).
🚀 How to Install & Run
Since you are using XAMPP (or WAMP), follow these simple steps:

1. Download the Files
Click the "Code" button on this repository and select "Download ZIP".
Extract the ZIP file on your computer.
2. Move to Server
Copy the extracted folder.
Paste it into your XAMPP folder: C:\xampp\htdocs\
3. Setup Database
Open your browser and go to http://localhost/phpmyadmin.
Create a new database named service_booking.
Import the database.sql file (included in this project folder) into this database.
4. Configuration
Open the project folder and find the database connection file (usually named config.php or db.php).
Make sure the settings match your XAMPP:
$servername = "localhost";$username = "root";$password = ""; // Keep empty for XAMPP$dbname = "service_booking";
5. Run the Project
Open your browser and type: httplocalhost/your-folder-name
🛠️ Tech Stack
Language: PHP
Database: MySQL
Charts: Chart.js (for Admin Dashboard)
