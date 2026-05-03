<?php

class Database
{
    private static $connection;

    public static function getConnection()
    {
        if (!self::$connection) {
            self::$connection = mysqli_connect('localhost', 'root', '', 'student_manage');

            if (mysqli_connect_error()) {
                die('Connection failed: ' . mysqli_connect_error());
            }

            mysqli_set_charset(self::$connection, 'utf8mb4');
        }

        return self::$connection;
    }
}

