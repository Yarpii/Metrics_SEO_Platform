<?php
namespace App\Helpers;

use Illuminate\Database\Capsule\Manager as DB;
use App\Models\User;

class AuthHelper
{
    /**
     * Controleer of een gebruiker een specifieke permissie heeft.
     */
    public static function userHasPermission(int $userId, string $permissionSlug): bool
    {
        // Haal eerst de rol op
        $role = DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->where('users.id', $userId)
            ->select('roles.slug')
            ->value('slug');

        // Admin en dev mogen alles
        if (in_array($role, ['admin', 'dev'], true)) {
            return true;
        }

        // Check expliciete permissies via role of user
        $sql = "
            SELECT 1
            FROM users u
            LEFT JOIN role_permissions rp ON rp.role_id = u.role_id
            LEFT JOIN permissions p ON p.id = rp.permission_id
            LEFT JOIN user_permissions up ON up.permission_id = p.id AND up.user_id = u.id
            WHERE u.id = ? AND p.slug = ? AND (up.granted = 1 OR up.granted IS NULL)
            LIMIT 1
        ";

        $stmt = DB::select($sql, [$userId, $permissionSlug]);
        return !empty($stmt);
    }

    /**
     * Universele permissie-check gebaseerd op sessie.
     */
    public static function can(string $permissionSlug): bool
    {
        return !empty($_SESSION['user']['id'])
            && self::userHasPermission($_SESSION['user']['id'], $permissionSlug);
    }

    /**
     * Verplicht bepaalde permissie (anders 403).
     */
    public static function requirePermission(string $slug): void
    {
        if (empty($_SESSION['user']['id']) || !self::userHasPermission($_SESSION['user']['id'], $slug)) {
            http_response_code(403);
            exit('🚫 Toegang geweigerd.');
        }
    }

    /**
     * Haal de ingelogde gebruiker op (model of null).
     */
    public static function user(): ?User
    {
        if (empty($_SESSION['user']['id'])) {
            return null;
        }
        return User::find($_SESSION['user']['id']);
    }

    /**
     * Controleer of iemand is ingelogd.
     */
    public static function check(): bool
    {
        return !empty($_SESSION['user']['id']);
    }
}
