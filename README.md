# Student Enrollment System (PHP & MySQL)

This is a simple, but more professional, **Student Enrollment System** built for beginners using **PHP**, **HTML**, **CSS**, and **MySQL**.

It demonstrates full **CRUD** in a clean way, with:
- **Create** and **Read** (insert, list, search students)
- **Update** (edit existing students)
- **Delete** (remove students)

---

## How to Set Up

1. **Create the database and tables**
   - Open your MySQL tool (phpMyAdmin, MySQL Workbench, or terminal).
   - Run the SQL script in `database.sql`.
   - This will:
     - Create a database named `school_db`.
     - Create two tables:
       - `students` (`id`, `name`, `email`)
       - `courses` (`id`, `course_name`, `teacher`)

2. **Configure the database connection**
   - Open `db.php`.
   - Make sure these values match your local MySQL setup:
     - `$host = "localhost";`
     - `$user = "root";`
     - `$pass = "";` (set your password if you have one)
     - `$dbname = "school_db";`

3. **Run the project**
   - Place all files in your web server directory (for example, `htdocs` for XAMPP).
   - Start **Apache** and **MySQL** in your local server (XAMPP, WAMP, etc.).
   - Open your browser and go to:
     - `http://localhost/student-enrolment/index.php` (or the folder name you used)
     - `index.php` shows all enrolled students, includes a search bar, and exposes Edit/Delete actions.
     - `admin.php` lets you insert new students.

---

## Files Overview

- **`database.sql`**: SQL script to create the `school_db` database, `students` and `courses` tables, and some sample data.
- **`db.php`**: PHP file that connects to the MySQL database using `mysqli`.
- **`style.css`**: Shared stylesheet that gives the app a clean, modern UI.
- **`admin.php`**: Admin page with an HTML form to **insert** new students into the database.
- **`index.php`**: Main page that **lists**, **searches**, **edits**, and **deletes** students.
- **`edit_student.php`**: Page to **update** an existing student.
- **`delete_student.php`**: Small script to **delete** a student by ID.
- **`README.md`**: This documentation file.

---

## CRUD Operations Explained

CRUD stands for:

- **C** – Create
- **R** – Read
- **U** – Update
- **D** – Delete

In this project, you **use all four CRUD operations in actual code**.

### 1. CREATE (Insert new students)

- **Where**: `admin.php`
- **What it does**:
  - Takes the student `name` and `email` from an HTML form.
  - Uses a **prepared statement** to run:
    ```sql
    INSERT INTO students (name, email) VALUES (?, ?)
    ```
  - Adds a new row into the `students` table.

**Flow**:

1. User fills the form on `admin.php`.
2. PHP receives the `POST` data.
3. PHP executes an `INSERT` query using `mysqli`.

This is the **Create** part of CRUD.

### 2. READ (List and search students)

- **Where**: `index.php`
- **What it does**:
  - Connects to the database with `db.php`.
  - Runs a `SELECT` query to get all students.
  - Displays them in an HTML table with CSS styling.
  - Also supports searching by name using a `LIKE` query.

**When there is no search text**:

```sql
SELECT id, name, email FROM students ORDER BY id DESC;
```

**When the user types in the search bar**:

```sql
SELECT id, name, email
FROM students
WHERE name LIKE '%search_text%'
ORDER BY id DESC;
```

This is the **Read** part of CRUD.

### 3. UPDATE (Edit existing students)

Update means **editing an existing record** in the database.

In this project, Update is implemented with `index.php` and `edit_student.php`:

1. On `index.php`, each row has an **Edit** button:
   - It links to `edit_student.php?id=STUDENT_ID`.
2. `edit_student.php`:
   - Loads the current data using a `SELECT` query:

   ```sql
   SELECT id, name, email FROM students WHERE id = ?;
   ```

   - Shows a form with existing `name` and `email` already filled in.
   - When the user submits the form, it runs an `UPDATE` query:

   ```sql
   UPDATE students
   SET name = ?, email = ?
   WHERE id = ?;
   ```

This is the **Update** part of CRUD in action.

### 4. DELETE (Remove students)

Delete means **removing a record** from the database.

In this project, Delete is implemented with `index.php` and `delete_student.php`:

1. On `index.php`, each row has a **Delete** button:
   - The button calls JavaScript `confirm(...)` so the user must confirm the deletion.
   - If confirmed, it links to `delete_student.php?id=STUDENT_ID`.
2. `delete_student.php`:
   - Reads the ID from `$_GET['id']`.
   - Runs a `DELETE` query using a prepared statement:

   ```sql
   DELETE FROM students WHERE id = ?;
   ```

After deletion, the script redirects back to `index.php` to show the updated list.

---

## How the Search Feature Works

- On `index.php` there is a simple search form with method `GET`.
- When you type a name (or part of a name) and submit:
  - PHP reads `$_GET["search"]`.
  - It builds a `LIKE` pattern (for example: `%Ali%`).
  - It runs a query like:

  ```sql
  SELECT id, name, email
  FROM students
  WHERE name LIKE '%Ali%';
  ```

- Only students whose names contain the search text are shown.

---

## Summary

- You learned how to:
  - **Connect** PHP to MySQL using `mysqli` (`db.php`).
  - **Create** new students using an HTML form and `INSERT` (`admin.php`).
  - **Read** and **search** students using `SELECT` and `LIKE` (`index.php`).
  - **Update** existing students using an `UPDATE` query (`edit_student.php`).
  - **Delete** students using a `DELETE` query (`delete_student.php`).
- All four CRUD operations are now implemented in a small, realistic PHP/MySQL project.

