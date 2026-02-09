<?php
require 'includes/db.php';

try {
    // 1. Create states table
    $pdo->exec("CREATE TABLE IF NOT EXISTS states (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        code VARCHAR(10) NOT NULL UNIQUE
    )");
    echo "States table created or already exists.\n";

    // 2. Populate states
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM states");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $states = [
            ['Andhra Pradesh', 'AP'], ['Arunachal Pradesh', 'AR'], ['Assam', 'AS'], ['Bihar', 'BR'], 
            ['Chhattisgarh', 'CG'], ['Goa', 'GA'], ['Gujarat', 'GJ'], ['Haryana', 'HR'], 
            ['Himachal Pradesh', 'HP'], ['Jharkhand', 'JH'], ['Karnataka', 'KA'], ['Kerala', 'KL'], 
            ['Madhya Pradesh', 'MP'], ['Maharashtra', 'MH'], ['Manipur', 'MN'], ['Meghalaya', 'ML'], 
            ['Mizoram', 'MZ'], ['Nagaland', 'NL'], ['Odisha', 'OD'], ['Punjab', 'PB'], 
            ['Rajasthan', 'RJ'], ['Sikkim', 'SK'], ['Tamil Nadu', 'TN'], ['Telangana', 'TG'], 
            ['Tripura', 'TR'], ['Uttar Pradesh', 'UP'], ['Uttarakhand', 'UK'], ['West Bengal', 'WB'], 
            ['Andaman and Nicobar Islands', 'AN'], ['Chandigarh', 'CH'], 
            ['Dadra and Nagar Haveli and Daman and Diu', 'DN'], ['Delhi', 'DL'], 
            ['Jammu and Kashmir', 'JK'], ['Ladakh', 'LA'], ['Lakshadweep', 'LD'], ['Puducherry', 'PY']
        ];
    
        $stmt = $pdo->prepare("INSERT OR IGNORE INTO states (name, code) VALUES (?, ?)");
        foreach ($states as $state) {
            $stmt->execute($state);
        }
        echo "States populated.\n";
    } else {
        echo "States table already populated.\n";
    }

    // 3. Add columns to posts table
    // We check if columns exist before creating, or catch individual exceptions
    $columns = [
        "ADD COLUMN meta_title VARCHAR(255) NULL",
        "ADD COLUMN meta_description TEXT NULL",
        "ADD COLUMN tags TEXT NULL",
        "ADD COLUMN custom_faqs TEXT NULL", // JSON
        "ADD COLUMN state_ids TEXT NULL", // JSON
        "ADD COLUMN fee_gen_obc VARCHAR(255) NULL",
        "ADD COLUMN fee_sc_st VARCHAR(255) NULL"
    ];

    foreach ($columns as $sql) {
        try {
            $pdo->exec("ALTER TABLE posts " . $sql);
            echo "Executed: ALTER TABLE posts $sql\n";
        } catch (PDOException $e) {
            // Check for duplicate column error
            // MySQL error code for duplicate column is 1060, but PDO might return generic SQLSTATE 42S21
            if (strpos($e->getMessage(), 'Duplicate column name') !== false || $e->getCode() == '42S21') {
                echo "Column already exists (skipping): $sql\n";
            } else {
                echo "Error executing $sql: " . $e->getMessage() . "\n";
            }
        }
    }

    // 4. Create settings table
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(50) NOT NULL UNIQUE,
        setting_value TEXT
    )");
    echo "Settings table created.\n";

    // 5. Insert default settings
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    $stmt->execute(['whatsapp_link', 'https://whatsapp.com/channel/0029VbBcGCo9Gv7btCsBRM3E']);
    echo "Default settings populated.\n";

    echo "Schema update completed successfully.\n";

} catch (PDOException $e) {
    echo "General Error: " . $e->getMessage() . "\n";
}
?>
