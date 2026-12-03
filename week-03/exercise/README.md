# Week 03 — Exercise 03: PHP Forms and Form Processing

## Task
Practice creating and processing HTML forms using PHP. Build a contact form with validation, a calculator form for basic arithmetic operations, and a login form with hardcoded credentials and failed login attempt tracking.

## Files

| File | Purpose |
|---|---|
| `contact.php` | Contact form with input validation and success/error messages. |
| `calculator.php` | Calculator form that accepts two numbers, performs the selected arithmetic operation, and displays the result. |
| `login.php` | Login form with hardcoded credential checking and failed login attempt counting. |

## How to Run
1. Start Apache in XAMPP.
2. Place the project in `C:\xampp\htdocs\ins3064\INS3064-22071204\week-03\exercise\`.
3. Open the following URLs in your browser:
   - Contact Form: `http://localhost/ins3064/INS3064-22071204/week-03/exercise/contact.php`
   - Calculator Form: `http://localhost/ins3064/INS3064-22071204/week-03/exercise/calculator.php`
   - Login Form: `http://localhost/ins3064/INS3064-22071204/week-03/exercise/login.php`

## What I Built

- **Exercise 1 — Contact Form**
  - Created a form with full name, email, phone number, and message fields.
  - Implemented server-side validation for all fields.
  - Displayed success and error messages based on validation results.

- **Exercise 2 — Calculator Form**
  - Created a form that accepts two numeric inputs.
  - Added a dropdown to select the arithmetic operation.
  - Processed the selected operation and displayed the calculated result.

- **Exercise 3 — Login Form**
  - Created a login form with hardcoded credentials (`admin` / `123456`).
  - Implemented username and password verification.
  - Displayed login success or failure messages.
  - Counted failed login attempts.

## What I Learned
- Creating and structuring HTML forms.
- Understanding the differences between GET and POST methods.
- Processing form submissions using `$_GET` and `$_POST`.
- Validating and sanitizing user input in PHP.
- Displaying dynamic success and error messages.
- Building self-processing forms that handle submissions within the same PHP file.
- Implementing basic authentication logic and tracking failed login attempts.

## Problems and How I Solved Them
- Added server-side validation to prevent empty or invalid form submissions.
- Used `htmlspecialchars()` to safely display user-submitted data.
- Handled different calculator operations using conditional statements and checked for division by zero.
- Used a counter to track failed login attempts and provide feedback after unsuccessful logins.

## Demo Video
[Exercise 03 Demo](<YouTube-or-Google-Drive-URL>)