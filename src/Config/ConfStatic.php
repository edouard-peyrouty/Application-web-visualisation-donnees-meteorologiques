<?php
    namespace App\Config;
    
    class ConfStatic {

        static public $dureeExpiration = 3600;
        
        static private array $databases = array(
                                            'hostname' => 'localhost',
                                            'database' => 'SAE',
                                            'login' => 'sae',
                                            'password' => 'sae'
                                        );
        
        static public function getHostname() : string {
            return static::$databases["hostname"];
        }

        static public function getDatabase() : string {
            return static::$databases["database"];
        }

        static public function getLogin() : string {
        return static::$databases['login'];
        }

        static public function getPassword() : string {
            return static::$databases["password"];
        } 
    }
?>
