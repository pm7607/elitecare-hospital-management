# EliteCare – Hospital & Clinic Management System

EliteCare is a web-based clinic management system built with **PHP** and **MySQL**. Patients can book appointments online, doctors can manage their sessions and patient records, and an admin manages the whole clinic from one dashboard.

> **Demo project.** All names, emails, phone numbers and addresses in this project and its database are made up, for demonstration only. They do not belong to real people.

---

## Features

### Public website
- Home, About Us, Our Doctors and Contact Us pages
- Contact form that sends email through SMTP (PHPMailer)
- Patient sign-up and a shared login for admin, doctor and patient

### Admin panel (`/admin`)
- Dashboard with clinic overview
- Add, edit, view and delete doctors
- Manage patients
- Create, edit and delete doctor sessions (schedule)
- View all appointments
- Update the admin profile

### Doctor panel (`/doctor`)
- Dashboard with today's work
- Manage own sessions and appointments
- View patient list and patient profiles
- Add medical records and prescriptions
- View patient history
- Chat with patients (messages)
- Update profile

### Patient panel (`/patient`)
- Browse doctors and available sessions
- Book appointments
- View upcoming and past appointments
- View past medical records
- Download a medical report as PDF (FPDF)
- Chat with doctors (messages)
- Edit profile

---

## Tech Stack

| Layer     | Technology                           |
|-----------|--------------------------------------|
| Backend   | PHP 8.x                              |
| Database  | MySQL / MariaDB                      |
| Frontend  | HTML, CSS, JavaScript                |
| Icons     | Font Awesome (CDN)                   |
| Fonts     | Google Fonts – Inter                 |
| Email     | PHPMailer (SMTP)                     |
| PDF       | FPDF                                 |
| Server    | XAMPP (Apache + MySQL)               |

---

## Project Structure

```
EliteCare/
├── admin/            # Admin panel pages
├── doctor/           # Doctor panel pages
├── patient/          # Patient panel pages (includes FPDF for reports)
├── includes/         # Shared public header & footer
├── css/              # Stylesheets
├── pimage/           # Images and logos
├── PHPMailer/        # PHPMailer library
├── database/
│   └── elite.sql     # Database schema + demo data
├── connection.php    # Database connection settings
├── mail.php          # Contact form mail handler (SMTP settings)
├── index.php         # Home page
├── login.php         # Login for all roles
├── signup.php / create-account.php
└── ...
```

---

## Installation (XAMPP)

1. **Install XAMPP** and start **Apache** and **MySQL**.
2. **Copy the project** to your `htdocs` folder:
   ```
   C:\xampp\htdocs\EliteCare
   ```
3. **Create the database**
   - Open `http://localhost/phpmyadmin`
   - Create a new database named **`elite`**
   - Select it, open **Import**, and import `database/elite.sql`
4. **Check the database connection** in `connection.php`:
   ```php
   $database = new mysqli("localhost", "root", "", "elite");
   ```
   Change the username and password if your MySQL setup is different.
5. **Open the site:**
   ```
   http://localhost/EliteCare/
   ```

---

## Email / SMTP Setup (Contact Form)

The SMTP settings in `mail.php` are **placeholders**. The contact form will not send mail until you add your own account:

```php
$mail->Host     = "smtp.gmail.com";
$mail->Username = "your-email@example.com";   // your Gmail address
$mail->Password = "your-app-password";        // Gmail App Password
...
$mail->setFrom("your-email@example.com", "Website Contact Form");
$mail->addAddress("your-email@example.com");  // where messages are delivered
```

For Gmail, turn on 2-Step Verification and create an **App Password** at https://myaccount.google.com/apppasswords. Do not use your normal Gmail password.

> Never commit real SMTP passwords to a public repository.

---

## Demo Login Accounts

These accounts come from `database/elite.sql`:

| Role    | Email                    | Password      |
|---------|--------------------------|---------------|
| Admin   | `admin@elite.com`        | `admin123456` |
| Doctor  | `amitsharma@example.com` | `amit@123`    |
| Patient | `aarav@example.com`      | `pass1234`    |

The database also has more demo doctors, patients, sessions, appointments and messages.

---

## Security Notice

This project was built for **learning and demonstration**. It is **not ready for production** or for storing real patient data. Before any real use, at least:

- Hash all passwords (`password_hash` / `password_verify`); most demo passwords are stored as plain text
- Use prepared statements everywhere (some queries, such as login, build SQL from user input)
- Move credentials (database, SMTP) into a config file or environment variables kept out of version control
- Add CSRF protection and stronger input validation
- Serve the site over HTTPS

---

## License

This project is for educational use. Third-party libraries keep their own licenses:
- [PHPMailer](https://github.com/PHPMailer/PHPMailer): LGPL 2.1
- [FPDF](http://www.fpdf.org/): permissive FPDF license
