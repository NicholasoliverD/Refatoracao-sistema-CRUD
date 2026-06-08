<?php

class Conexao {

    private static $conn = null;

    public static function getConexao() {

        if(self::$conn === null){

            self::$conn = new PDO(

                "mysql:host=localhost;dbname=agenda;charset=utf8",

                "root",

                ""

            );

            self::$conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            self::$conn->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );
        }

        return self::$conn;
    }
}