<?php
// DATABASE CONNECTION (default XAMPP settings).
// On first use it creates the database and the tables automatically.
// If your MySQL root account has a password, change $dbpass below.

class Database
{
    private static $pdo = null;

    public static function connect()
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $host   = 'localhost';
        $dbname = 'roamnrest_db';
        $dbuser = 'root';
        $dbpass = ''; // Default XAMPP MySQL password

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            // Connect without a database first, so a fresh XAMPP can be set up
            $server = new PDO("mysql:host={$host};charset=utf8mb4", $dbuser, $dbpass, $options);
            $server->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            self::$pdo = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8mb4", $dbuser, $dbpass, $options);
            self::createTables(self::$pdo);
        } catch (PDOException $e) {
            error_log('RoamNRest database connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit(
                '<h2>RoamNRest database connection failed</h2>' .
                '<p>Make sure MySQL is running in XAMPP. If you use a MySQL password, ' .
                'update <code>config/database.php</code>.</p>' .
                '<p><strong>Technical detail:</strong> ' . h($e->getMessage()) . '</p>'
            );
        }

        return self::$pdo;
    }

    private static function createTables($pdo)
    {
        // Are these tables new? (We add sample data only the first time.)
        $hotelsAreNew = $pdo->query("SHOW TABLES LIKE 'hotels'")->fetchColumn() === false;
        $tripsAreNew  = $pdo->query("SHOW TABLES LIKE 'trips'")->fetchColumn() === false;

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS providers (
                provider_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                business_name VARCHAR(150) NOT NULL,
                email VARCHAR(190) NOT NULL,
                phone VARCHAR(20) NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                service_type ENUM('Hotel', 'Transport') NOT NULL,
                status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                reviewed_at DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (provider_id),
                UNIQUE KEY uq_providers_email (email),
                KEY idx_providers_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                full_name VARCHAR(150) NOT NULL,
                email VARCHAR(190) NOT NULL,
                phone VARCHAR(20) NOT NULL,
                gender ENUM('Male', 'Female', 'Other') NOT NULL,
                dob DATE NOT NULL,
                nid VARCHAR(17) NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (user_id),
                UNIQUE KEY uq_users_email (email),
                UNIQUE KEY uq_users_phone (phone),
                UNIQUE KEY uq_users_nid (nid)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Hotels that customers can reserve (admin adds / edits / removes them)
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS hotels (
                hotel_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                name VARCHAR(150) NOT NULL,
                city VARCHAR(80) NOT NULL,
                area VARCHAR(80) NOT NULL DEFAULT '',
                amenities VARCHAR(200) NOT NULL DEFAULT '',
                price_per_night DECIMAL(10,2) NOT NULL,
                provider_id INT UNSIGNED NULL DEFAULT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (hotel_id),
                KEY idx_hotels_city (city),
                KEY idx_hotels_provider (provider_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Bus / train / air trips that customers can book
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS trips (
                trip_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                mode ENUM('bus', 'train', 'air') NOT NULL,
                name VARCHAR(150) NOT NULL,
                from_city VARCHAR(80) NOT NULL,
                to_city VARCHAR(80) NOT NULL,
                depart_time TIME NOT NULL,
                arrive_time TIME NOT NULL,
                price DECIMAL(10,2) NOT NULL,
                total_seats INT UNSIGNED NOT NULL DEFAULT 40,
                provider_id INT UNSIGNED NULL DEFAULT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (trip_id),
                KEY idx_trips_route (from_city, to_city),
                KEY idx_trips_provider (provider_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Tickets and hotel reservations made by customers.
        // "details" keeps a copy of the name, so old bookings still make sense
        // even after the admin deletes a hotel or a trip.
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS bookings (
                booking_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                user_id INT UNSIGNED NOT NULL,
                type ENUM('Bus', 'Train', 'Air', 'Hotel') NOT NULL,
                item_id INT UNSIGNED NOT NULL,
                details VARCHAR(255) NOT NULL,
                booking_date DATE NOT NULL,
                check_out DATE NULL DEFAULT NULL,
                quantity INT UNSIGNED NOT NULL DEFAULT 1,
                total DECIMAL(10,2) NOT NULL,
                status ENUM('Confirmed', 'Cancelled', 'Completed') NOT NULL DEFAULT 'Confirmed',
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (booking_id),
                KEY idx_bookings_user (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Older databases: add the seats column (bus 40, air 72, train 120 by default)
        if ($pdo->query("SHOW COLUMNS FROM trips LIKE 'total_seats'")->fetchColumn() === false) {
            $pdo->exec('ALTER TABLE trips ADD COLUMN total_seats INT UNSIGNED NOT NULL DEFAULT 40 AFTER price');
            $pdo->exec("UPDATE trips SET total_seats = CASE mode WHEN 'bus' THEN 40 WHEN 'air' THEN 72 ELSE 120 END");
        }

        // Older databases: hotels and trips can belong to a provider (NULL = added by the admin)
        foreach (['hotels', 'trips'] as $table) {
            if ($pdo->query("SHOW COLUMNS FROM $table LIKE 'provider_id'")->fetchColumn() === false) {
                $pdo->exec("ALTER TABLE $table ADD COLUMN provider_id INT UNSIGNED NULL DEFAULT NULL");
                $pdo->exec("ALTER TABLE $table ADD KEY idx_{$table}_provider (provider_id)");
            }
        }

        if ($hotelsAreNew) {
            self::seedHotels($pdo);
        }
        if ($tripsAreNew) {
            self::seedTrips($pdo);
        }
    }

    // Sample hotels (only added the first time the table is created)
    public static function seedHotels($pdo)
    {
        $stmt = $pdo->prepare('INSERT INTO hotels (name, city, area, amenities, price_per_night) VALUES (?, ?, ?, ?, ?)');
        $rows = [
            ['Lakeview Hotel',   'Dhaka',        'Gulshan',   'Free Wi-Fi · Breakfast', 5500],
            ['City Inn',         'Dhaka',        'Motijheel', 'Free Wi-Fi · AC rooms',  3200],
            ['Sea Breeze Resort', "Cox's Bazar", '',          'Beach access · Pool',    7800],
            ['Tea Garden Lodge', 'Sylhet',       '',          'Garden view · Breakfast', 4000],
            ['Port View Hotel',  'Chattogram',   'Agrabad',   'Free Wi-Fi · Parking',   4600],
        ];
        foreach ($rows as $r) {
            $stmt->execute($r);
        }
    }

    // Sample trips (only added the first time the table is created)
    public static function seedTrips($pdo)
    {
        $stmt = $pdo->prepare('INSERT INTO trips (mode, name, from_city, to_city, depart_time, arrive_time, price, total_seats) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $rows = [
            ['bus',   'Green Line AC',     'Dhaka', 'Chattogram', '07:00', '13:00', 1400, 40],
            ['bus',   'Hanif Express',     'Dhaka', 'Chattogram', '22:30', '05:00', 900, 40],
            ['train', 'Subarna Express',   'Dhaka', 'Chattogram', '06:30', '12:00', 800, 120],
            ['train', 'Mahanagar Provati', 'Dhaka', 'Chattogram', '07:30', '13:30', 650, 120],
            ['air',   'Domestic Flight',   'Dhaka', 'Chattogram', '09:00', '09:50', 4500, 72],
        ];
        foreach ($rows as $r) {
            $stmt->execute($r);
        }
    }
}
