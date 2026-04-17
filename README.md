# U&C Wheels International Transport API

A comprehensive PHP REST API for international transportation booking system with interstate travel capabilities.

## Features

- **User Authentication**: JWT-based authentication system
- **Location Management**: Manage transportation hubs and destinations
- **Trip Management**: Create and manage interstate trips
- **Booking System**: Complete booking workflow with seat management
- **Payment Integration**: Payment status tracking
- **Real-time Seat Availability**: Dynamic seat availability checking

## API Endpoints

### Authentication
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - User login
- `GET /api/auth/profile` - Get user profile (requires auth)
- `PUT /api/auth/profile` - Update user profile (requires auth)

### Locations
- `GET /api/locations` - Get all locations
- `GET /api/locations/{id}` - Get location by ID
- `POST /api/locations` - Create new location
- `PUT /api/locations/{id}` - Update location
- `DELETE /api/locations/{id}` - Delete location

### Trips
- `GET /api/trips` - Get all trips
- `GET /api/trips/search?departure_location_id={id}&arrival_location_id={id}&departure_date={date}` - Search trips
- `GET /api/trips/{id}` - Get trip by ID
- `POST /api/trips` - Create new trip
- `PUT /api/trips/{id}` - Update trip
- `DELETE /api/trips/{id}` - Delete trip

### Bookings
- `GET /api/bookings` - Get user bookings (requires auth)
- `GET /api/bookings/{id}` - Get booking by ID
- `GET /api/bookings/reference/{ref}` - Get booking by reference
- `GET /api/bookings/trip/{id}/seats` - Get booked seats for trip
- `POST /api/bookings` - Create new booking (requires auth)
- `PUT /api/bookings/{id}/payment` - Update payment status
- `DELETE /api/bookings/{id}` - Cancel booking (requires auth)

## Setup Instructions

1. **Database Setup**
   - Import the provided SQL schema into your MySQL database
   - Update database credentials in `config/config.php`

2. **Seed Database**
   ```bash
   php seed/seed_data.php
   ```

3. **Web Server Setup**
   - Ensure `.htaccess` is properly configured for URL rewriting
   - Set document root to the project directory
   - Make sure your XAMPP/WAMP server is running
   - Access the application at `http://localhost/your-project-folder`

4. **Test Application**
   - Access `http://yourdomain.com/api/` to see available endpoints
   - Visit `http://yourdomain.com/` for the main application

## Usage Examples

### Register User
```bash
curl -X POST http://yourdomain.com/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "phone": "+2348012345678"
  }'
```

### Login
```bash
curl -X POST http://yourdomain.com/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Search Trips
```bash
curl "http://yourdomain.com/api/trips/search?departure_location_id=1&arrival_location_id=2&departure_date=2025-01-20"
```

### Create Booking
```bash
curl -X POST http://yourdomain.com/api/bookings \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "trip_id": 1,
    "seat_number": "A1",
    "payment_method": "card"
  }'
```

## Security Features

- JWT token authentication
- Input validation and sanitization
- SQL injection prevention using PDO
- CORS headers configuration
- Password hashing with bcrypt

## Database Schema

The system uses the following main tables:
- `users` - User accounts and profiles
- `locations` - Transportation hubs and destinations
- `buses` - Fleet management
- `drivers` - Driver information
- `trips` - Trip schedules and details
- `bookings` - Booking records and status

## Error Handling

All API responses follow a consistent format:
```json
{
  "success": true/false,
  "message": "Response message",
  "data": {...},
  "errors": {...},
  "timestamp": "2025-01-16 12:00:00"
}
```

## Contributing

1. Follow PSR-4 autoloading standards
2. Maintain consistent error handling
3. Add proper validation for all inputs
4. Update documentation for new endpoints