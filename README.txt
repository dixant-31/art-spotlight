================================================================================
                    ARTSPOTLIGHT — ARTIST INFORMATION PORTAL
                       ACADEMIC PROJECT REPORT & SETUP GUIDE
                             ACADEMIC YEAR: 2026–2027
================================================================================

1. PROJECT OVERVIEW
--------------------------------------------------------------------------------
Project Name     : ArtSpotlight — Dynamic Artist Directory & Analytics Platform
Academic Session : 2026–2027
Degree / Program : Bachelor of Computer Applications (BCA) / MCA
Architecture     : 3-Tier Web Architecture (Client-Side, Server-Side, Relational DB)
Frontend Stack   : HTML5, Modern CSS3 (Grid & Flexbox), ES6 JavaScript
Backend Stack    : Pure Core PHP 8.x (Object-Oriented PDO Database Layer, >90% PHP)
Database Engine  : MySQL / MariaDB (via XAMPP phpMyAdmin)
Server Suite     : XAMPP (Apache HTTP Server 2.4+ & MySQL 8.0+)

Key Highlighted Capabilities:
 - Dual-Stage Auto Database Setup (Automatic DB & schema initialization if not created)
 - Real-Time "Who Saw My Profile" Visitor History Log & Analytics
 - Time-to-Time Live Artist Updates & Broadcast Ribbon
 - Artist Verification Lifecycle (Application -> Review -> Approve/Decline)
 - Direct Booking Inquiry Messaging Desk
 - Community Safety Moderation (Report Artist modal & Admin 1-Click Suspension)


2. FOLDER STRUCTURE
--------------------------------------------------------------------------------
artspotlight/
├── index.php                 -> Public Homepage (Hero Split, Marquee Ticker, Featured Spotlights, Live Updates)
├── artists.php               -> Artist Directory (Approved Artists Filter, Instant Search, View Counts)
├── artist-details.php        -> Individual Profile (Live Views Counter, Analytics Logger, Inquiry Desk, Report Modal)
├── about.php                 -> "How It Works" 3-Pillar Architectural Guide (Curators, Artists, Administrators)
├── contact.php               -> Validated Contact & Feedback Form
├── database.sql              -> Complete MySQL Schema (6 tables), Foreign Keys & Seed Records
├── README.txt                -> Complete Setup, Testing & Viva Examination Guide
│
├── config/
│   └── database.php          -> Bulletproof PDO Connection & Dual-Stage Auto-Schema Initializer
│
├── includes/
│   ├── header.php            -> Global Sticky Responsive Navbar & Brand Header
│   ├── footer.php            -> Global Multi-column Footer & Security Architecture
│   └── functions.php         -> Utility Library (Sanitization, Auth Guards, Time Helpers)
│
├── admin/
│   ├── auth.php              -> Admin Session Authentication Guard
│   ├── login.php             -> Secure Admin Login with Bcrypt Verification
│   ├── dashboard.php         -> Admin Metrics Overview, Pending Verification Desk, Safety Moderation
│   ├── manage-artists.php    -> Interactive Artists CRUD Table, Status Filter & 1-Click Suspend/Approve
│   ├── add-artist.php        -> Add Artist Form with MIME-Validated File Upload & Location
│   ├── edit-artist.php       -> Edit Artist Form with Status & Location Management
│   ├── delete-artist.php     -> Safe Delete Controller with Local File Cleanup
│   └── logout.php            -> Session Destruction & Redirect Controller
│
├── artist/
│   ├── auth.php              -> Artist Portal Authentication Guard
│   ├── login.php             -> Artist Self-Login Portal (Email & Password)
│   ├── register.php          -> Artist Self-Registration (Auto-submits as 'pending' for review)
│   ├── dashboard.php         -> Personal Dashboard: "Who Saw My Profile", Post Updates, Inquiries Inbox
│   ├── profile.php           -> Self-Service Bio, Category, Location, Skills & Photograph Editor
│   └── logout.php            -> Artist Session Logout Handler
│
├── assets/
│   ├── css/
│   │   ├── style.css         -> Public Website Stylesheet (Deep Purple/Amber Gold Palette & Marquee)
│   │   └── admin.css         -> Dashboard & Table Management Stylesheet
│   ├── js/
│   │   └── script.js         -> Mobile Menu Toggle, Delete Confirmations, Image Previews
│   └── images/
│       ├── logo.svg          -> Vector ArtSpotlight Logo
│       └── placeholder.svg   -> Neutral Avatar Fallback Image
│
└── uploads/                  -> Dedicated Directory for Uploaded Artist Photographs


3. STEP-BY-STEP XAMPP INSTALLATION & RUN GUIDE
--------------------------------------------------------------------------------
STEP 1: Download & Install XAMPP
  - Visit https://www.apachefriends.org and download XAMPP for Windows, macOS, or Linux.
  - Install XAMPP into its default location (e.g. C:\xampp on Windows).

STEP 2: Start Apache and MySQL
  - Open the XAMPP Control Panel.
  - Click "Start" next to Apache. (Green indicator confirms port 80/443).
  - Click "Start" next to MySQL. (Green indicator confirms port 3306).

STEP 3: Place the Project Files into htdocs
  - Copy or extract the `artspotlight` folder into:
      Windows: C:\xampp\htdocs\artspotlight
      macOS  : /Applications/XAMPP/xamppfiles/htdocs/artspotlight
      Linux  : /opt/lampp/htdocs/artspotlight

STEP 4: Database Setup (100% AUTOMATIC or MANUAL)
  A. FULLY AUTOMATIC SETUP (Zero Manual SQL Execution Required):
     - Simply open your browser and go to: http://localhost/artspotlight/
     - `config/database.php` will automatically detect that `artspotlight_db` does not
       exist, create it, and execute `database.sql` to populate all 6 tables and seed data!
  
  B. MANUAL SETUP VIA PHPMYADMIN (Alternative standard method):
     - Open: http://localhost/phpmyadmin/
     - Click the "Import" tab at the top.
     - Click "Choose File" and select `C:\xampp\htdocs\artspotlight\database.sql`.
     - Click "Go" at the bottom of the page.
     - The script will create `artspotlight_db` with all tables, keys, and initial seed data.

STEP 5: Launch the Application
  - Public Website    : http://localhost/artspotlight/
  - Artist Directory  : http://localhost/artspotlight/artists.php
  - How It Works Page : http://localhost/artspotlight/about.php
  - Artist Portal     : http://localhost/artspotlight/artist/login.php
  - Admin Panel       : http://localhost/artspotlight/admin/login.php


4. DEFAULT DEMO LOGIN CREDENTIALS
--------------------------------------------------------------------------------
A. ADMINISTRATOR LOGIN:
   URL      : http://localhost/artspotlight/admin/login.php
   Username : admin
   Password : admin123
   Features : Review pending artist applications, approve/decline, moderate safety
              reports, suspend violating artists, full CRUD on all profiles.

B. APPROVED ARTIST LOGIN:
   URL      : http://localhost/artspotlight/artist/login.php
   Email    : aarav.sharma.booking@gmail.com
   Password : artist123
   Features : View "Who Saw My Profile" viewer analytics, broadcast time-to-time
              updates, manage booking inquiries, update profile & photograph.

B. SAMPLE ARTIST LOGIN:
   URL      : http://localhost/artspotlight/artist/login.php
   Email    : aarav.sharma.booking@gmail.com
   Password : artist123
   Role     : Edit personal profile, biography, skills, and photograph.

(Any visitor can also click "Register Free" on the Artist Login page to create
a brand-new artist profile immediately).


5. COMPREHENSIVE TESTING CHECKLIST
--------------------------------------------------------------------------------
Test Case 1: Homepage Rendering
- Action   : Navigate to http://localhost/artspotlight/
- Expected : Header with logo, Hero banner, Top 4 featured artists from MySQL,
             8 category cards, and responsive footer load without error.

Test Case 2: Artist Search & Filtering
- Action   : In `artists.php`, search for "guitar" or select category "Musicians".
- Expected : Table filters dynamically; Marcus Vance is returned.
- Action   : Search for "XYZNotFound"
- Expected : Friendly "No Artists Found" empty state with "Reset Search" button.

Test Case 3: Detailed Artist Profile
- Action   : Click "View Full Profile" on any artist card.
- Expected : URL loads `artist-details.php?id=1`. Displays name, high-res photo,
             biography, skills badges, experience, and contact info.
- Action   : Enter invalid ID e.g. `artist-details.php?id=9999`.
- Expected : Friendly "Artist Profile Not Found" warning without PHP error stack.

Test Case 4: Admin Authentication Security
- Action   : Enter incorrect credentials in `admin/login.php`.
- Expected : Error message "Invalid username or password".
- Action   : Attempt direct URL access to `admin/dashboard.php` while unauthenticated.
- Expected : Forced redirect to `admin/login.php?error=unauthorized`.
- Action   : Enter `admin` / `admin123`.
- Expected : Session regenerated; dashboard loads with metrics and recent entries.

Test Case 5: Artist CRUD — Create & Upload
- Action   : In Admin Panel, click "+ Add New Artist".
- Expected : Form renders; submit with valid fields and a JPG/PNG image.
- Expected : Image saved to `uploads/` with safe hashed filename, record inserted
             into MySQL, success flash banner displayed in `manage-artists.php`.

Test Case 6: Artist CRUD — Edit & Delete
- Action   : Click "Edit" on an artist; update experience or skills; save.
- Expected : Record updates in MySQL and reflects instantly in public profile.
- Action   : Click "Delete" on an artist.
- Expected : Browser prompts confirmation modal; on confirmation, record and local
             photo are removed from database and disk.

Test Case 7: Artist Self-Registration & Portal
- Action   : Go to `artist/register.php`, register a new vocalist account.
- Expected : Account created, session started, redirected to `artist/dashboard.php`
             with live profile preview.


6. COMMON TROUBLESHOOTING & SOLUTIONS
--------------------------------------------------------------------------------
Problem 1: Apache Fails to Start (Port 80/443 in use)
Solution : Open XAMPP Control Panel -> Config -> Apache (httpd.conf).
           Change `Listen 80` to `Listen 8080`.
           Access the site at: http://localhost:8080/artspotlight/

Problem 2: MySQL "Access Denied for user 'root'@'localhost'"
Solution : Check `config/database.php`. If your MySQL has a root password,
           set `$db_pass = 'your_password';`.

Problem 3: "Failed to open stream: Permission Denied" on Image Upload
Solution : Ensure the `uploads/` folder has write permissions.
           On Linux/macOS: `chmod 777 uploads` or `chown -R www-data:www-data uploads`.

Problem 4: PHP PDO Driver Missing
Solution : In `php.ini`, ensure `extension=pdo_mysql` is uncommented.


7. VIVA EXAMINATION PREPARATION (Q&A GUIDE)
--------------------------------------------------------------------------------
Q1: Why did you use PDO (PHP Data Objects) instead of mysqli?
A1: PDO supports multiple database backends, provides uniform syntax, supports
    named prepared statements, and offers robust exception handling using PDOException.

Q2: How does the application protect against SQL Injection?
A2: By utilizing parameterized prepared statements ($stmt->prepare and $stmt->execute).
    User inputs are sent as parameters separately from the SQL query syntax, preventing
    attackers from altering the query structure.

Q3: How are passwords stored and authenticated securely?
A3: Passwords are NEVER stored in plaintext. They are hashed using PHP's
    `password_hash($password, PASSWORD_BCRYPT)`, which incorporates a cryptographically
    secure salt and adaptive work factor. Authentication uses `password_verify()`.

Q4: How does the application protect against Cross-Site Scripting (XSS)?
A4: All user-supplied output displayed in HTML is filtered through the helper function
    `sanitize()`, which utilizes `htmlspecialchars($data, ENT_QUOTES, 'UTF-8')`.

Q5: What is the purpose of session_regenerate_id(true)?
A5: It regenerates the session ID upon successful login to prevent Session Fixation attacks.

Q6: How does the file upload ensure safety against malicious script execution?
A6: The upload handler validates the real MIME type via `finfo_file()` (not merely the
    file extension), restricts maximum filesize to 2MB, generates an unpredictable
    random filename using `bin2hex(random_bytes(4))`, and stores files outside code paths.

================================================================================
           End of ArtSpotlight Academic Documentation (2026–2027)
================================================================================
