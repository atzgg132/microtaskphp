# Micro-Task Delegation System

A lightweight, no-nonsense tool for small teams to manage rapid-fire tasks without the bloat of enterprise project management software. Designed to replace chaotic WhatsApp threads with a clean, accountable workflow.

## 🚀 Features

*   **1-Minute Task Creation:** Managers set an objective, time limit, and priority.
*   **Live Countdown:** Tasks have a strict timer to encourage momentum.
*   **Auto-Expiry:** If a task isn't done on time, it expires and penalizes the user's score.
*   **Reliability Scoring:** Tracks how dependable team members are based on completion history.
*   **Approval Loop:** Managers accept or reject work with one click.

---

## 🛠️ Setup Guide for Beginners

Follow these steps to get the project running on your local computer.

### Step 1: Install a Local Server
You need a tool that provides **PHP** and **MySQL**.
*   **Windows:** Download and install [XAMPP](https://www.apachefriends.org/index.html).
*   **Mac:** Download and install [MAMP](https://www.mamp.info/) or XAMPP.
*   **Linux:** Install `apache2`, `php`, `mysql-server` via your package manager.

### Step 2: Put the Code in the Right Place
1.  Navigate to your server's "root" folder:
    *   **XAMPP:** `C:\xampp\htdocs\`
    *   **MAMP:** `/Applications/MAMP/htdocs/`
2.  Create a new folder named `microtask`.
3.  Copy all the files from this project into that `microtask` folder.

### Step 3: Setup the Database
1.  Start your server (Apache and MySQL).
2.  Open your browser and go to `http://localhost/phpmyadmin`.
3.  Click **New** (sidebar) and create a database named `microtask_db`.
4.  Click on the new database to select it.
5.  Click the **Import** tab.
6.  Choose the `schema.sql` file from the project folder and click **Go**.
    *   *Success! This creates the tables and adds 4 dummy users (Alice, Bob, Charlie, Dave).*

### Step 4: Check Configuration
Open `config.php` in a text editor (like Notepad or VS Code) and make sure the settings match your server.
*   Default XAMPP/MAMP settings usually work fine:
    ```php
    $host = '127.0.0.1';
    $db = 'microtask_db';
    $user = 'root';
    $pass = ''; // Leave empty for XAMPP. For MAMP, this might be 'root'
    ```

### Step 5: Run the Project
Open your web browser and go to:
👉 **http://localhost/microtask**

---

## 🧪 How to Test the System

### 1. Login as Manager
*   On the login page, click **Alice Manager**.
*   You will be redirected to the **Task Creation Page**.
*   **Create a Task:** Enter "Fix Homepage Typo", select "10 Minutes", and click **Create**.

### 2. Login as Member
*   Open a new incognito window (or logout).
*   Login as **Bob Member**.
*   You will see the **Team Dashboard**.
*   Find the task under "Available Tasks" and click **Pick Task**.
*   The task moves to "My In Progress".
*   Click **Start Task** to begin the timer.
*   Wait a few seconds, then click **Mark Complete**. Add a comment like "Done, see link".

### 3. Review Implementation
*   Switch back to the **Alice Manager** window.
*   Click **Reviews** in the top navigation.
*   You will see Bob's completed task.
*   Click **Accept** to approve it. Bob gets +10 points!

### 4. Check Scores
*   Click **Performance** in the menu.
*   You will see Bob at the top of the leaderboard.

---

## 📂 Project Structure
*   `api/` - Backend logic (saving tasks, logging in, etc.)
*   `assets/` - CSS styles and JavaScript.
*   `schema.sql` - Database structure.
*   `config.php` - Database connection settings.
*   `index.php` - The starting page (Login).
