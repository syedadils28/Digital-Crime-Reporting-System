# Digital Crime Reporting System

A web-based Crime Record Management System (CRMS) built with PHP and MySQL.
A citizen can file an FIR online and track its status. Police officers and the
administrator process the FIRs from their own panels.

This is an MCA final-year project.

## What the system does

There are three types of users, each with a separate login.

**Citizen**
- Sign up and sign in
- File an FIR by choosing a police station and a crime category
- See the FIR history with the status (Pending, Inprogress or Solved) and the officer's remark
- Read the charge sheet of their FIRs
- Search criminal records, read news, change password, forgot password

**Police officer**
- Dashboard with counts for the officer's own station
- See only the FIRs of his or her own station
- Update the status and write a remark
- Add and edit charge sheets (a Pending FIR becomes Inprogress)
- Add, edit and view criminal records with photos
- Post news, search FIRs and criminals

**Administrator**
- Dashboard with counts of criminals, police officers, crime categories, police stations and FIRs
- Add, edit and delete police stations, officers and crime categories
- Open any FIR, assign an officer, change the status or delete it
- Manage criminal records and the news board
- FIR report and criminal report with filters and a print button

The public home page (`index.php`) explains the system and has a gallery of
crime types.

## Technologies

| Part | Technology |
|---|---|
| Server side | PHP 8.0 or later (the code uses the `match` expression) |
| Database | MySQL / MariaDB (database name `crms`, 11 tables, InnoDB) |
| Web server | Apache (XAMPP) |
| Front end | HTML, CSS, JavaScript, Font Awesome |
| Home page libraries | Typed.js, Isotope, imagesLoaded, ScrollReveal |

## How to run it on your computer

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8.0 or later) and start
   **Apache** and **MySQL** from the XAMPP control panel.
2. Copy this project folder into the `htdocs` folder of XAMPP.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`), create a database named
   `crms`, then import the file `reports/crms.sql`.
4. Check the database settings in `reports/includes/config.php`. The default is:
   ```php
   $con = mysqli_connect("localhost","root","","crms");
   ```
   Change the user name or password if your MySQL setup is different.
5. Open the project in the browser:
   - Home page: `http://localhost/Digital-Crime-Reporting-System/`
   - Citizen: `reports/user/signin.php` (sign up a new account first)
   - Police: `reports/police/login.php`
   - Admin: `reports/admin/login.php` (user name `admin` / default `Test@12345`)

### Setting a password for the admin or an officer

The admin and police login pages authenticate using MD5 hashes in `tbl_admin` and `tbl_police` (`tbl_police.PasswordEnc` also stores an OpenSSL AES-256-CBC encrypted copy for admin visibility). To set a known password via phpMyAdmin (SQL tab):

```sql
UPDATE tbl_admin  SET Password = MD5('YourNewPassword') WHERE UserName = 'admin';
UPDATE tbl_police SET Password = MD5('YourNewPassword'), PasswordEnc = NULL WHERE PoliceID = 'YourPoliceID';
```

## Project structure

```
Digital-Crime-Reporting-System/
|
|-- index.php                 Public home page (the first page visitors see)
|-- contact-submit.php        Handles the contact form on the home page
|-- README.md                 Project description and how to run it
|
|-- source/                   Files used only by the home page
|   |-- CSS/style.css         Home page style
|   |-- JS/script.js          Animated heading, gallery filter, scroll effects
|   |-- img/                  Gallery and team images
|   `-- pdf/efir.pdf          E-FIR document
|
|-- project_report/           Documents for college
|   |-- synopsis/             Project synopsis (PowerPoint)
|   |-- screenshots/          Screenshots of the system
|   `-- *.docx / *.pdf        Project report files
|
`-- reports/                  THE MAIN APPLICATION
    |
    |-- crms.sql              Database (9 tables + sample data): import this first
    |-- index.php             Login chooser page (citizen / police / admin)
    |-- logout.php            Ends the session for every user
    |
    |-- includes/             Shared files used by all pages
    |   |-- config.php        Database connection + session start
    |   |-- user-header.php   Citizen menu + login check
    |   |-- police-header.php Police menu + login check
    |   |-- admin-header.php  Admin menu + login check
    |   `-- *-footer.php      Footers of the three panels
    |
    |-- user/                 CITIZEN PANEL
    |   |-- signup.php, signin.php, forgot-password.php
    |   |-- dashboard.php     Counts of total / pending / solved FIRs
    |   |-- fir-form.php      File a new FIR
    |   |-- fir-history.php   See FIRs with status and remark
    |   |-- charge-sheet.php  Read charge sheets
    |   |-- all_news.php, search.php
    |   `-- profile.php, change-password.php
    |
    |-- police/               POLICE OFFICER PANEL
    |   |-- login.php, dashboard.php
    |   |-- view-fir.php, view-fir-detail.php    Station FIRs, update status + remark
    |   |-- add-charge-sheet.php, view-charge-sheet.php, edit-charge-sheet.php, charge-sheet.php
    |   |-- add-criminal.php, view-criminals.php, edit-criminal.php
    |   |-- police-station.php, add-crime-category.php, manage-crime-categories.php
    |   |-- manage_news.php, edit_news.php
    |   |-- search-fir.php, search-criminal.php, search.php
    |   `-- my-profile.php, profile.php, change-password.php
    |
    |-- admin/                ADMINISTRATOR PANEL
    |   |-- login.php, dashboard.php
    |   |-- add-police-station.php, manage-police-stations.php
    |   |-- add-police.php, manage-police.php
    |   |-- add-crime-category.php, manage-crime-categories.php
    |   |-- view-fir.php      All FIRs: assign officer, change status, delete
    |   |-- add-criminal.php, view-criminals.php, edit-criminal.php
    |   |-- add_news.php, manage_news.php, edit_news.php
    |   |-- report-fir.php, report-criminals.php    Filtered, printable reports
    |   |-- view-users.php, search-fir.php, search-criminal.php
    |   `-- ajax-get-fir-detail.php, ajax-get-police.php    Small helper pages
    |
    |-- css/                  Styles of the panels (style.css, user-theme.css, auth-theme.css)
    |-- js/                   auth.js, districts.js
    |-- images/               Backgrounds, news images, criminals/ (criminal photos)
    `-- uploads/              news/ (news images) and chargesheets/ (uploaded PDFs)
```

### How the parts connect

1. A user opens `index.php`, then signs in on the page for his or her role.
2. Every page includes `config.php`, which connects to the database `crms` and starts the session.
3. Each panel has its own header file, which shows the menu and sends the user to login if there is no session.
4. The pages read and write the tables in `crms.sql`.
5. Uploaded photos and news images go into `images/criminals/` and `uploads/news/`.

## Database

Eleven tables in `reports/crms.sql`: `tbl_user`, `tbl_police`, `tbl_admin`, `tbl_policestation`,
`tbl_crimecategory`, `tbl_fir`, `tbl_chargesheet`, `tbl_criminal`, `news`, `tbl_contact`
(homepage contact inquiries), and `daily_news` (legacy table).
The links between tables are kept by the PHP code. The database has no foreign
key constraints.

## Testing

The system was verified across authentication, FIR filing, station isolation,
charge sheets, criminal records, and reporting. (See known issues below.)

## Known issues and limitations

- Admin and police logins use MD5 (`tbl_police.PasswordEnc` uses AES-256-CBC for admin credential display). Citizen passwords use `password_hash()`. All three logins should use `password_hash()`.
- `reports/user/forgot-password.php` hashes temporary passwords with `md5()` and shows them on screen, whereas `signin.php` checks via `password_verify()`; forgot-password should use `password_hash()` and send a one-time link or OTP.
- Most queries use `mysqli_real_escape_string()`. Prepared statements should be used everywhere.
- There are no CSRF tokens, and the project runs on plain HTTP in the local setup.
- The list pages have no pagination.
- No email or SMS notification, no citizen evidence upload on FIR filing, and no automated PDF copy of the FIR (Charge Sheet PDF upload and browser printing are supported).

## Future work

Mobile-friendly pages and a mobile app, evidence upload, a printable PDF copy
of the FIR, email or SMS alerts, crime pattern analysis with charts, and the
security fixes listed above.

## Note about the sample data

`reports/crms.sql` contains sample records. Before making the repository
public, replace any real names, email addresses and phone numbers with dummy
data.

## Author

Syed Adil, MCA
