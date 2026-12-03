# Week 06 — Homework 06: Online Bookstore Database Design

## Task

Design and implement a complete relational database for an Online Bookstore system.

The assignment includes:
- Designing an Entity-Relationship Diagram (ERD).
- Normalizing the database to Third Normal Form (3NF).
- Creating the SQL schema with appropriate constraints and relationships.
- Inserting realistic sample data to demonstrate the database structure.

## Files

| File | Purpose |
|---|---|
| `bookstore_erd.md` | Text-based ERD showing all entities, attributes, primary keys, foreign keys, and relationships |
| `bookstore_db.sql` | Complete SQL script containing the 3NF explanation, table definitions, constraints, and sample data |

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Place the project files in:
   `C:\xampp\htdocs\ins3064\INS3064-22071204\week-06\homework\`
3. Open phpMyAdmin:
   `http://localhost/phpmyadmin/`
4. Open the **Import** tab and select `bookstore_db.sql`, or open the **SQL** tab and execute the script.
5. Verify that the database, all 10 tables, and sample records have been created successfully.
6. Open `bookstore_erd.md` in a Markdown editor or GitHub to review the ERD.

## What I Built

- Designed an Online Bookstore database with 10 tables:
  - `authors`
  - `publishers`
  - `categories`
  - `books`
  - `book_authors`
  - `book_categories`
  - `customers`
  - `orders`
  - `order_items`
  - `reviews`
- Implemented many-to-many relationships between books and authors, and books and categories using junction tables.
- Implemented one-to-many relationships between publishers and books, customers and orders, orders and order items, and customers/books and reviews.
- Created a text-based ERD showing all entities, attributes, keys, and relationship cardinalities.
- Applied First, Second, and Third Normal Forms (1NF, 2NF, and 3NF).
- Added primary keys, foreign keys, unique constraints, check constraints, default values, and appropriate delete/update actions.
- Inserted realistic sample data, including books, authors, publishers, categories, customers, orders, order items, and reviews.

## What I Learned

- How to design a relational database from functional requirements.
- How to identify entities, attributes, primary keys, and foreign keys.
- How to represent one-to-many and many-to-many relationships.
- How junction tables resolve many-to-many relationships.
- How to normalize a database to 3NF and reduce data redundancy.
- How to use SQL constraints to maintain data integrity.
- How to create and populate a complete database using MySQL.

## Problems and How I Solved Them

- **Many-to-many relationships:** Created `book_authors` and `book_categories` junction tables to connect related records.
- **Database normalization:** Separated entities into individual tables and used foreign keys to avoid unnecessary duplication and transitive dependencies.
- **Data integrity:** Applied primary keys, foreign keys, unique constraints, and check constraints to prevent invalid data.
- **Sample data relationships:** Inserted records in the correct order to ensure all foreign key references were valid.

## Demo Video

[Homework 06 Demo](<[YouTube URL](https://youtu.be/Hu226B_8SJE?si=RQ5q3d_8hYKafrq5)>)
