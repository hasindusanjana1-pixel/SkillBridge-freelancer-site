# SkillBridge
Student freelancing and collaborative project marketplace.

## Setup
1. Extract this folder into C:\\xampp\\htdocs\\.
2. Start Apache and MySQL in XAMPP.
3. In phpMyAdmin import database/skillbridge_db.sql.
4. Check config/database.php (default database is `skillbridge_db_full`, XAMPP root user, blank password).
5. Open http://localhost/SkillBridge/.

Modules: student/client registration and login, dashboards, job posting/search/details, applications, team creation/join requests, basic recommendations, demo payments/payroll, currency converter, video-call integration placeholder.

Important: Payment, live AI recommendations, live exchange rates, and video calls need external provider credentials/services. Payment and currency screens are demo only; do not use for real transactions. Configure HTTPS, CSRF, email verification, backups, and production secrets before deployment.
