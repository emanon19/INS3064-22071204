# Week 02 — Homework 02: Student Grade Calculator

## Task
Build a Student Grade Calculator using PHP to process student score data, calculate statistics, assign letter grades, and display the results in a formatted HTML table. Practice PHP arrays, custom functions, control structures, sorting, and string formatting.

## Files

| File | Purpose |
|---|---|
| `grade_calculator.php` | Single PHP file containing student data, calculation functions, grade assignment, sorting logic, and HTML table output. |

## How to Run
1. Start Apache in XAMPP.
2. Place the project in `C:\xampp\htdocs\ins3064\INS3064-22071204\week-01\homework\`.
3. Open the following URL in your browser:

   `http://localhost/ins3064/INS3064-22071204/week-02/homework/grade_calculator.php`

Alternatively, run PHP's built-in development server from the project directory:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000/grade_calculator.php`.

## What I Built
- A student dataset containing at least 5 students, each with a name and multiple test scores.
- Custom PHP functions to calculate average scores and assign letter grades.
- Automatic calculation of each student's average, highest score, and lowest score.
- A sorting mechanism using `usort()` to rank students by average score in descending order.
- An HTML results table displaying rank, name, scores, average, highest, lowest, and letter grade.
- Color-coded letter grades to make the results easier to understand.
- Edge case handling for students with identical scores, zero scores, and perfect scores.

## What I Learned
- Working with indexed and associative arrays in PHP.
- Creating and using custom PHP functions.
- Applying control structures such as `if/elseif/else`, `foreach`, and `for`.
- Calculating statistics using built-in PHP functions.
- Sorting multidimensional arrays using `usort()` and custom comparison logic.
- Formatting numerical results using `round()`.
- Dynamically generating HTML table rows from PHP data.
- Handling edge cases and validating calculation results.

## Problems and How I Solved Them
- Organized student information using associative arrays and stored test scores in indexed arrays.
- Separated calculation and grade assignment logic into reusable functions to improve code readability.
- Used `usort()` with a custom comparison function to ensure students were ranked by average score in descending order.
- Tested boundary values and edge cases, including scores of 0, 100, and identical scores, to verify calculation accuracy.

## Demo Video
[Homework 02 Demo](<[YouTube URL](https://youtu.be/c27nod0p9vs?si=pCPv2C7D3cuL8VwD)>)

