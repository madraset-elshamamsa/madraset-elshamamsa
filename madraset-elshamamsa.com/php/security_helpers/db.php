<?php
/**
 * Database Connection Helper
 * Provides secure PDO database connection with prepared statements only
 */

// Load database configuration
require_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

class Database {
    private static $instance = null;
    private $pdo;
    private $config;

    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {
        $this->config = $this->loadConfig();
        $this->connect();
    }

    /**
     * Load database configuration from existing config.php
     * @return array Database configuration
     */
    private function loadConfig() {
        // Use constants from config.php
        return [
            'host' => DB_HOST,
            'port' => DB_PORT,
            'database' => DB_NAME,
            'username' => DB_USER,
            'password' => DB_PASS,
            'charset' => 'utf8mb4',
            'options' => [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false, // Use real prepared statements
                PDO::ATTR_PERSISTENT => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ]
        ];
    }

    /**
     * Establish database connection
     */
    private function connect() {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $this->config['host'],
                $this->config['port'],
                $this->config['database'],
                $this->config['charset']
            );

            $this->pdo = new PDO(
                $dsn,
                $this->config['username'],
                $this->config['password'],
                $this->config['options']
            );
        } catch (PDOException $e) {
            // Log error securely without exposing credentials
            error_log('Database connection failed: ' . $e->getMessage());
            throw new Exception('Database connection failed. Please try again later.');
        }
    }

    /**
     * Get singleton instance
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get PDO connection
     * @return PDO
     */
    public function getConnection() {
        return $this->pdo;
    }

    /**
     * Execute a SELECT query with prepared statement
     * @param string $query SQL query with placeholders
     * @param array $params Parameters to bind
     * @return array Result set
     */
    public function select($query, $params = []) {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Query error: ' . $e->getMessage());
            throw new Exception('Database query failed.');
        }
    }

    /**
     * Execute a SELECT query and return single row
     * @param string $query SQL query with placeholders
     * @param array $params Parameters to bind
     * @return array|false Single row or false
     */
    public function selectOne($query, $params = []) {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log('Query error: ' . $e->getMessage());
            throw new Exception('Database query failed.');
        }
    }

    /**
     * Execute an INSERT query with prepared statement
     * @param string $query SQL query with placeholders
     * @param array $params Parameters to bind
     * @return string Last insert ID
     */
    public function insert($query, $params = []) {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log('Insert error: ' . $e->getMessage());
            throw new Exception('Database insert failed.');
        }
    }

    /**
     * Execute an UPDATE query with prepared statement
     * @param string $query SQL query with placeholders
     * @param array $params Parameters to bind
     * @return int Number of affected rows
     */
    public function update($query, $params = []) {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log('Update error: ' . $e->getMessage());
            throw new Exception('Database update failed.');
        }
    }

    /**
     * Execute a DELETE query with prepared statement
     * @param string $query SQL query with placeholders
     * @param array $params Parameters to bind
     * @return int Number of affected rows
     */
    public function delete($query, $params = []) {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log('Delete error: ' . $e->getMessage());
            throw new Exception('Database delete failed.');
        }
    }

    /**
     * Execute a custom query with prepared statement
     * @param string $query SQL query with placeholders
     * @param array $params Parameters to bind
     * @return PDOStatement
     */
    public function execute($query, $params = []) {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log('Execute error: ' . $e->getMessage());
            throw new Exception('Database execution failed.');
        }
    }

    /**
     * Begin transaction
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public function commit() {
        return $this->pdo->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollback() {
        return $this->pdo->rollBack();
    }

    /**
     * Prevent cloning of singleton
     */
    private function __clone() {}

    /**
     * Prevent unserialization of singleton
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

// Helper function for quick access
function db() {
    return Database::getInstance();
}
