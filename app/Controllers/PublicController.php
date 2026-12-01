<?php

class PublicController
{
    public function health(): Response
    {
        try {
            Database::koneksi()->query('SELECT 1');
        } catch (PDOException $galat) {
            error_log($galat->getMessage());
            return new Response('Database tidak terhubung', 503, 'text/plain');
        }

        return new Response('OK', 200, 'text/plain');
    }
}
