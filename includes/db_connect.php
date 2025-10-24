<?php
try {
    $db = new PDO('sqlite:/var/www/db/database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    error_log("Bağlantı başarılı: " . date('Y-m-d H:i:s'));

    $db->exec("CREATE TABLE IF NOT EXISTS User (
        id UUID PRIMARY KEY,
        full_name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT NOT NULL,
        company_id UUID NULLABLE,
        balance REAL DEFAULT 800,
        created_at TIMESTAMP NOT NULL
    );");
    $db->exec("CREATE TABLE IF NOT EXISTS Bus_Company (
        id UUID PRIMARY KEY,
        name TEXT NOT NULL,
        logo_path TEXT,
        created_at TIMESTAMP
    );");
    $db->exec("CREATE TABLE IF NOT EXISTS Trips (
        id UUID PRIMARY KEY,
        company_id UUID NOT NULL,
        destination_city TEXT NOT NULL,
        arrival_time DATETIME NOT NULL,
        departure_time DATETIME NOT NULL,
        departure_city TEXT NOT NULL,
        price INTEGER NOT NULL,
        capacity INTEGER NOT NULL,
        created_date TIMESTAMP
    );");
    $db->exec("CREATE TABLE IF NOT EXISTS Tickets (
        id UUID PRIMARY KEY,
        trip_id UUID NOT NULL,
        user_id UUID NOT NULL,
        status TEXT DEFAULT 'active' NOT NULL,
        total_price INTEGER NOT NULL,
        created_at TIMESTAMP
    );");
    $db->exec("CREATE TABLE IF NOT EXISTS Coupons (
        id UUID PRIMARY KEY,
        code TEXT NOT NULL,
        discount REAL NOT NULL,
        usage_limit INTEGER NOT NULL,
        expire_date DATETIME NOT NULL,
        created_at TIMESTAMP
    );");
    $db->exec("CREATE TABLE IF NOT EXISTS User_Coupons (
        id UUID PRIMARY KEY,
        coupon_id UUID NOT NULL,
        user_id UUID NOT NULL,
        created_at TIMESTAMP
    );");
    $db->exec("CREATE TABLE IF NOT EXISTS Booked_Seats (
        id UUID PRIMARY KEY,
        ticket_id UUID NOT NULL,
        seat_number INTEGER NOT NULL,
        created_at TIMESTAMP
    );");



    $stmt = $db->prepare("SELECT COUNT(*) FROM User WHERE email = :email");
    foreach ($default_users as $user) {
        $stmt->execute([':email' => $user['email']]);
        $count = $stmt->fetchColumn();
        if ($count == 0) {
            try {
                $db->prepare("INSERT INTO User (id, full_name, email, password, role, company_id, created_at) VALUES (gen_random_uuid(), :full_name, :email, :password, :role, :company_id, CURRENT_TIMESTAMP)")
                    ->execute([
                        ':full_name' => $user['full_name'],
                        ':email' => $user['email'],
                        ':password' => $user['password'],
                        ':role' => $user['role'],
                        ':company_id' => $user['company_id']
                    ]);
                error_log("Kullanıcı eklendi: " . $user['full_name']);
            } catch (PDOException $e) {
                error_log("Kullanıcı eklenemedi (" . $user['full_name'] . "): " . $e->getMessage());
                throw $e;
            }
        } else {
            error_log("Kullanıcı zaten var: " . $user['full_name']);
        }
    }

    error_log("Tüm tablolar ve kullanıcılar oluşturuldu: " . date('Y-m-d H:i:s'));

} catch (PDOException $e) {
    error_log("Genel DB Hatası: " . $e->getMessage());
    die("Genel DB Hatası: " . $e->getMessage());
}
?>