<?php
namespace App\Controllers;

use App\Core\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Carbon\Carbon;
use App\Core\Mailer;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\PasswordReset;
use App\Models\Role;

class AuthController extends BaseController
{
    /* ---------- LOGIN ---------- */
    public function loginPage(Request $request, Response $response): Response
    {
        return $this->render($response, 'auth/login.php', [
            'title' => 'Login',
            'error' => flash('error'),
            'success' => flash('success')
        ]);
    }

    public function loginAction(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Ongeldige aanvraag. Probeer opnieuw.');
            return $this->redirect($response, '/login');
        }

        // 🧹 Save old input (excluding password)
        $_SESSION['old'] = ['email' => $data['email'] ?? ''];

        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        $user = User::with(['role', 'profile'])->where('email', $email)->first();

        if (!$user || !verify_password($password, $user->password_hash)) {
            // ❌ Foute login -> verhoog teller
            if ($user) {
                $user->failed_login_attempts++;
                if ($user->failed_login_attempts >= 5) {
                    $user->locked_until = Carbon::now()->addMinutes(15);
                }
                $user->save();
            }

            flash('error', 'Ongeldige inloggegevens.');
            return $this->redirect($response, '/login');
        }

        // 🕓 Check lock status
        if ($user->locked_until && Carbon::parse($user->locked_until)->isFuture()) {
            $minutes = Carbon::now()->diffInMinutes(Carbon::parse($user->locked_until));
            flash('error', "Je account is tijdelijk vergrendeld. Probeer opnieuw over {$minutes} minuten.");
            return $this->redirect($response, '/login');
        }

        // ✅ Reset fail counter & update login info
        $user->failed_login_attempts = 0;
        $user->locked_until = null;
        $user->profile?->update(['last_login_at' => Carbon::now()]);
        $user->save();

        // 🔐 Sessie opslaan
        $_SESSION['user'] = $user; // Store full user object (can be used by auth() helper)
        $_SESSION['permissions'] = $user->allPermissions();

        // Clear old input
        unset($_SESSION['old']);

        flash('success', 'Welkom terug!');
        return $this->redirect($response, '/dashboard');
    }

    /* ---------- REGISTER ---------- */
    public function registerPage(Request $request, Response $response): Response
    {
        return $this->render($response, 'auth/register.php', [
            'title' => 'Registreren',
            'error' => flash('error'),
            'success' => flash('success')
        ]);
    }

    public function registerAction(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Ongeldige aanvraag. Probeer opnieuw.');
            return $this->redirect($response, '/register');
        }

        // 🧹 Save old input
        $_SESSION['old'] = [
            'email' => $data['email'] ?? ''
        ];

        // ✅ Validation
        $errors = validate($data, [
            'email' => 'required|email',
            'password' => 'required|min:8',
            'password_confirm' => 'required'
        ]);

        if (!empty($errors)) {
            flash('error', implode('<br>', $errors));
            return $this->redirect($response, '/register');
        }

        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $confirm = $data['password_confirm'] ?? '';

        if ($password !== $confirm) {
            flash('error', 'Wachtwoorden komen niet overeen.');
            return $this->redirect($response, '/register');
        }

        if (User::where('email', $email)->exists()) {
            flash('error', 'E-mailadres is al geregistreerd.');
            return $this->redirect($response, '/register');
        }

        $defaultRole = Role::where('slug', 'user')->first();

        $user = User::create([
            'email' => $email,
            'password_hash' => hash_password($password), // 🔐 Use helper
            'role_id' => $defaultRole?->id,
            'status' => 'active',
            'email_verified' => 0
        ]);

        UserProfile::create(['user_id' => $user->id]);

        $_SESSION['user'] = $user;
        $_SESSION['permissions'] = $user->allPermissions();
        
        // Clear old input
        unset($_SESSION['old']);

        flash('success', 'Account succesvol aangemaakt!');
        return $this->redirect($response, '/dashboard');
    }

    /* ---------- LOGOUT ---------- */
    public function logout(Request $request, Response $response): Response
    {
        session_destroy();
        flash('success', 'Je bent succesvol uitgelogd.');
        return $this->redirect($response, '/login');
    }

    /* ---------- FORGOT PASSWORD ---------- */
    public function forgotPage(Request $request, Response $response): Response
    {
        return $this->render($response, 'auth/forgot_password.php', [
            'title' => 'Wachtwoord Vergeten',
            'error' => flash('error'),
            'success' => flash('success')
        ]);
    }

    public function forgotAction(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Ongeldige aanvraag. Probeer opnieuw.');
            return $this->redirect($response, '/forgot-password');
        }

        $_SESSION['old'] = ['email' => $data['email'] ?? ''];

        $email = trim($data['email'] ?? '');

        $user = User::where('email', $email)->first();
        if (!$user) {
            flash('error', 'Geen account gevonden met dat e-mailadres.');
            return $this->redirect($response, '/forgot-password');
        }

        // 🔐 Encrypt token before storing
        $token = bin2hex(random_bytes(32));
        $encryptedToken = encrypt($token); // Encrypt for storage
        $expires = Carbon::now()->addHour();

        PasswordReset::where('user_id', $user->id)->delete();
        PasswordReset::create([
            'user_id' => $user->id,
            'reset_token' => hash('sha256', $token), // Store hash instead
            'expires_at' => $expires,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
        ]);

        $resetUrl = url("/reset/{$token}"); // Use url() helper
        $subject = 'Wachtwoord reset - Metrics Dynamics';

        $html = "<h2>Reset je wachtwoord</h2>
        <p>Klik op de onderstaande knop om je wachtwoord te resetten:</p>
        <p><a href='{$resetUrl}' style='background:#2563eb;color:#fff;padding:10px 20px;border-radius:6px;text-decoration:none;'>Reset Wachtwoord</a></p>";

        $sent = Mailer::send($user->email, $subject, $html, "Reset via: {$resetUrl}");

        if ($sent) {
            unset($_SESSION['old']);
            flash('success', 'Een resetlink is verzonden naar je e-mailadres.');
        } else {
            flash('error', 'Er ging iets mis bij het verzenden van de e-mail.');
            log_error('Failed to send password reset email', ['email' => $email]);
        }

        return $this->redirect($response, '/forgot-password');
    }

    /* ---------- RESET PASSWORD ---------- */
    public function resetPage(Request $request, Response $response, array $args): Response
    {
        $token = $args['token'] ?? '';
        $hashedToken = hash('sha256', $token);
        $reset = PasswordReset::where('reset_token', $hashedToken)->first();

        if (!$reset || $reset->used || Carbon::parse($reset->expires_at)->isPast()) {
            return $this->render($response, 'auth/reset_invalid.php', [
                'title' => 'Ongeldige of verlopen link'
            ]);
        }

        return $this->render($response, 'auth/reset.php', [
            'title' => 'Wachtwoord Reset',
            'token' => $token,
            'error' => flash('error')
        ]);
    }

    public function resetAction(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Ongeldige aanvraag. Probeer opnieuw.');
            return $this->redirect($response, '/login');
        }

        $token = $data['token'] ?? '';
        $password = $data['password'] ?? '';
        $confirm = $data['password_confirm'] ?? '';

        $hashedToken = hash('sha256', $token);
        $reset = PasswordReset::where('reset_token', $hashedToken)->first();

        if (!$reset || $reset->used || Carbon::parse($reset->expires_at)->isPast()) {
            return $this->render($response, 'auth/reset_invalid.php', [
                'title' => 'Ongeldige of verlopen link'
            ]);
        }

        // ✅ Validation
        $errors = validate($data, [
            'password' => 'required|min:8',
            'password_confirm' => 'required'
        ]);

        if (!empty($errors)) {
            flash('error', implode('<br>', $errors));
            return $this->redirect($response, "/reset/{$token}");
        }

        if ($password !== $confirm) {
            flash('error', 'Wachtwoorden komen niet overeen.');
            return $this->redirect($response, "/reset/{$token}");
        }

        $user = User::find($reset->user_id);
        if ($user) {
            $user->password_hash = hash_password($password); // 🔐 Use helper
            $user->save();
        }

        $reset->update(['used' => 1, 'used_at' => Carbon::now()]);

        flash('success', 'Je wachtwoord is succesvol gewijzigd.');
        return $this->redirect($response, '/login');
    }
}