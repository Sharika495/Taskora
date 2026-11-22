# Taskora – Task Management Web Application

## 1. Project Overview

Taskora is a web-based task management application developed to help users organize, manage, and track their daily tasks efficiently.

The application allows users to create personal accounts, manage their tasks, set priorities and deadlines, and monitor their productivity through a dashboard.

The main goal of this project is to provide a simple and user-friendly platform for managing everyday activities in one place.

## 2. Project Objectives

- Make daily task management easier.
- Help users organize tasks by category and priority.
- Allow users to set and track deadlines.
- Monitor completed, pending, and overdue tasks.
- Provide a simple and user-friendly interface.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Structure of the website |
| CSS | Styling and visual design |
| PHP | Backend functionality and server-side processing |
| MySQL | Storing and managing application data |
| XAMPP | Local development environment |
| phpMyAdmin | Managing the MySQL database |
| Git and GitHub | Version control and project hosting |

## 4. Main Features

### User Authentication
- User registration.
- User login and logout.
- Protected pages for authenticated users.

### Task Management
- Add new tasks.
- Edit existing tasks.
- Delete tasks.
- Mark tasks as completed or pending.
- Assign categories: Academic, Personal, Work, and Other.
- Set task priorities: High, Medium, and Low.
- Set deadlines for tasks.

### Dashboard
- View total tasks.
- Track completed and pending tasks.
- View overdue tasks.
- See task completion progress.
- View tasks due today.

### Search, Filtering, and Sorting
- Search tasks by title or description.
- Filter tasks by category and priority.
- Sort tasks by deadline, priority, and creation date.
- View today's, upcoming, overdue, and completed tasks separately.

## 5. How the Application Works

Taskora follows a client-server architecture.

1. The user interacts with the website through the HTML and CSS interface.
2. PHP processes user requests and handles the application's backend logic.
3. PHP communicates with the MySQL database to store, retrieve, update, and delete information.
4. The application displays the requested information to the user.

### Authentication Process

Users first create an account through the registration page. Their account information is stored in the database. When they log in, the application verifies their credentials and allows access to protected pages.

### Task Management Process

Each task is associated with a user account. When a user creates, edits, completes, or deletes a task, PHP processes the request and updates the corresponding database records.

## 6. Database Structure

The application uses a MySQL database named `taskora_db`.

It contains two main tables:

### Users Table

Stores user account information.

- `user_id` – Unique user ID.
- `name` – User's name.
- `email` – User's email address.
- `password` – Stored password information.

### Tasks Table

Stores the tasks created by users.

- `task_id` – Unique task ID.
- `user_id` – Identifies the owner of the task.
- `title` – Task title.
- `description` – Task description.
- `category` – Task category.
- `priority` – Task priority.
- `deadline` – Task deadline.
- `status` – Pending or Completed.
- `created_at` – Task creation timestamp.

The `user_id` field connects the tasks table with the users table through a foreign key relationship.

## 7. Project Structure

```text
taskora/
│
├── assets/
│   └── css/
│       └── style.css
│
├── config/
│   └── db.php
│
├── includes/
│   ├── auth.php
│   ├── header.php
│   └── footer.php
│
├── dashboard.php
├── edit_task.php
├── index.php
├── login.php
├── logout.php
├── register.php
├── tasks.php
│
├── .gitignore
└── README.md
```

### Important Files

- `index.php` – Main entry page.
- `register.php` – Handles user registration.
- `login.php` – Handles user login.
- `logout.php` – Handles logout.
- `dashboard.php` – Displays task statistics and productivity information.
- `tasks.php` – Handles task listing, creation, deletion, completion, searching, filtering, and sorting.
- `edit_task.php` – Handles task editing.
- `config/db.php` – Contains the database connection configuration.
- `includes/auth.php` – Handles authentication-related checks.
- `includes/header.php` and `includes/footer.php` – Provide shared page layout components.
- `assets/css/style.css` – Contains the website's styling.

## 8. Installation and Setup

To run Taskora locally:

1. Install XAMPP.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Place the project folder inside the `htdocs` directory.
4. Create a MySQL database named `taskora_db`.
5. Create the required `users` and `tasks` tables with their respective columns and foreign key relationship.
6. Configure your database connection in `config/db.php` using your own local database credentials.
7. Open the following address in your browser:

`http://localhost/taskora`

## 9. Future Improvements

Some possible future improvements include:

- Password reset functionality.
- Email notifications for upcoming deadlines.
- More advanced productivity statistics.
- Improved mobile responsiveness.
- Online deployment.

## 10. Developer

**Project Name:** Taskora  
**Project Type:** Web-Based Task Management Application  
**Technologies:** HTML, CSS, PHP, MySQL

This project was developed as a practical application of web development and database management concepts.