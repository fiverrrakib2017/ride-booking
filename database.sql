CREATE DATABASE IF NOT EXISTS pathao_ride_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pathao_ride_db;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    role ENUM('rider_passenger', 'driver', 'admin') NOT NULL DEFAULT 'rider_passenger',
    status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vehicle_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    name_bn VARCHAR(60) NOT NULL,
    base_fare DECIMAL(10,2) NOT NULL,
    per_km_rate DECIMAL(10,2) NOT NULL,
    per_min_rate DECIMAL(10,2) NOT NULL,
    min_fare DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    eta_min INT UNSIGNED NOT NULL DEFAULT 4,
    seats INT UNSIGNED NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS locations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label_bn VARCHAR(160) NOT NULL,
    area_name VARCHAR(100) NULL,
    lat DECIMAL(10,7) NOT NULL,
    lng DECIMAL(10,7) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rides (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ride_code VARCHAR(32) NOT NULL UNIQUE,
    client_request_key VARCHAR(64) NOT NULL UNIQUE,
    passenger_id BIGINT UNSIGNED NOT NULL,
    driver_id BIGINT UNSIGNED NULL,
    vehicle_type_id INT UNSIGNED NOT NULL,

    pickup_address VARCHAR(255) NOT NULL,
    pickup_lat DECIMAL(10,7) NOT NULL,
    pickup_lng DECIMAL(10,7) NOT NULL,

    dropoff_address VARCHAR(255) NOT NULL,
    dropoff_lat DECIMAL(10,7) NOT NULL,
    dropoff_lng DECIMAL(10,7) NOT NULL,

    distance_km DECIMAL(6,2) NOT NULL,
    duration_min INT UNSIGNED NOT NULL,

    base_fare DECIMAL(10,2) NOT NULL,
    distance_fare DECIMAL(10,2) NOT NULL,
    time_fare DECIMAL(10,2) NOT NULL,
    estimated_fare DECIMAL(10,2) NOT NULL,
    final_fare DECIMAL(10,2) NULL,

    payment_method ENUM('cash', 'bkash', 'nagad', 'piprapay') NOT NULL DEFAULT 'cash',
    payment_status ENUM('unpaid', 'paid', 'refunded') NOT NULL DEFAULT 'unpaid',
    status ENUM('quoted', 'searching', 'accepted', 'ongoing', 'completed', 'cancelled') NOT NULL DEFAULT 'quoted',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_rides_passenger FOREIGN KEY (passenger_id) REFERENCES users(id),
    CONSTRAINT fk_rides_driver FOREIGN KEY (driver_id) REFERENCES users(id),
    CONSTRAINT fk_rides_vehicle FOREIGN KEY (vehicle_type_id) REFERENCES vehicle_types(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ride_status_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ride_id BIGINT UNSIGNED NOT NULL,
    from_status VARCHAR(30) NULL,
    to_status VARCHAR(30) NOT NULL,
    changed_by BIGINT UNSIGNED NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_logs_ride FOREIGN KEY (ride_id) REFERENCES rides(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO users (id, full_name, phone, role) VALUES
(1, 'ডেমো প্যাসেঞ্জার', '01700000001', 'rider_passenger'),
(2, 'ডেমো রাইডার', '01700000002', 'driver'),
(3, 'অ্যাডমিন', '01700000003', 'admin');

INSERT IGNORE INTO vehicle_types (id, code, name_bn, base_fare, per_km_rate, per_min_rate, min_fare, eta_min, seats) VALUES
(1, 'bike',   'বাইক',       25.00, 12.00, 1.50,  50.00, 3, 1),
(2, 'car_ac', 'কার (এসি)',   80.00, 28.00, 3.00, 150.00, 5, 4),
(3, 'cng',    'সিএনজি',     45.00, 18.00, 2.00,  90.00, 4, 3);

INSERT IGNORE INTO locations (id, label_bn, area_name, lat, lng) VALUES
(1, 'বাড্ডা লিংক রোড, ঢাকা', 'Badda',    23.7764000, 90.4258000),
(2, 'গুলশান ২, ঢাকা',        'Gulshan',  23.7949000, 90.4143000),
(3, 'গুলশান ১, ঢাকা',        'Gulshan',  23.7796000, 90.4163000),
(4, 'মহাখালী, ঢাকা',         'Mohakhali',23.7806000, 90.4005000);
