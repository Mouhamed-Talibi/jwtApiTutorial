<?php
    namespace config;

    class JwtConfig {
        public static $secret_key = "5909e5f980acf0c2dfbcc336220fac48f052ff5854f5e6c676584ee8af628a63";
        public static $issuer = "http://localhost";
        public static $expire_time = 3600;
    }
