# Car Showroom Management System

## Setup Instructions

### Database Setup

1. Create a MySQL database named `car_showroom`.
2. Run the migrations in order:
   - `migrations/001_create_tables.sql`
   - `migrations/002_create_reviews_and_contacts.sql`

### Email Configuration

To configure email sending for contact forms:

1. Update the `$admin_email` variable in `contact.php` with your admin email address.
2. For production, configure SMTP settings in your PHP environment or use a service like SendGrid.

### Running the Application

- Ensure your web server (e.g., Apache) is configured to serve the `car_showroom` directory.
- Access the application at `http://localhost/car_showroom/`.

## Features

- Car listings with search and filtering
- User registration and login
- Test drive booking
- Customer reviews with approval system
- Contact form with email notifications
- Admin panel for managing cars, bookings, and reviews

## Security Notes

- All forms include CSRF protection.
- Database queries use prepared statements.
- Input validation on both client and server side.
- Passwords should be hashed (implement in user registration if not already).

## Migration Details

- `002_create_reviews_and_contacts.sql`: Creates `reviews` and `contacts` tables with sample data.
- Run this migration to fix the "Table doesn't exist" errors.
