<?php

require_once 'configuration.php';

class EventManager {
    public static function getEvents($onlyPublic = true) {
        $db = new SQLite3(Configuration::$dbpath);
        $sql = 'SELECT * FROM events';
        if ($onlyPublic) {
            $sql .= ' WHERE public=1';
        }
        $result = $db->query($sql);
        $events = [];
        if ($result->numColumns()) {
            while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                array_push($events, $row);
            }
        }
        $db->close();
        return $events;
    }

    public static function getEvent($id) {
        $db = new SQLite3(Configuration::$dbpath);
        $result = $db->query('SELECT * FROM events WHERE id=' . (int)$id);
        if ($result->numColumns()) {
            $row = $result->fetchArray(SQLITE3_ASSOC);
            if ($row !== false) {
                $db->close();
                return $row;
            }
        }
        $db->close();
        return null;
    }

    public static function setup() {
        $db = new SQLite3(Configuration::$dbpath);
        $db->exec('DROP TABLE IF EXISTS events');
        $db->exec('CREATE TABLE events (id INTEGER, title TEXT, [date] TEXT, public INTEGER)');
        $db->exec('INSERT INTO events (id, title, [date], public) VALUES (41, \'Container Enthusiasm\', \'2026-10-01\', 1)');
        $db->exec('INSERT INTO events (id, title, [date], public) VALUES (42, \'Digital Cowboys\', \'2027-11-01\', 1)');
        $db->exec('INSERT INTO events (id, title, [date], public) VALUES (43, \'Network Firewall Squad\', \'2028-12-01\', 1)');
        $db->exec('INSERT INTO events (id, title, [date], public) VALUES (44, \'Inixindo Author Party\', \'2028-12-02\', 0)');
    }
}

?>