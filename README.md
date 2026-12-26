# Student Registration Portal
Online Student Application and Registration System

Mohammed Shareef S · 1BI25CS416  
Computer Science and Engineering · Bangalore Institute of Technology

## Assignment and objective
Build a web application with HTML, CSS, JavaScript, jQuery and PHP for online application/registration. Accept information and display it in a styled browser view after successful submission. Host the application on a cloud platform.

This academic demonstration uses sample information only. It creates a printable acknowledgement without creating a permanent student record. Session files may remain on the server until PHP cleans them up. New Registration clears the current session data.

## Project structure
- index.php renders the registration and confirmation views.
- submit.php processes POST requests.
- includes/validation.php defines the choices, session settings and checks.
- css/style.css, responsive.css and print.css handle screen, mobile and A4 output.
- js/script.js uses the local js/jquery.min.js library.
- assets/images/campus.svg is the banner illustration. assets/icons is reserved for local icons.
- Dockerfile and .dockerignore define the production build. .gitignore excludes local settings and logs.

## Requirements and workflow
1. Enter personal and contact details. HTML fieldsets and legends group related controls. Labels identify inputs, radio buttons allow one gender choice, selects restrict options and textareas accept longer responses.
2. Choose a course, branch, qualification, passing year and result. JavaScript derives age, checks required values, tracks progress and counts comments. jQuery rebuilds the branch menu and changes the marks limit for CGPA.
3. Choose optional languages and interests using checkboxes. Review the preview dialog and accept the declaration. Reset clears the visible form after confirmation.
4. Submit sends a POST body and session token. PHP verifies the token, checks formats and allowed choices, recalculates age and returns the form with errors if necessary. Valid data replaces the temporary session copy. The server rotates the token and generates a random reference and IST timestamp.
5. PHP escapes values into tables. CSS Grid switches from two columns to one on small screens. Inter and Font Awesome load from external stylesheets. Print opens the system dialog. For a PDF choose Save as PDF in the destination or macOS PDF menu. Edit restores the session copy.

## Run locally
From the project directory with PHP 8.x installed, run `php -S localhost:8000` and open http://localhost:8000. Stop with Ctrl+C.

With Docker Desktop running and writable, run:
```
docker build -t student-registration-portal .
docker run --rm -p 8000:10000 student-registration-portal
```

## Publication
Target repository: https://github.com/mohammedshareefscse/student-registration-portal  
Live URL pending verification.

Push main to GitHub. In Render create a Web Service from that repository, select Docker, use the repository root and Dockerfile, choose the free instance and name it student-registration-portal. Apache uses PORT (default 10000). Verify the assigned HTTPS address by submitting sample details, checking the reference, editing and clearing the record.

## Viva questions
1. What is HTML? It describes the structure of a page.
2. Why use a label? It connects a caption to its input.
3. What does a fieldset do? It groups related controls under a legend.
4. How do radio buttons differ from checkboxes? Radios sharing a name select one option. Checkboxes can select many.
5. What is CSS Grid? A layout system using rows and columns.
6. What is a media query? A rule that applies styles under conditions such as screen width or printing.
7. How is age calculated? Subtract birth year from current year and subtract one if the birthday is still ahead.
8. What is an event? A browser notification such as input, change or submit.
9. Why use JavaScript validation? It gives immediate feedback before submission.
10. What is jQuery? A JavaScript library for document manipulation and events.
11. What does .on() do? It registers an event handler.
12. What is POST? An HTTP method that carries submitted fields in the request body.
13. Why validate again in PHP? A client can bypass browser checks.
14. What does htmlspecialchars do? It encodes HTML-sensitive characters so submitted text displays safely.
15. Why use a session token? It lets PHP check that the submission carries the value issued to this session and reject reused tokens after success.
