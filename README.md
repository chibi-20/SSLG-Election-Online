# SSLG Election Online System (PHP Version)

A web-based election system for SSLG (Supreme Student Leadership Government) elections.

## Features

- **Admin Panel**: Create and manage partylist accounts
- **Partylist Dashboard**: Add candidates, upload photos and logos
- **Student Voting**: Secure voting system using LRN (Learner Reference Number)
- **Public Candidate View**: Display all candidates grouped by partylist
- **Real-time Results**: View election results and statistics

## Requirements

- **XAMPP** (Apache, PHP 7.4+, MySQL/SQLite)
- **Web Browser** (Chrome, Firefox, Safari, Edge)

## Installation

1. **Copy to XAMPP**:
   - Place this folder in `C:\xampp\htdocs\`

2. **Start XAMPP**:
   - Start Apache service in XAMPP Control Panel

3. **Initialize Database**:
   - Visit: `http://localhost/SSLG%20Election%20Online/setup.php`
   - This will create the database tables and sample data

4. **Access the System**:
   - Homepage: `http://localhost/SSLG%20Election%20Online/`

## Default Credentials

- **Admin Login**: 
  - Username: `admin`
  - Password: `admin123`

- **Sample Student LRNs** (for testing voting):
  - `123456789` (Juan Dela Cruz)
  - `987654321` (Maria Santos)
  - `555666777` (Carlos Mendoza)
  - `111222333` (Ana Rodriguez)
  - `444555666` (Luis Garcia)

## Usage Flow

1. **Admin** creates partylist accounts
2. **Partylists** log in and add their candidates
3. **Students** vote using their LRN
4. **Anyone** can view candidates and results

## Project Structure

```
├── index.php              # Homepage
├── setup.php              # Database initialization
├── admin-login.php         # Admin authentication
├── admin-dashboard.php     # Admin control panel
├── partylist-login.php     # Partylist authentication
├── partylist-dashboard.php # Partylist management
├── student-login.php       # Student authentication
├── student-voting.php      # Voting interface
├── candidates.php          # Public candidate display
├── logout.php              # Session cleanup
├── .htaccess              # URL rewriting rules
│
├── config/
│   ├── config.php         # Main configuration
│   └── database.php       # Database connection
│
├── api/                   # PHP API endpoints
│   ├── admin-login.php
│   ├── partylist-login.php
│   ├── student-login.php
│   ├── create-partylist.php
│   ├── add-candidate.php
│   ├── delete-candidate.php
│   ├── upload-logo.php
│   ├── submit-vote.php
│   └── results.php
│
├── database/
│   └── sslg.db           # SQLite database
│
└── public/               # Static assets
    ├── styles/
    ├── images/
    ├── candidate-photos/
    └── partylist-logos/
```

## Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- File upload validation
- Input sanitization

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: SQLite with PDO
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (XAMPP)

---

© 2025 Jacobo Z. Gonzales Memorial National High School
