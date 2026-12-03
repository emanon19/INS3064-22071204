# Week 03 — Homework 03: Registration & Survey Form

## Task
Build a multi-page Registration & Survey Form application using PHP. Practice HTML form handling, `$_POST`, server-side validation, PHP sessions, redirects, and input sanitization while transferring user data across multiple pages.

## Files

| File | Purpose |
|---|---|
| `register.php` | Registration form with server-side validation, inline error messages, and preservation of previously entered values. |
| `survey.php` | Survey form for collecting programming language preferences, experience level, and interests. |
| `summary.php` | Summary page displaying all collected registration and survey data, with a Start Over option to reset the session. |

## How to Run
1. Start Apache in XAMPP.
2. Place the project in `C:\xampp\htdocs\ins3064\INS3064-22071204\week-03\homework\`.
3. Open the following URL in your browser:

   `http://localhost/ins3064/INS3064-22071204/week-03/homework/register.php`

4. Complete the registration form, proceed to the survey, and submit it to view the summary page.
Alternatively, run PHP's built-in development server from the project directory:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000/register.php`.

## What I Built
- A three-page registration and survey application.
- A registration form collecting full name, email, password, password confirmation, age, and gender.
- Server-side validation with field-specific error messages and preservation of previously entered values when validation fails.
- A survey form collecting favorite programming language, experience level, and multiple interests.
- PHP session management to maintain user data across all three pages.
- A summary page displaying the collected registration and survey information.
- A personalized thank-you message using the registered user's name.
- A Start Over feature that destroys the current session and returns to the registration page.

## What I Learned
- Handling HTML form submissions using the `$_POST` superglobal.
- Validating user input on the server side using PHP.
- Managing state across multiple pages with `session_start()` and `$_SESSION`.
- Redirecting users using `header('Location: ...')`.
- Preserving previously submitted form values after validation errors.
- Handling radio buttons, dropdown selections, and multiple checkboxes.
- Sanitizing output with `htmlspecialchars()` to prevent cross-site scripting (XSS).
- Destroying sessions using `session_unset()` and `session_destroy()`.

## Problems and How I Solved Them
- Organized PHP validation and session logic at the beginning of each file to prevent output before HTTP redirects.
- Used session variables to transfer registration and survey data between pages without relying on URL parameters.
- Preserved submitted form values after validation failures while ensuring password fields were cleared.
- Restricted access to the survey and summary pages by checking whether the required session data existed.
- Applied `htmlspecialchars()` when displaying user-submitted data to prevent XSS vulnerabilities.

## Demo Video
[Homework 03 Demo](<[YouTube URL](https://youtu.be/bVZDjf26Jto?si=nuA5AK6vWKu8LJ2E)>)

