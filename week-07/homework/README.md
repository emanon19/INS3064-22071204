# Week 07 — Homework 07: Advanced SQL Queries

## Task

Write 10 advanced SQL queries using the Online Bookstore database created in Homework 6.

The assignment focuses on retrieving meaningful information using JOINs, aggregate functions, subqueries, HAVING, Views, and date functions.

**Query Requirements:**

| Category | Queries | Description |
|---|---:|---|
| JOIN Queries | 1–3 | Books with authors, order details, and books with publishers and categories |
| Aggregate Queries | 4–5 | Sales by book and customer order summaries |
| Subqueries | 6–7 | Books above average price and best-selling author |
| HAVING | 8 | Customers with more than 2 reviews rated 3 or higher |
| View Creation | 9 | Create and query `v_book_sales_summary` |
| Complex Query | 10 | Monthly revenue report for the current year, including months with zero revenue |

Each query includes a description comment and an expected output comment.

## Files

| File | Purpose |
|---|---|
| `bookstore_queries.sql` | SQL script containing all 10 advanced queries, comments, expected outputs, and the book sales summary view |

**Prerequisite:** Homework 6's `bookstore_db.sql` must be executed first to create the Online Bookstore database and populate its sample data.

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Place the project files in:
   `C:\xampp\htdocs\ins3064\INS3064-22071204\week-07\homework\`
3. Open phpMyAdmin:
   `http://localhost/phpmyadmin/`
4. Make sure the Homework 6 `bookstore_db` database has been created and populated.
5. Select `bookstore_db` and open the **SQL** tab.
6. Execute the queries from `bookstore_queries.sql` individually or import the complete SQL file.
7. Verify that all 10 queries execute without errors and compare the results with the expected output comments.

## What I Built

- Created 10 advanced SQL queries using the Homework 6 Online Bookstore database.
- Used JOINs to retrieve books with authors, order details, and books with publisher and category information.
- Used GROUP BY and aggregate functions to calculate sales revenue and customer spending.
- Used LEFT JOIN to include customers who have not placed any orders.
- Used subqueries to find books above the average price and the best-selling author, including ties.
- Used HAVING to identify customers with more than 2 qualifying reviews.
- Created the `v_book_sales_summary` view to summarize book sales and review statistics.
- Created a monthly revenue report for the current year, including months with zero revenue.
- Added descriptive comments and expected output examples for every query.

## What I Learned

- How to combine data from multiple tables using explicit JOIN syntax.
- How to use aggregate functions such as COUNT(), SUM(), and AVG().
- How to group and filter aggregated results using GROUP BY and HAVING.
- How to write nested subqueries for more complex database questions.
- How to handle NULL values using COALESCE() or IFNULL().
- How to create and query SQL Views.
- How to use date functions to generate monthly reports.
- How to test SQL queries against an existing relational database.

## Problems and How I Solved Them

- **Multiple related records:** Used appropriate JOIN conditions to retrieve related data without losing relationships.
- **Customers without orders:** Used LEFT JOIN to include customers with zero orders.
- **Best-selling author ties:** Used a subquery to identify the maximum total quantity sold instead of relying on LIMIT.
- **NULL values in reports:** Used COALESCE() to display zero for missing sales or review statistics where appropriate.
- **Months without revenue:** Used a month sequence and LEFT JOIN to include all 12 months in the monthly revenue report.
- **Query correctness:** Executed queries individually against the Homework 6 database and checked their results.

## Demo Video

[Homework 07 Demo](<[YouTube URL](https://youtu.be/kbr9MJzLUs8?si=XO-7p5hYSbz7FXae)>)
