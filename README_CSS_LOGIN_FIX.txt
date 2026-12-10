ARTSPOTLIGHT CSS + DEMO LOGIN FIX

IMPORTANT:
- This ZIP includes the XAMPP PHP site in the "artspotlight" folder.
- Back up your current C:\xampp\htdocs\artspotlight folder before replacing files.
- Do NOT import database.sql into a database that already contains artist records. It includes table creation/reset statements.

CSS:
1. Copy the updated folder contents into your existing C:\xampp\htdocs\artspotlight folder, or replace only:
   assets\css\style.css
   assets\css\admin.css
2. In the browser press Ctrl + F5 to refresh cached CSS.

Demo login repair (only if you use the seeded demo accounts):
1. Open http://localhost/phpmyadmin
2. Select artspotlight_db.
3. Click Import and import ONLY fix_demo_logins.sql from this package (or open it in SQL tab and run it).
4. Admin demo login: username admin / password admin123
5. Sample artist demo login: aarav.sharma.booking@gmail.com / password artist123
   Other sample artist accounts listed in the SQL use the same demo password artist123.
This repair only updates the admin username "admin" and the listed sample artist emails; it does not delete artist records.

If an artist account you registered yourself still cannot log in, use the exact email and password used during registration. Do not reset it through the demo SQL unless it is one of the listed sample accounts.
