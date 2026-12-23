<?php

/**
 * Class DatabaseFactoryMySQLi
 *
 * Same idea as DatabaseFactory, but returns a mysqli connection instead of PDO.
 *
 * Use it like this:
 * $database = DatabaseFactoryMySQLi::getFactory()->getConnection();
 *
 * Connection like in https://www.w3schools.com/php/php_mysql_connect.asp (MySQLi Object-Oriented)
 */
class DatabaseFactoryMySQLi
{
    private static $factory;
    private $database;

    public static function getFactory()
    {
        if (!self::$factory) {
            self::$factory = new DatabaseFactoryMySQLi();
        }
        return self::$factory;
    }

    public function getConnection() {
        if (!$this->database) {

            /**
             * Check DB connection in try/catch block (since PHP 8.1 mysqli throws exceptions by default).
             * Prevent exposing database host, username and password in plain text by showing a custom message.
             */
            try {
                $this->database = new mysqli(
                    Config::get('DB_HOST'),
                    Config::get('DB_USER'),
                    Config::get('DB_PASS'),
                    Config::get('DB_NAME'),
                    (int) Config::get('DB_PORT')
                );

                // older PHP versions do not throw, they set connect_error instead
                if ($this->database->connect_error) {
                    throw new mysqli_sql_exception($this->database->connect_error, $this->database->connect_errno);
                }

                $this->database->set_charset(Config::get('DB_CHARSET'));
            } catch (mysqli_sql_exception $e) {

                // Echo custom message. Echo error code gives you some info.
                echo 'Database connection can not be estabilished. Please try again later.' . '<br>';
                echo 'Error code: ' . $e->getCode();

                // Stop application :(
                exit;
            }
        }
        return $this->database;
    }
}
