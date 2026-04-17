<?php
require_once '../config/database.php';

class DatabaseSeeder {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function seedLocations() {
        $locations = [
            ['name' => 'Lagos', 'code' => 'LOS', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Abuja', 'code' => 'ABV', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Port Harcourt', 'code' => 'PHC', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Kano', 'code' => 'KAN', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Ibadan', 'code' => 'IBA', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Benin City', 'code' => 'BEN', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Enugu', 'code' => 'ENU', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Kaduna', 'code' => 'KAD', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Jos', 'code' => 'JOS', 'timezone' => 'Africa/Lagos'],
            ['name' => 'Warri', 'code' => 'WRI', 'timezone' => 'Africa/Lagos']
        ];
        
        foreach ($locations as $location) {
            $this->db->query('INSERT INTO locations (name, code, timezone, createdAt, updatedAt) 
                             VALUES (:name, :code, :timezone, :createdAt, :updatedAt)');
            $this->db->bind(':name', $location['name']);
            $this->db->bind(':code', $location['code']);
            $this->db->bind(':timezone', $location['timezone']);
            $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
            $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
            $this->db->execute();
        }
        
        echo "Locations seeded successfully!\n";
    }
    
    public function seedBuses() {
        $buses = [
            ['plate_number' => 'UCW-001-AA', 'brand' => 'Mercedes-Benz', 'model' => 'Sprinter', 'capacity' => 18],
            ['plate_number' => 'UCW-002-AB', 'brand' => 'Toyota', 'model' => 'Hiace', 'capacity' => 14],
            ['plate_number' => 'UCW-003-AC', 'brand' => 'Iveco', 'model' => 'Daily', 'capacity' => 20],
            ['plate_number' => 'UCW-004-AD', 'brand' => 'Ford', 'model' => 'Transit', 'capacity' => 16],
            ['plate_number' => 'UCW-005-AE', 'brand' => 'Mercedes-Benz', 'model' => 'Sprinter', 'capacity' => 18],
            ['plate_number' => 'UCW-006-AF', 'brand' => 'Volkswagen', 'model' => 'Crafter', 'capacity' => 17],
            ['plate_number' => 'UCW-007-AG', 'brand' => 'Toyota', 'model' => 'Coaster', 'capacity' => 25],
            ['plate_number' => 'UCW-008-AH', 'brand' => 'Nissan', 'model' => 'Civilian', 'capacity' => 22]
        ];
        
        foreach ($buses as $bus) {
            $this->db->query('INSERT INTO buses (plate_number, brand, model, capacity, status, createdAt, updatedAt) 
                             VALUES (:plate_number, :brand, :model, :capacity, :status, :createdAt, :updatedAt)');
            $this->db->bind(':plate_number', $bus['plate_number']);
            $this->db->bind(':brand', $bus['brand']);
            $this->db->bind(':model', $bus['model']);
            $this->db->bind(':capacity', $bus['capacity']);
            $this->db->bind(':status', 'active');
            $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
            $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
            $this->db->execute();
        }
        
        echo "Buses seeded successfully!\n";
    }
    
    public function seedDrivers() {
        $drivers = [
            ['name' => 'Adebayo Johnson', 'license_number' => 'DL001234567', 'phone' => '+2348012345678'],
            ['name' => 'Chukwuma Okafor', 'license_number' => 'DL001234568', 'phone' => '+2348012345679'],
            ['name' => 'Fatima Abdullahi', 'license_number' => 'DL001234569', 'phone' => '+2348012345680'],
            ['name' => 'Emmanuel Bassey', 'license_number' => 'DL001234570', 'phone' => '+2348012345681'],
            ['name' => 'Kemi Adeyemi', 'license_number' => 'DL001234571', 'phone' => '+2348012345682'],
            ['name' => 'Ibrahim Musa', 'license_number' => 'DL001234572', 'phone' => '+2348012345683'],
            ['name' => 'Grace Okoro', 'license_number' => 'DL001234573', 'phone' => '+2348012345684'],
            ['name' => 'Tunde Afolabi', 'license_number' => 'DL001234574', 'phone' => '+2348012345685']
        ];
        
        foreach ($drivers as $driver) {
            $this->db->query('INSERT INTO drivers (name, license_number, phone, is_active, createdAt, updatedAt) 
                             VALUES (:name, :license_number, :phone, :is_active, :createdAt, :updatedAt)');
            $this->db->bind(':name', $driver['name']);
            $this->db->bind(':license_number', $driver['license_number']);
            $this->db->bind(':phone', $driver['phone']);
            $this->db->bind(':is_active', 1);
            $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
            $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
            $this->db->execute();
        }
        
        echo "Drivers seeded successfully!\n";
    }
    
    public function seedTrips() {
        // Get location IDs
        $this->db->query('SELECT id, name FROM locations');
        $locations = $this->db->resultSet();
        $locationMap = [];
        foreach ($locations as $location) {
            $locationMap[$location['name']] = $location['id'];
        }
        
        $trips = [
            [
                'departure' => 'Lagos',
                'arrival' => 'Abuja',
                'departure_time' => date('Y-m-d H:i:s', strtotime('+1 day 08:00')),
                'estimated_arrival' => date('Y-m-d H:i:s', strtotime('+1 day 16:00')),
                'fare' => 15000.00,
                'bus_id' => 1,
                'driver_id' => 1
            ],
            [
                'departure' => 'Abuja',
                'arrival' => 'Lagos',
                'departure_time' => date('Y-m-d H:i:s', strtotime('+1 day 09:00')),
                'estimated_arrival' => date('Y-m-d H:i:s', strtotime('+1 day 17:00')),
                'fare' => 15000.00,
                'bus_id' => 2,
                'driver_id' => 2
            ],
            [
                'departure' => 'Lagos',
                'arrival' => 'Port Harcourt',
                'departure_time' => date('Y-m-d H:i:s', strtotime('+2 days 07:00')),
                'estimated_arrival' => date('Y-m-d H:i:s', strtotime('+2 days 14:00')),
                'fare' => 12000.00,
                'bus_id' => 3,
                'driver_id' => 3
            ],
            [
                'departure' => 'Kano',
                'arrival' => 'Lagos',
                'departure_time' => date('Y-m-d H:i:s', strtotime('+2 days 06:00')),
                'estimated_arrival' => date('Y-m-d H:i:s', strtotime('+2 days 18:00')),
                'fare' => 18000.00,
                'bus_id' => 4,
                'driver_id' => 4
            ],
            [
                'departure' => 'Ibadan',
                'arrival' => 'Abuja',
                'departure_time' => date('Y-m-d H:i:s', strtotime('+3 days 08:30')),
                'estimated_arrival' => date('Y-m-d H:i:s', strtotime('+3 days 15:30')),
                'fare' => 13000.00,
                'bus_id' => 5,
                'driver_id' => 5
            ]
        ];
        
        foreach ($trips as $trip) {
            $this->db->query('INSERT INTO trips (bus_id, driver_id, departure_location_id, arrival_location_id, 
                             departure_time, estimated_arrival, fare, status, createdAt, updatedAt) 
                             VALUES (:bus_id, :driver_id, :departure_location_id, :arrival_location_id, 
                             :departure_time, :estimated_arrival, :fare, :status, :createdAt, :updatedAt)');
            
            $this->db->bind(':bus_id', $trip['bus_id']);
            $this->db->bind(':driver_id', $trip['driver_id']);
            $this->db->bind(':departure_location_id', $locationMap[$trip['departure']]);
            $this->db->bind(':arrival_location_id', $locationMap[$trip['arrival']]);
            $this->db->bind(':departure_time', $trip['departure_time']);
            $this->db->bind(':estimated_arrival', $trip['estimated_arrival']);
            $this->db->bind(':fare', $trip['fare']);
            $this->db->bind(':status', 'scheduled');
            $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
            $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
            $this->db->execute();
        }
        
        echo "Trips seeded successfully!\n";
    }
    
    public function seedAll() {
        echo "Starting database seeding...\n";
        $this->seedLocations();
        $this->seedBuses();
        $this->seedDrivers();
        $this->seedTrips();
        echo "Database seeding completed!\n";
    }
}

// Run seeder
$seeder = new DatabaseSeeder();
$seeder->seedAll();
?>