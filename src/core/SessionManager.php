<?php
namespace Core;

/**
 * Gestion simplifiée de la session.
 */
class SessionManager
{
    /**
     * Démarre la session si elle n'est pas déjà démarrée.
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Récupère une valeur en session.
     *
     * @param string $key
     * @param mixed|null $default
     * @return mixed|null
     */
    public static function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Définit une valeur en session.
     *
     * @param string $key
     * @param mixed  $value
     */
    public static function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Supprime une clé en session.
     *
     * @param string $key
     */
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Détruit complètement la session.
     */
    public static function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }
    }
}