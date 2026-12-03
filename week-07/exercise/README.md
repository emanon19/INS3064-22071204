# Week 07 — Exercise 07: Advanced SQL

## Task

Practice advanced SQL queries using JOINs, subqueries, aggregate functions, GROUP BY, and HAVING.

**Exercise 1: JOIN Queries**
1. Get the list of orders with customer information.
2. Get products with their category names.
3. Get categories that have no products.

**Exercise 2: Reporting & Statistics**
1. Calculate revenue by category.
2. Find the top 5 customers by total spending.
3. Find products that have never been sold.

## Files

| File | Purpose |
|---|---|
| `exercise_07.sql` | SQL script containing JOIN queries, reporting queries, and other advanced SQL examples |

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Place the project files in:
   `C:\xampp\htdocs\ins3064\INS3064-22071204\week-07\exercise\`
3. Open phpMyAdmin:
   `http://localhost/phpmyadmin/`
4. Select the database used for the exercises.
5. Open the **SQL** tab, execute the queries, and review the results.

## What I Built

- Used JOIN queries to retrieve orders with customer information.
- Retrieved products together with their category names.
- Identified categories that do not contain any products.
- Calculated revenue grouped by product category.
- Ranked the top 5 customers based on their total spending.
- Identified products that have never been sold.
- Practiced different JOIN types, subqueries, GROUP BY, and HAVING.
- Explored how to create and use SQL Views and Indexes.

## What I Learned

- How to use different types of JOIN to combine data from multiple tables.
- How to write subqueries to solve more complex database problems.
- How to aggregate and group data using GROUP BY and HAVING.
- How to generate reports and statistics from relational databases.
- How Views simplify reusable queries.
- How Indexes can improve query performance.

## Problems and How I Solved Them

- **Combining related data:** Used appropriate JOIN conditions based on primary and foreign key relationships.
- **Finding records without matches:** Used LEFT JOIN with NULL checks to identify categories and products without related records.
- **Calculating revenue and spending:** Used aggregate functions such as SUM() with GROUP BY.
- **Ranking customers:** Used ORDER BY with LIMIT to retrieve the top 5 customers.

## Demo Video

[Exercise 07 Demo](<YouTube-or-Google-Drive-URL>)
