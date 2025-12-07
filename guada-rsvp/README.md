# Guada RSVP Project

## Overview
The Guada RSVP project is designed to manage RSVP confirmations for an event. It allows users to submit their attendance details, and administrators can view and manage confirmed attendees.

## Project Structure
```
guada-rsvp
├── public
│   ├── index.php          # Main entry point for the RSVP form
│   ├── attendees.php      # Displays confirmed attendees and management options
│   └── styles.css         # Styles for the project
├── src
│   ├── db.php             # Database connection handling
│   ├── rsvp_handler.php    # Processes RSVP form submissions
│   └── attendee_manager.php # Manages attendee data retrieval and updates
├── sql
│   └── guada_schema.sql   # SQL schema for the database
└── README.md              # Project documentation
```

## Setup Instructions
1. **Database Setup**
   - Create a MySQL database named `guada`.
   - Run the SQL commands in `sql/guada_schema.sql` to create the necessary tables.

2. **Configuration**
   - Update the database connection settings in `src/db.php` to match your local database configuration.

3. **Web Server**
   - Place the project in the root directory of your web server (e.g., XAMPP, WAMP).
   - Access the project via your web browser at `http://localhost/guada-rsvp/public/index.php`.

## Usage
- Users can fill out the RSVP form on the `index.php` page to confirm their attendance.
- Administrators can view the list of confirmed attendees on the `attendees.php` page, where they can filter by name, surname, and table number, as well as update the number of guests.

## Features
- User-friendly RSVP form
- Admin panel for managing attendees
- Filtering options for easy navigation
- Responsive design with CSS styling

## Contributing
Feel free to contribute to the project by submitting issues or pull requests. Your feedback and suggestions are welcome!