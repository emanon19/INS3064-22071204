# Week 04 — Homework 04: University Course Registration Database

## Task
Design and implement a relational database for a University Course Registration System using MySQL. Practice database schema design, primary keys, foreign keys, data types, constraints, and sample data insertion while modeling relationships between departments, instructors, students, courses, semesters, and enrollments.

## Files

| File | Purpose |
|---|---|
| `university_db.sql` | Complete SQL script containing database creation, table definitions, constraints, relationships, and sample data for the University Course Registration System. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Place the project in `C:\xampp\htdocs\ins3064\INS3064-22071204\week-04\homework\`.
3. Open phpMyAdmin in your browser:

   `http://localhost/phpmyadmin/`
4. Select the **SQL** tab and execute the contents of `university_db.sql`.
5. Verify that the `university_db` database, all tables, relationships, and sample records have been created successfully.

## What I Built
- Created the `university_db` database.
- Designed six relational tables:
  - `departments` — stores academic department information.
  - `instructors` — stores instructor information and department references.
  - `students` — stores student information and academic department references.
  - `courses` — stores course details, departments, and assigned instructors.
  - `semesters` — stores academic semester information.
  - `enrollments` — connects students, courses, and semesters, with an optional grade.
- Established one-to-many and many-to-many relationships using foreign keys.
- Inserted realistic sample data, including Vietnamese student and instructor names.
- Applied primary keys, foreign keys, unique constraints, default values, and check constraints.
- Used `AUTO_INCREMENT` for primary key identifiers.
- Added comments to explain table structures and important constraints.
- Made the SQL script re-runnable using `DROP DATABASE IF EXISTS` and `CREATE DATABASE`.

## What I Learned
- Designing relational database schemas using real-world requirements.
- Identifying entities, attributes, and relationships.
- Understanding one-to-many (1:N) and many-to-many (M:N) relationships.
- Choosing appropriate MySQL data types such as `INT`, `VARCHAR`, `DECIMAL`, `DATE`, and `ENUM`.
- Applying primary keys and foreign keys to maintain referential integrity.
- Using `NOT NULL`, `UNIQUE`, `DEFAULT`, and `CHECK` constraints.
- Modeling many-to-many relationships through junction tables.
- Inserting consistent sample data while respecting foreign key dependencies.
- Writing idempotent SQL scripts that can be executed repeatedly.

## Problems and How I Solved Them
- Created tables in dependency order to ensure referenced tables existed before defining foreign keys.
- Used the `enrollments` junction table to correctly represent many-to-many relationships between students and courses across semesters.
- Added a composite unique constraint to prevent duplicate enrollment records for the same student, course, and semester.
- Selected appropriate foreign key actions to maintain data consistency when referenced records are updated or deleted.
- Ensured sample data respected all primary key, unique, and foreign key constraints.

## Demo Video
[Homework 04 Demo](<[YouTube URL](https://youtu.be/rc3-O42YLGM?si=TQ07TrrWQd-xg3-z)>)
