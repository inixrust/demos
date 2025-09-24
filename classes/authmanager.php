<?php

require_once 'configuration.php';

class AuthManager {
    public static function isAuthenticated() {
        @session_start();

        return isset($_SESSION['user']);
    }

    public static function getUserName() {
        @session_start();

        return $_SESSION['user'] ?? null;
    }

    public static function validate($username, $password) {
        $db = new SQLite3(Configuration::$dbpath);
        $result = $db->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
        if ($result->numColumns()) {
            $row = $result->fetchArray(SQLITE3_ASSOC);
            if ($row !== false) {
                $db->close();
                return true;
            }
        }
        $db->close();
        return false;
    }

    public static function authenticate($username, $password) {
        @session_start();
        if (self::validate($username, $password)) {
            $_SESSION['user'] = $username;
        }
    }

    public static function logout() {
        @session_start();
        unset($_SESSION['user']);
    }

    public static function setup() {
        $db = new SQLite3(Configuration::$dbpath);
        $db->exec('DROP TABLE IF EXISTS users');
        $db->exec('CREATE TABLE users (id INTEGER, username TEXT, password TEXT)');
        $db->exec('INSERT INTO users (id, username, password) VALUES (1, \'admin\', \'TopSecret!\')');
        $db->exec('INSERT INTO users (id, username, password) VALUES (2, \'alice\', \'alice\')');
        $db->exec('INSERT INTO users (id, username, password) VALUES (3, \'bob\', \'bob\')');
    }
}

?>