# Mama Njeri's Kitchen

A responsive Kenyan restaurant website based on the supplied KCA University `index.html` reference. The project separates HTML, CSS, JavaScript, PHP and MySQL database files.

## Project structure

```text
Mama-Njeri-Kitchen/
├── html/index.html
├── css/style.css
├── javascript/script.js
├── php/db_connect.php
├── php/reserve.php
├── database/mama_njeri.sql
├── images/README.md
└── README.md
```

## Requirements

- XAMPP (Apache, PHP and MySQL)
- Web browser
- Visual Studio Code (recommended)

## Run with XAMPP

1. Copy the entire `Mama-Njeri-Kitchen` folder into XAMPP's `htdocs` directory.
   - Windows example: `C:\xampp\htdocs\Mama-Njeri-Kitchen`
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database/mama_njeri.sql`, then click **Import** or **Go**.
5. Open `php/db_connect.php`. The default XAMPP settings are host `localhost`, database `mama_njeri_kitchen`, username `root`, and an empty password. Change these if your MySQL configuration differs.
6. Visit `http://localhost/Mama-Njeri-Kitchen/html/` in your browser.
7. Submit a test reservation. A successful submission should show a confirmation page.
8. In phpMyAdmin, open the `mama_njeri_kitchen` database and `reservations` table to verify that the record was stored.

## Reservation workflow

- JavaScript checks the name, telephone number, date and guest count before submission.
- PHP validates the submitted values again on the server.
- PDO prepared statements insert the reservation into MySQL.
- New reservations are saved with status `Pending`.
- The form is a reservation request; staff should contact the customer to confirm it.

## Images

The reference design uses image URLs from Unsplash. The website currently loads those images online. For an offline/local deployment, download images you have permission to use into the `images/` directory, then update the corresponding `src` attributes in `html/index.html` and the hero background URL in `css/style.css` to local paths. Keep image credits/licence information where required.

## GitHub publication

1. Create a **public** GitHub repository named `Mama-Njeri-Kitchen`.
2. Open a terminal in the project folder.
3. Run:

```bash
git init
git add .
git commit -m "Create Mama Njeri's Kitchen restaurant website"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/Mama-Njeri-Kitchen.git
git push -u origin main
```

Replace `YOUR-USERNAME` with your GitHub username. Copy the repository URL and paste it into the KCA assignment submission textbox.

## Important

GitHub Pages serves static files only; it does not execute PHP or connect to MySQL. The full reservation system must be demonstrated locally using XAMPP or deployed to a PHP/MySQL hosting service. Do not upload database passwords or private credentials to a public repository.
