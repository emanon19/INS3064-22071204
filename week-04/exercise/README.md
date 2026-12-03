
# Week 03 — Exercise 03: Introduction to MySQL

## Task
Practice database creation and table design using MySQL and phpMyAdmin. Create databases for student management and an online shop, then design a relational database for a library management application.

## Files

| File | Purpose |
|---|---|
| `exercise_03.sql` | SQL script containing database creation, table definitions, relationships, and constraints for the exercises. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Place the project in `C:\xampp\htdocs\ins3064\INS3064-22071204\week-04\exercise\`.
3. Open phpMyAdmin in your browser:

   `http://localhost/phpmyadmin/`
4. Select the **Import** tab and import `exercise_03.sql` to execute the SQL statements.
5. Verify that the databases and tables have been created successfully.

## What I Built
- **Exercise 1 — Student Management Database**
  - Created the `student_management` database.
  - Designed the `students` table to store student information, including student ID, name, email, phone, class, GPA, and creation timestamp.
  - Designed the `classes` table to store class names and departments.

- **Exercise 2 — Online Shop Database**
  - Created the `shop_db` database.
  - Designed the `categories` table to store product categories and descriptions.
  - Designed the `products` table to store product information, prices, stock quantities, and category relationships.

- **Exercise 3 — Library Management Database**
  - Designed a relational database to manage books, readers, and borrowing records.
  - Identified the necessary tables and relationships between them.
  - Applied primary keys and foreign keys to maintain referential integrity.

## What I Learned
- Understanding the concepts of databases and MySQL.
- Using phpMyAdmin to create and manage databases.
- Creating databases and tables using SQL statements.
- Choosing appropriate data types for different columns.
- Understanding primary keys, foreign keys, and other database constraints.
- Designing relationships between tables.
- Applying relational database concepts to real-world applications.

## Problems and How I Solved Them
- Selected appropriate data types based on the information each column stores.
- Used primary keys to uniquely identify records in each table.
- Established foreign key relationships to connect related tables and maintain data consistency.
- Considered the relationships between books, readers, and borrowing records when designing the library database.

## Demo Video
[Exercise 03 Demo](<YouTube-or-Google-Drive-URL>)
