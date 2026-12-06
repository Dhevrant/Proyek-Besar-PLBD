<?php
class AuthController
{
    public function showLogin(): void
    {
        if (is_admin()) redirect('admin/orders');
        render('auth/login', ['title' => 'Login Admin'], 'auth/layout');
    }

    public function login(): void
    {
        csrf_verify();

        if (($_SESSION['login_lock'] ?? 0) > time()) {
            flash('error', 'Terlalu banyak percobaan. Coba lagi dalam 1 menit.');
            redirect('login');
        }

        $login = trim((string)($_POST['login'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');
        $user  = $login !== '' ? User::findByLogin($login) : null;

        if ($user && password_verify($pass, (string)$user['password'])) {
            session_regenerate_id(true);
            unset($_SESSION['login_fail'], $_SESSION['login_lock']);
            $_SESSION['admin'] = [
                'id' => (int)$user['id_user'], 'nama' => $user['nama'], 'email' => $user['email'],
            ];
            redirect('admin/orders');
        }

        $_SESSION['login_fail'] = ($_SESSION['login_fail'] ?? 0) + 1;
        if ($_SESSION['login_fail'] >= 5) {
            $_SESSION['login_lock'] = time() + 60;
            $_SESSION['login_fail'] = 0;
        }
        set_old(['login' => $login]);
        flash('error', 'Email/nomor telepon atau password salah.');
        redirect('login');
    }

    public function showForgot(): void
    {
        if (is_admin()) redirect('admin/orders');
        render('auth/forgot', ['title' => 'Lupa Password'], 'auth/layout');
    }

    public function sendReset(): void
    {
        csrf_verify();

        if (($_SESSION['forgot_lock'] ?? 0) > time()) {
            flash('error', 'Terlalu banyak percobaan. Coba lagi dalam 1 menit.');
            redirect('forgot');
        }

        $email   = trim((string)($_POST['email'] ?? ''));
        $telepon = trim((string)($_POST['telepon'] ?? ''));
        $user    = ($email !== '' && $telepon !== '') ? User::findByEmailAndPhone($email, $telepon) : null;

        if ($user) {
            unset($_SESSION['forgot_fail'], $_SESSION['forgot_lock']);
            $token = bin2hex(random_bytes(32));
            User::setResetToken((int)$user['id_user'], hash('sha256', $token), date('Y-m-d H:i:s', time() + 900));
            flash('success', 'Identitas terverifikasi. Silakan buat password baru.');
            redirect('reset', ['token' => $token]);
        }

        $_SESSION['forgot_fail'] = ($_SESSION['forgot_fail'] ?? 0) + 1;
        if ($_SESSION['forgot_fail'] >= 5) {
            $_SESSION['forgot_lock'] = time() + 60;
            $_SESSION['forgot_fail'] = 0;
        }
        set_old(['email' => $email, 'telepon' => $telepon]);
        flash('error', 'Email dan nomor telepon tidak cocok dengan akun admin.');
        redirect('forgot');
    }

    public function showReset(): void
    {
        if (is_admin()) redirect('admin/orders');
        $token = trim((string)($_GET['token'] ?? ''));
        $user  = ($token !== '' && ctype_xdigit($token)) ? User::findByResetToken(hash('sha256', $token)) : null;
        if (!$user) {
            flash('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
            redirect('forgot');
        }
        render('auth/reset', ['title' => 'Reset Password', 'token' => $token], 'auth/layout');
    }

    public function reset(): void
    {
        csrf_verify();
        $token   = trim((string)($_POST['token'] ?? ''));
        $pass    = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['password_confirm'] ?? '');

        $user = ($token !== '' && ctype_xdigit($token)) ? User::findByResetToken(hash('sha256', $token)) : null;
        if (!$user) {
            flash('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
            redirect('forgot');
        }

        if (mb_strlen($pass) < 6) {
            flash('error', 'Password baru minimal 6 karakter.');
            redirect('reset', ['token' => $token]);
        }
        if (!hash_equals($pass, $confirm)) {
            flash('error', 'Konfirmasi password tidak cocok.');
            redirect('reset', ['token' => $token]);
        }

        User::updatePassword((int)$user['id_user'], password_hash($pass, PASSWORD_DEFAULT));
        flash('success', 'Password berhasil diperbarui. Silakan masuk dengan password baru.');
        redirect('login');
    }

    public function logout(): void
    {
        csrf_verify();
        unset($_SESSION['admin']);
        session_regenerate_id(true);
        redirect('home');
    }
}
