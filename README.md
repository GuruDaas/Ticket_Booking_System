# CineBook - Movie Ticket Booking System

A full-featured PHP/MySQL movie ticket booking web application with separate customer and admin interfaces.

## Features

### Customer Features
- Browse active movies with posters, genre, language, duration, and ratings
- Filter movies by genre (Action, Comedy, Drama, Horror, Romance, Thriller, Sci-Fi, Animation)
- View detailed movie information
- Select show dates (next 7 days) and show times (Morning, Afternoon, Evening, Night)
- Interactive seat selection with visual seat map
- Seats categorized by type (Normal, Premium, VIP) with different pricing
- Real-time seat availability checking
- Multiple payment methods (Credit Card, Debit Card, Easypaisa, JazzCash)
- Booking confirmation with printable tickets
- View personal booking history

### Admin Features
- Dashboard with statistics (total movies, bookings, revenue, customers)
- Complete movie management (add, edit, delete, toggle active/inactive)
- Show schedule management (add, edit, delete, toggle active/inactive)
- View and manage all bookings
- User management (view all customers)
- Seat management interface

## Technology Stack

- **Backend**: PHP 7+
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.3
- **Icons**: Font Awesome 6.4
- **Fonts**: Google Fonts (Poppins)
- **Server**: XAMPP (Apache + MySQL)

## Project Structure

```
movie-booking/
├── admin/                    # Admin panel pages
│   ├── index.php            # Dashboard
│   ├── movies.php           # Movie list
│   ├── movies-add.php       # Add new movie
│   ├── movies-edit.php      # Edit movie
│   ├── shows.php            # Show schedule list
│   ├── shows-add.php        # Add show
│   ├── shows-edit.php       # Edit show
│   ├── bookings.php         # All bookings
│   ├── users.php            # Customer list
│   ├── seats.php            # Seat management
│   └── profile.php          # Admin profile
│
├── customer/                 # Customer-facing pages
│   ├── index.php            # Home page with featured movies
│   ├── movies.php           # All movies with genre filter
│   ├── movie-detail.php     # Single movie details
│   ├── show-selection.php   # Select date and show time
│   ├── seat-selection.php   # Interactive seat picker
│   ├── payment.php          # Payment gateway
│   ├── booking-confirm.php  # Booking success page
│   ├── my-bookings.php      # User's booking history
│   └── profile.php          # Customer profile
│
├── auth/                     # Authentication
│   ├── login.php            # User login
│   ├── register.php         # User registration
│   └── logout.php           # Logout handler
│
├── api/                      # AJAX/API endpoints
│   ├── get-shows.php        # Fetch shows by movie & date
│   ├── get-seats.php        # Fetch seats with availability
│   ├── book-seats.php       # (reserved for future)
│   └── process-payment.php  # Handle payment & create booking
│
├── includes/                 # Shared components
│   ├── header.php           # HTML head & navigation
│   ├── footer.php           # Footer & scripts
│   └── session.php          # Session & auth helpers
│
├── config/                   # Configuration
│   └── db.php               # Database connection
│
├── assets/                   # Static assets
│   ├── css/
│   │   ├── style.css        # Global styles
│   │   ├── customer.css     # Customer pages styles
│   │   └── admin.css        # Admin panel styles
│   ├── js/
│   │   ├── main.js          # General JavaScript
│   │   ├── seat.js          # Seat selection logic
│   │   └── payment.js       # Payment processing
│   └── images/
│       └── posters/         # Movie poster uploads
│
└── index.php                 # Redirects to customer/index.php
```

## Database Schema

### Core Tables

**users**
- `id` - Primary key
- `full_name` - User's full name
- `email` - Unique email address
- `phone` - Contact number
- `password` - Hashed password
- `role` - 'admin' or 'customer'
- `status` - 'active' or 'blocked'
- `created_at` - Timestamp

**movies**
- `id` - Primary key
- `title` - Movie title
- `poster` - Poster image filename
- `description` - Movie synopsis
- `genre` - Action, Comedy, Drama, etc.
- `duration` - e.g., "2h 30min"
- `language` - Urdu, English, Hindi, Punjabi
- `rating` - PG, PG-13, 18+, G
- `release_date` - Release date
- `status` - 'active' or 'inactive'
- `created_at` - Timestamp

**shows**
- `id` - Primary key
- `movie_id` - Foreign key to movies
- `show_date` - Date of show (YYYY-MM-DD)
- `show_time` - Time slot (Morning 10:00 AM, Afternoon 1:00 PM, Evening 5:00 PM, Night 9:00 PM)
- `status` - 'active' or 'inactive'

**seats**
- `id` - Primary key
- `row_name` - Row label (A, B, C, etc.)
- `seat_number` - Seat number within row
- `category` - 'Normal', 'Premium', 'VIP'
- `price` - Seat price (Rs.)

**bookings**
- `id` - Primary key
- `user_id` - Customer who booked
- `show_id` - Show reference
- `total_amount` - Total booking amount
- `booking_status` - 'confirmed', 'cancelled'
- `booking_date` - When booking was made

**booking_details**
- `id` - Primary key
- `booking_id` - Foreign key to bookings
- `seat_id` - Seat reference
- `price` - Price at time of booking

**payments**
- `id` - Primary key
- `booking_id` - Foreign key to bookings
- `amount` - Payment amount
- `payment_method` - Credit Card, Debit Card, Easypaisa, JazzCash
- `transaction_id` - Unique transaction reference
- `payment_status` - 'success', 'failed'
- `payment_date` - Timestamp

## Installation & Setup

### Prerequisites
- XAMPP (or similar LAMP stack)
- PHP 7.0 or higher
- MySQL 5.7 or higher
- Web browser

### Steps

1. **Clone or download the project**
   ```bash
   # If using git
   git clone <repository-url>
   # Place in XAMPP htdocs folder
   # Path should be: C:\xampp\htdocs\movie-booking\
   ```

2. **Create database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `movie_booking`
   - Import the database schema (SQL file should be provided or create tables manually)

3. **Configure database connection**
   - Edit `config/db.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'movie_booking');
   ```

4. **Start servers**
   - Start Apache from XAMPP Control Panel
   - Start MySQL from XAMPP Control Panel

5. **Access the application**
   - Open browser and navigate to: `http://localhost/movie-booking/`
   - Default admin credentials (if seeded):
     - Email: admin@cinebook.com
     - Password: admin123

6. **Set up initial data**
   - Login as admin
   - Add movies via Admin → Movies → Add Movie
   - Add seat layout via Admin → Seats (if not pre-configured)
   - Create show schedules via Admin → Shows → Add Show

## Usage Guide

### For Customers

1. **Browse Movies**
   - Visit home page or Movies page
   - Filter by genre using genre buttons
   - Click "View Details" for movie info

2. **Book Tickets**
   - Click "Book Now" on movie detail page (must be logged in)
   - Select a date from the next 7 days
   - Choose an available show time
   - In seat selection, click seats to select (max 10)
   - Green = Normal, Blue = Premium, Orange = VIP, Grey = Booked, Red = Selected
   - Click "Proceed to Payment"

3. **Make Payment**
   - Choose payment method (Card or Mobile Wallet)
   - Fill in required details
   - For mobile wallets, enter any 6-digit OTP (dummy)
   - Click "Pay" and wait for confirmation

4. **View Bookings**
   - Navigate to "My Bookings" from user menu
   - View booking history with status
   - Print tickets from confirmation page

### For Administrators

1. **Dashboard**
   - View key metrics: movies, bookings, revenue, customers
   - Recent bookings table

2. **Manage Movies**
   - Add: Create new movie entries with title, poster, description, genre, duration, language, rating
   - Edit: Update movie details
   - Toggle: Activate/deactivate movies (inactive movies won't show to customers)
   - Delete: Remove movies (deletes associated shows)

3. **Manage Shows**
   - Add show: Select movie, date (today or future), time slot
   - Edit/Delete/Toggle show availability

4. **View Bookings**
   - See all customer bookings
   - View booking details: customer, movie, seats, amount, status

5. **Manage Users**
   - View list of all customers
   - Block/unblock user accounts

## Seat Categories & Pricing

Seat pricing can be configured in the `seats` table:

| Category  | Color   | Typical Price (Rs.) |
|-----------|---------|---------------------|
| Normal    | Green   | 300-500             |
| Premium   | Blue    | 500-700             |
| VIP       | Orange  | 800-1200            |

*Pricing is set per-seat in the database and can be adjusted by admin.*

## API Endpoints

### GET `/api/get-shows.php?movie_id=X&date=YYYY-MM-DD`
Returns JSON array of shows for a movie on a specific date.

### GET `/api/get-seats.php?show_id=X`
Returns JSON array of all seats with `is_booked` flag for the given show.

### POST `/api/process-payment.php`
Processes payment and creates booking record.

**Expected POST fields:**
- `show_id` - ID of the show
- `selected_seats` - Comma-separated seat IDs
- `total_amount` - Total price
- `payment_method` - Payment method selected

**Response:**
```json
{
  "success": true,
  "booking_id": 123,
  "transaction_id": "TXN..."
}
```

## Default Admin Account

After database setup, create an admin user:

```sql
INSERT INTO users (full_name, email, phone, password, role) 
VALUES ('Admin', 'admin@cinebook.com', '0300-0000000', 
        '$2y$10$YourHashedPasswordHere', 'admin');
```

Use PHP's `password_hash()` to generate the hash.

## Configuration Notes

- **Session storage**: PHP sessions (default file-based)
- **File uploads**: Movie posters stored in `assets/images/posters/`
- **Allowed poster formats**: JPG, JPEG, PNG, WEBP
- **Maximum seats per booking**: 10 (configurable in `seat-selection.php`)
- **Booking window**: Shows can be booked until show time

## Security Features

- Password hashing with `password_hash()`
- Input sanitization (basic - further hardening recommended for production)
- Role-based access control (admin/customer)
- Session-based authentication
- Seat availability validation before payment
- CSRF protection not implemented (consider adding for production)

## Future Enhancements

- Email notifications (booking confirmation, reminders)
- SMS notifications via Twilio or local gateway
- Ticket QR codes
- Movie trailer videos
- User reviews and ratings
- Cancel/refund functionality
- Admin reporting dashboard with charts
- Mobile-responsive seat map optimization
- Multiple cinema hall support

## Troubleshooting

**Database connection error**
- Verify XAMPP MySQL is running
- Check `config/db.php` credentials
- Ensure database `movie_booking` exists

**Images not loading**
- Check `assets/images/posters/` directory exists and is writable
- Verify poster filenames in database match actual files

**Seats not loading**
- Ensure `seats` table has data
- Run seat initialization script if needed

**Payment fails**
- In development, for cards avoid "0000000000000000"
- Mobile wallet accepts any 6-digit OTP

## License

This project is for educational purposes. Modify and use as needed.

## Credits

Developed with PHP, Bootstrap 5, and MySQL.
Built for movie theatre ticket management.
