# Online Registration Form Web Application

A complete web application built with HTML, CSS, JavaScript, jQuery, and PHP that accepts registration details, validates inputs on the client side, and displays a formatted, printable application summary on submission.

## Files Included
- `index.html`: Registration form with client-side jQuery validation.
- `style.css`: Styling for the form, output summary card, and `@media print` layout.
- `process.php`: PHP backend that sanitizes submitted data and renders the formatted confirmation page with a Print button.
- `Dockerfile`: Configured with `php:8.2-apache` for deploying directly on cloud platforms like Render.
