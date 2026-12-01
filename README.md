thank you chatgpt pls read the following:

# Pokémon Inventory Management System

A simple CRUD web application built with **PHP**, **MySQL (XAMPP)**, and **HeidiSQL** for managing Pokémon inventory, categories, products, and suppliers.

---

## 📁 Project Folder Structure

Please place your files in the designated folders so we avoid merge conflicts:

```text
Pokemon-Inventory/
├── assets/          # Frontend: CSS, JS, images, and static HTML templates (subject to change)
├── config/          # Backend Lead: Database connection (database.php)
├── database/        # Database Role: Exported SQL schema & seed data (pokeinv.sql)
├── documentation/   # Documentation Lead: Project docs, ERD, diagrams
├── includes/        # Backend/Frontend: Reusable PHP parts (header, footer, navbar)
├── modules/         # Inventory / Feature Devs: Core CRUD pages
│   ├── categories/
│   ├── products/
│   └── suppliers/
├── index.php        # Main landing/dashboard page
└── README.md        # Project guide and workflow instructions
```

---

## 👥 Team Roles & Responsibilities

* **Project / Backend / Documentation Lead:** Manages the GitHub repository, reviews and merges Pull Requests, oversees `config/`, `includes/`, and `documentation/`.
* **Database:** Designs tables and relationships in HeidiSQL and keeps `database/pokeinv.sql` updated.
* **Frontend:** Handles UI/UX styling, layouts, and scripts inside `assets/` and `includes/`.
* **Inventory (Feature Devs):** Builds the Create, Read, Update, and Delete (CRUD) logic inside `modules/` (`categories`, `products`, `suppliers`).
* **QA:** Pulls feature branches locally, tests all CRUD forms and edge cases against HeidiSQL, and approves or requests changes on Pull Requests.

---

## 🛠️ Initial Setup (Do This Once)

1. **Install Required Tools:**
   * Download and install [XAMPP](https://apachefriends.org) (Apache + MySQL).
   * Download and install [HeidiSQL](https://heidisql.com) (or use the version bundled with XAMPP).
   * Download and install [Git](https://git-scm.com).

2. **Clone the Repository into XAMPP:**
   * Open Git Bash or your terminal and go to your XAMPP `htdocs` folder:
     ```bash
     cd C:/xampp/htdocs
     ```
   * Clone this repository (replace with our exact GitHub URL):
     ```bash
     git clone <PASTE-GITHUB-REPO-URL-HERE>
     cd <your-exact-repo-folder-name>
     ```

3. **Set Up the Database in HeidiSQL:**
   * Open **XAMPP Control Panel** and click **Start** on **Apache** and **MySQL**.
   * Open **HeidiSQL** and connect to `127.0.0.1` (User: `root`, Password: leave blank unless you set one).
   * Create a new database named **`pokeinv`** (verify the exact database name inside `config/database.php`).
   * Go to **File > Run SQL file...** and select **`database/pokeinv.sql`** to import the tables and initial data.

4. **Run the Application:**
   * Open your browser and visit: `http://localhost/<your-exact-repo-folder-name>`

---

## 🔄 Git & GitHub Collaboration Workflow

> **⚠️ GOLDEN RULE:** Never push or commit directly to `main`! The `main` branch is protected. All work must be done on a separate branch and merged through an approved Pull Request (PR).

### Step 1: Sync your local code before starting
Always pull the latest approved changes from `main` before starting any new task:
```bash
git checkout main
git pull origin main
```
*(Important: If `database/pokeinv.sql` was updated by the Database teammate, re-import it in HeidiSQL before coding!)*

### Step 2: Create a dedicated branch
Create a new branch named after your role and task (no spaces, use dashes):
* `db/...` for Database tasks (e.g., `db/create-products-table`)
* `fe/...` for Frontend tasks (e.g., `fe/dashboard-layout`)
* `feat/...` for Inventory/CRUD features (e.g., `feat/products-crud`)
* `fix/...` for Bug fixes (e.g., `fix/delete-button-error`)

```bash
git checkout -b feat/products-crud
```

### Step 3: Code and test locally on XAMPP
Write your code and test it thoroughly on `http://localhost/<your-exact-repo-folder-name>`.
* **For the Database Role:** Whenever you add or modify tables/columns in HeidiSQL, right-click the `pokeinv` database > **Export database as SQL**, and overwrite **`database/pokeinv.sql`** in the project folder so everyone gets your database changes.

### Step 4: Save (commit) and push your branch to GitHub
Save your progress in clear, logical commits and upload your branch:
```bash
git add .
git commit -m "Add create and read functionality for products"
git push -u origin feat/products-crud
```

### Step 5: Open a Pull Request (PR)
1. Go to our repository page on GitHub.
2. Click the green **"Compare & pull request"** button at the top.
3. Write a short summary of **what** you changed and **why**.
4. Assign **QA** and the **Project Lead** as reviewers, then click **"Create pull request"**.

---

## 🔍 QA Role & Testing Procedure

Because `main` is protected, every Pull Request requires **at least 1 approval** before merging. QA must test every PR locally on XAMPP before approving:

1. **Pull the teammate's branch locally:**
   ```bash
   git fetch origin
   git checkout <branch-name>
   ```
2. **Sync the database:** If `database/pokeinv.sql` changed in the PR, import the updated `.sql` file in HeidiSQL first.
3. **Run the CRUD & Edge-Case Checklist:**
   * [ ] **Create:** Submitting a form saves a new row in HeidiSQL with the right data types.
   * [ ] **Read:** Data displays properly on the page (including when a table is empty).
   * [ ] **Update:** Editing an item updates *only* that specific row in HeidiSQL (verify `WHERE` clauses).
   * [ ] **Delete:** Deleting an item removes/updates *only* that specific record in HeidiSQL.
   * [ ] **Input Validation:** Submitting empty fields, quotes (`'`, `"`), or wrong data types shows a clean error instead of crashing PHP/SQL.
4. **Submit Review on GitHub:**
   * **If bugs are found:** Go to the PR > **Files changed** > **Review changes** > select **Request changes** and explain what needs to be fixed.
   * **If everything passes:** Select **Approve** so the Project Lead can merge the PR into `main` and delete the old branch.

---

## 🆘 Common Troubleshooting

* **"GitHub blocked my push (`protected branch hook declined`)!"**
  * You tried to push directly to `main`. Move your work to a new branch and push that instead:
    ```bash
    git checkout -b feat/my-task
    git push -u origin feat/my-task
    ```
* **"My changes aren't showing up on localhost!"**
  * Confirm the project folder is inside `C:\xampp\htdocs\` and **Apache** is started in XAMPP.
* **"Database connection failed / Unknown column error"**
  * Check `config/database.php` to verify your local database credentials, and make sure you imported the latest `database/pokeinv.sql` in HeidiSQL.
* **"I have merge conflicts on my Pull Request!"**
  * Update your branch with the latest `main` code, resolve the conflict markers in VS Code, and push again:
    ```bash
    git pull origin main
    ```
