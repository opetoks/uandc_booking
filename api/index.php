<?php
require_once '../helpers/ResponseHelper.php';

ResponseHelper::success([
    'message' => 'U&C Wheels International Transport API',
    'version' => API_VERSION,
    'endpoints' => [
        'auth' => [
            'POST /api/auth/register' => 'Register new user',
            'POST /api/auth/login' => 'User login',
            'GET /api/auth/profile' => 'Get user profile',
            'PUT /api/auth/profile' => 'Update user profile'
        ],
        'locations' => [
            'GET /api/locations' => 'Get all locations',
            'GET /api/locations/{id}' => 'Get location by ID',
            'POST /api/locations' => 'Create new location',
            'PUT /api/locations/{id}' => 'Update location',
            'DELETE /api/locations/{id}' => 'Delete location'
        ],
        'trips' => [
            'GET /api/trips' => 'Get all trips',
            'GET /api/trips/search' => 'Search trips',
            'GET /api/trips/{id}' => 'Get trip by ID',
            'POST /api/trips' => 'Create new trip',
            'PUT /api/trips/{id}' => 'Update trip',
            'DELETE /api/trips/{id}' => 'Delete trip'
        ],
        'bookings' => [
            'GET /api/bookings' => 'Get user bookings',
            'GET /api/bookings/{id}' => 'Get booking by ID',
            'GET /api/bookings/reference/{ref}' => 'Get booking by reference',
            'GET /api/bookings/trip/{id}/seats' => 'Get booked seats for trip',
            'POST /api/bookings' => 'Create new booking',
            'PUT /api/bookings/{id}/payment' => 'Update payment status',
            'DELETE /api/bookings/{id}' => 'Cancel booking'
        ]
    ]
]);
?>