<?php
/**
 * Database Class - SQLite3 Connection & Query Handler
 */

class Database {
    private static $instance = null;
    private $connection;
    private $lastError = null;

    private function __construct() {
        try {
            $dbFile = DB_FILE;
            
            // Ensure database directory exists
            $dbDir = dirname($dbFile);
            if (!is_dir($dbDir)) {
                mkdir($dbDir, 0755, true);
            }

            // Create connection
            $this->connection = new SQLite3($dbFile);
            
            // Configure connection
            $this->connection->busyTimeout(5000);
            $this->connection->exec('PRAGMA journal_mode = WAL');
            $this->connection->exec('PRAGMA synchronous = NORMAL');
            $this->connection->exec('PRAGMA cache_size = -64000');
            $this->connection->exec('PRAGMA temp_store = MEMORY');
            $this->connection->exec('PRAGMA foreign_keys = ON');
            
            // Create tables if they don't exist
            $this->createTables();
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Get database instance (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Get raw connection
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Execute query and return result
     */
    public function query($sql, $params = []) {
        try {
            if (empty($params)) {
                $result = $this->connection->query($sql);
            } else {
                $stmt = $this->connection->prepare($sql);
                if (!$stmt) {
                    throw new Exception($this->connection->lastErrorMsg());
                }
                
                $this->bindParams($stmt, $params);
                $result = $stmt->execute();
            }
            
            return $result;
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            error_log("Database Query Error: " . $e->getMessage() . " SQL: " . $sql);
            return false;
        }
    }

    /**
     * Fetch single row
     */
    public function fetchOne($sql, $params = []) {
        $result = $this->query($sql, $params);
        if (!$result) return null;
        
        if ($result instanceof SQLite3Result) {
            return $result->fetchArray(SQLITE3_ASSOC);
        }
        return null;
    }

    /**
     * Fetch all rows
     */
    public function fetchAll($sql, $params = []) {
        $result = $this->query($sql, $params);
        if (!$result) return [];
        
        $rows = [];
        if ($result instanceof SQLite3Result) {
            while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    /**
     * Insert record
     */
    public function insert($table, $data) {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');
        
        $sql = "INSERT INTO {$table} (" . implode(', ', $columns) . ") 
                VALUES (" . implode(', ', $placeholders) . ")";
        
        $result = $this->query($sql, array_values($data));
        
        if ($result) {
            return $this->connection->lastInsertRowID();
        }
        return false;
    }

    /**
     * Update record
     */
    public function update($table, $data, $where = [], $whereParams = []) {
        $sets = [];
        foreach (array_keys($data) as $column) {
            $sets[] = "{$column} = ?";
        }
        
        $sql = "UPDATE {$table} SET " . implode(', ', $sets);
        
        if (!empty($where)) {
            $sql .= " WHERE " . $where;
        }
        
        $params = array_merge(array_values($data), $whereParams);
        return $this->query($sql, $params);
    }

    /**
     * Delete record
     */
    public function delete($table, $where = '', $params = []) {
        $sql = "DELETE FROM {$table}";
        
        if (!empty($where)) {
            $sql .= " WHERE {$where}";
        }
        
        return $this->query($sql, $params);
    }

    /**
     * Count records
     */
    public function count($table, $where = '', $params = []) {
        $sql = "SELECT COUNT(*) as count FROM {$table}";
        
        if (!empty($where)) {
            $sql .= " WHERE {$where}";
        }
        
        $result = $this->fetchOne($sql, $params);
        return $result ? (int)$result['count'] : 0;
    }

    /**
     * Bind parameters to statement
     */
    private function bindParams($stmt, $params) {
        foreach ($params as $index => $param) {
            $key = is_string($index) ? ':' . $index : $index + 1;
            
            if (is_null($param)) {
                $stmt->bindValue($key, null, SQLITE3_NULL);
            } elseif (is_bool($param)) {
                $stmt->bindValue($key, $param ? 1 : 0, SQLITE3_INTEGER);
            } elseif (is_int($param)) {
                $stmt->bindValue($key, $param, SQLITE3_INTEGER);
            } elseif (is_float($param)) {
                $stmt->bindValue($key, $param, SQLITE3_FLOAT);
            } else {
                $stmt->bindValue($key, $param, SQLITE3_TEXT);
            }
        }
    }

    /**
     * Create all tables
     */
    private function createTables() {
        $tables = [
            'template_categories' => "
                CREATE TABLE IF NOT EXISTS template_categories (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL UNIQUE,
                    description TEXT,
                    position INTEGER DEFAULT 0,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ",
            'templates' => "
                CREATE TABLE IF NOT EXISTS templates (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    category_id INTEGER,
                    name TEXT NOT NULL UNIQUE,
                    description TEXT,
                    image_path TEXT NOT NULL,
                    image_width INTEGER DEFAULT 1200,
                    image_height INTEGER DEFAULT 800,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    version INTEGER DEFAULT 1,
                    is_active BOOLEAN DEFAULT 1,
                    FOREIGN KEY (category_id) REFERENCES template_categories(id)
                )
            ",
            'template_fields' => "
                CREATE TABLE IF NOT EXISTS template_fields (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    template_id INTEGER NOT NULL,
                    field_name TEXT NOT NULL,
                    field_type TEXT NOT NULL,
                    field_key TEXT NOT NULL,
                    placeholder TEXT,
                    is_required BOOLEAN DEFAULT 1,
                    position_x REAL NOT NULL DEFAULT 0,
                    position_y REAL NOT NULL DEFAULT 0,
                    width REAL NOT NULL DEFAULT 300,
                    height REAL NOT NULL DEFAULT 50,
                    font_family TEXT DEFAULT 'Arial',
                    font_size INTEGER DEFAULT 24,
                    font_weight TEXT DEFAULT 'normal',
                    font_style TEXT DEFAULT 'normal',
                    text_align TEXT DEFAULT 'left',
                    color TEXT DEFAULT '#000000',
                    background_color TEXT DEFAULT 'transparent',
                    border_width INTEGER DEFAULT 0,
                    border_color TEXT DEFAULT '#000000',
                    border_style TEXT DEFAULT 'solid',
                    opacity REAL DEFAULT 1.0,
                    rotation REAL DEFAULT 0,
                    text_shadow TEXT DEFAULT 'none',
                    text_shadow_blur INTEGER DEFAULT 0,
                    text_shadow_offset_x INTEGER DEFAULT 0,
                    text_shadow_offset_y INTEGER DEFAULT 0,
                    text_shadow_color TEXT DEFAULT '#000000',
                    padding_top INTEGER DEFAULT 5,
                    padding_right INTEGER DEFAULT 5,
                    padding_bottom INTEGER DEFAULT 5,
                    padding_left INTEGER DEFAULT 5,
                    letter_spacing INTEGER DEFAULT 0,
                    line_height REAL DEFAULT 1.2,
                    text_transform TEXT DEFAULT 'none',
                    validation_pattern TEXT,
                    validation_message TEXT,
                    max_length INTEGER,
                    min_length INTEGER,
                    max_value REAL,
                    min_value REAL,
                    is_active BOOLEAN DEFAULT 1,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE CASCADE
                )
            ",
            'generated_content' => "
                CREATE TABLE IF NOT EXISTS generated_content (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    template_id INTEGER NOT NULL,
                    guest_name TEXT,
                    guest_email TEXT,
                    guest_designation TEXT,
                    guest_company TEXT,
                    additional_fields TEXT,
                    image_path TEXT NOT NULL,
                    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    ip_address TEXT,
                    FOREIGN KEY (template_id) REFERENCES templates(id)
                )
            ",
            'field_validation_rules' => "
                CREATE TABLE IF NOT EXISTS field_validation_rules (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    field_id INTEGER NOT NULL,
                    rule_type TEXT NOT NULL,
                    rule_value TEXT,
                    error_message TEXT,
                    FOREIGN KEY (field_id) REFERENCES template_fields(id) ON DELETE CASCADE
                )
            ",
            'batch_generation_logs' => "
                CREATE TABLE IF NOT EXISTS batch_generation_logs (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    template_id INTEGER NOT NULL,
                    guest_session_id TEXT,
                    total_count INTEGER,
                    successful_count INTEGER,
                    failed_count INTEGER,
                    status TEXT DEFAULT 'pending',
                    error_message TEXT,
                    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    completed_at DATETIME,
                    FOREIGN KEY (template_id) REFERENCES templates(id)
                )
            "
        ];

        foreach ($tables as $table => $sql) {
            if (!$this->connection->exec($sql)) {
                error_log("Failed to create table: {$table}");
            }
        }
    }

    /**
     * Get last error
     */
    public function lastError() {
        return $this->lastError ?: $this->connection->lastErrorMsg();
    }

    /**
     * Close connection
     */
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}
?>
