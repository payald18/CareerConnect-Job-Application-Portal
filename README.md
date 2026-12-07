# CareerConnect – Job Application Portal

A responsive job application form built with HTML, CSS, JavaScript, jQuery and PHP. It validates applicant details, accepts a PDF resume upload and displays a formatted application receipt.

## Features
- Personal and contact details
- Job role and work preferences
- Education, skills and experience details
- PDF resume upload (maximum 2 MB)
- Client-side validation with JavaScript/jQuery
- Server-side validation with PHP
- CSRF token verification and output escaping
- Printable application receipt
- No database required

## Requirements
- PHP 8+ (recommended)
- Apache server (XAMPP works)
- Internet connection for Google Fonts and jQuery CDN

## Run locally with XAMPP
1. Extract this folder into `C:\xampp\htdocs\CareerConnect_Job_Application`.
2. Open XAMPP Control Panel and start **Apache**. MySQL is not required.
3. Open `http://localhost/CareerConnect_Job_Application/` in your browser.
4. Fill the form and upload a PDF smaller than 2 MB.

Do not use VS Code Live Server to run PHP. Use Apache through `localhost`.

## Important: no permanent storage
This is a demonstration project. The uploaded resume is checked and processed during the request, but it is not saved to a folder or database. The receipt only displays the uploaded file's name. Application data is not stored after the response.

## Cloud hosting
You can deploy to a PHP-compatible host that supports file uploads. Upload `index.php`, `submit.php`, and the `assets` folder to the host's web root. Check the host's PHP upload limits and ensure HTTPS is enabled. No database setup is needed.

## Safety note
Use sample information for testing. Do not upload real identity documents or sensitive personal information to an untrusted demo site.
