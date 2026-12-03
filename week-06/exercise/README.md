# Week 06 — Exercise 06: Database Design

## Task

Design two relational databases based on the given requirements:

**Exercise 1: Blog Database Design**
- Users (authors)
- Categories
- Posts
- Comments
- Tags (many-to-many relationship with Posts)

**Exercise 2: Library Database Design**
- Books
- Members
- Borrowings (borrowing records)
- Authors (many-to-many relationship with Books)

## Files

| File | Purpose |
|---|---|
| `exercise_06.sql` | SQL script containing the database and table definitions for both exercises |

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Place the project files in:
   `C:\xampp\htdocs\ins3064\INS3064-22071204\week-06\exercise\`
3. Open phpMyAdmin:
   `http://localhost/phpmyadmin/`
4. Open the **SQL** tab and execute the SQL script.
5. Verify that both databases and their tables have been created successfully.

## What I Built

- Designed a Blog Database with tables for users, categories, posts, comments, and tags.
- Created a many-to-many relationship between posts and tags using a junction table.
- Designed a Library Database with tables for books, members, borrowings, and authors.
- Created a many-to-many relationship between books and authors using a junction table.
- Defined primary keys, foreign keys, and relationships to maintain data integrity.

## What I Learned

- How to translate application requirements into relational database structures.
- How to identify entities and define their relationships.
- How to implement many-to-many relationships using junction tables.
- How primary keys and foreign keys maintain referential integrity.
- How to design databases for different application domains.

## Problems and How I Solved Them

- **Many-to-many relationships:** Used junction tables to connect posts with tags and books with authors.
- **Data integrity:** Defined primary keys and foreign keys to establish relationships between tables.
- **Database structure:** Organized entities into separate tables to reduce data duplication and improve maintainability.

## Demo Video

[Exercise 06 Demo](<YouTube-or-Google-Drive-URL>)