<?php
/**
 * Database Configuration
 */

return [
    'driver' => 'sqlite',
    'database' => DB_FILE,
    'prefix' => '',
    'foreign_keys' => true,
    'journal_mode' => 'WAL', // Write-Ahead Logging for better concurrency
    'synchronous' => 'NORMAL',
    'cache_size' => -64000, // 64MB cache
    'temp_store' => 'MEMORY',
    'mmap_size' => 30000000000, // Memory-mapped I/O for better performance
];
?>
