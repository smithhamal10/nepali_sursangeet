# Nepali Sursangeet

Responsive Nepali music streaming starter built with HTML, CSS, JavaScript, PHP and MySQL.

## Requirements
- PHP 8.1+ with PDO MySQL, fileinfo, session support
- MySQL 8+
- Apache/Nginx (Apache `.htaccess` included)
- HTTPS in production

## Setup
1. Create a MySQL database, e.g. `nepali_sursangeet`.
2. Import `database/schema.sql`.
3. Copy `config/config.example.php` to `config/config.php` and set database credentials.
4. Set `BASE_URL` in config to the public URL of this project (no trailing slash).
5. Make `uploads/audio/` writable by the PHP process.
6. Configure your web server document root to this project directory, or preferably to `public/` and adjust paths accordingly. For this starter, the project root is the document root; deny access to `config/`, `database/`, and `includes/`.
7. Register an account. To make the first admin, run:
   `UPDATE users SET role='admin' WHERE email='your@email.com';`
8. Sign in as admin and upload audio files for which you have distribution rights.

## Subscription/payment notes
- Every new account receives a 7-day trial from registration.
- Premium is NPR 300 for 30 days.
- This starter intentionally does not collect card details or pretend a payment succeeded.
- Connect a verified Khalti/eSewa merchant account on the server and verify payment callbacks server-side before calling the subscription activation logic. Until then, users can submit a payment reference and an admin can activate premium manually (extend this starter as needed).

## Music rights
Do not rip, scrape, or extract audio from YouTube. Upload only audio you own or are licensed to distribute. YouTube availability does not grant audio redistribution rights. This application stores licensed audio files and streams them through an authenticated endpoint.

## Offline playback
Premium users can download tracks through the authenticated download endpoint. Browser downloads require the user to download while online; after that, files can be played offline using the device's audio player. This is not DRM and downloaded files may be copied. For stronger protection, use a licensed DRM-capable streaming provider.
