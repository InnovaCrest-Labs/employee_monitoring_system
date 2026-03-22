<?php
/**
 * Database Migration System
 * Manages database versioning and schema updates
 */

class DatabaseMigration {
    private $conn;
    private $migrations_table = 'database_migrations';
    
    public function __construct($connection) {
        $this->conn = $connection;
        $this->createMigrationsTable();
    }
    
    private function createMigrationsTable() {
        $query = "CREATE TABLE IF NOT EXISTS {$this->migrations_table} (
            id INT AUTO_INCREMENT PRIMARY KEY,
            migration_name VARCHAR(255) UNIQUE NOT NULL,
            batch INT NOT NULL,
            executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        mysqli_query($this->conn, $query);
    }
    
    public function run($migrations_directory) {
        if (!is_dir($migrations_directory)) {
            echo "Migrations directory not found: $migrations_directory\n";
            return false;
        }
        
        $batch = $this->getNextBatch();
        $executed = 0;
        $skipped = 0;
        
        $files = scandir($migrations_directory);
        sort($files);
        
        foreach ($files as $file) {
            if (strpos($file, '.sql') === false) continue;
            
            // Check if already executed
            $check = "SELECT id FROM {$this->migrations_table} WHERE migration_name = '$file'";
            $result = mysqli_query($this->conn, $check);
            
            if (mysqli_num_rows($result) > 0) {
                echo "⏭️  Skipped: $file (already executed)\n";
                $skipped++;
                continue;
            }
            
            // Read and execute migration
            $filepath = $migrations_directory . '/' . $file;
            $sql = file_get_contents($filepath);
            
            if (mysqli_multi_query($this->conn, $sql)) {
                // Clear results
                while (mysqli_next_result($this->conn)) {
                    if (!mysqli_more_results($this->conn)) break;
                }
                
                // Record migration
                $insert = "INSERT INTO {$this->migrations_table} (migration_name, batch) VALUES ('$file', $batch)";
                mysqli_query($this->conn, $insert);
                
                echo "✅ Executed: $file\n";
                $executed++;
            } else {
                echo "❌ Failed: $file - " . mysqli_error($this->conn) . "\n";
            }
        }
        
        echo "\n=== Migration Summary ===\n";
        echo "Executed: $executed\n";
        echo "Skipped: $skipped\n";
        echo "Batch: $batch\n";
        
        return true;
    }
    
    public function getMigrations() {
        $query = "SELECT migration_name, executed_at FROM {$this->migrations_table} ORDER BY executed_at DESC";
        $result = mysqli_query($this->conn, $query);
        $migrations = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $migrations[] = $row;
        }
        
        return $migrations;
    }
    
    private function getNextBatch() {
        $query = "SELECT MAX(batch) as max_batch FROM {$this->migrations_table}";
        $result = mysqli_fetch_assoc(mysqli_query($this->conn, $query));
        $batch = $result['max_batch'] ?? 0;
        return $batch + 1;
    }
}
?>
