# Online Student Application Portal

A student application form built with HTML5, CSS3, JavaScript, jQuery and PHP. The PHP backend validates submitted information and displays a formatted application summary.

## Features

- Personal, academic and application details
- Client-side JavaScript/jQuery validation
- Server-side PHP validation
- Allowlisted dropdown and checkbox values
- Formatted application confirmation page
- Unique application reference number
- Print-friendly application summary
- Responsive layout
- Docker deployment configuration for Render

## Run locally with XAMPP

1. Install and open XAMPP.
2. Copy the `student-application` folder into XAMPP's `htdocs` directory.
3. Start Apache from the XAMPP Control Panel.
4. Open `http://localhost/student-application/` in your browser.
5. Complete the form and submit it.

PHP is required. Opening `index.php` directly as a local file will not execute PHP.

## Render deployment

1. Create a GitHub repository and upload all files in this folder, including `Dockerfile` and `.dockerignore`.
2. In Render, choose **New → Web Service** and connect the repository.
3. Select **Docker** as the runtime/environment.
4. Set the Dockerfile path to `./Dockerfile`.
5. Choose an available instance plan and deploy.
6. Open the Render URL after the deployment succeeds.
7. Test the form with both valid and invalid information.

The Docker image uses PHP 8.2 with Apache. The startup script reads Render's `PORT` environment variable and uses `10000` if it is not set. Apache listens on all interfaces.

## USN validation

The example format is `1BI24CS233`. The current accepted branch codes are `CS`, `IS`, `EC`, `EE`, `ME` and `CV`. Update the regular expression in `process.php` and `script.js` if your institution uses other USN codes.

## Notes

- No database is used; submitted values are validated and displayed in the same HTTP request.
- This assignment implementation does not permanently save applications.
- Google Fonts and jQuery are loaded from CDNs, so those resources require internet access.
- Render free instances, if selected, may spin down after inactivity.
