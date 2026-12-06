<?php
class User
{
    /** Cari admin berdasarkan email ATAU nomor telepon. */
    public static function findByLogin(string $login): ?array
    {
        return QueryBuilder::table('users')
            ->whereRaw('(email = ? OR telepon = ?)', [$login, $login])
            ->first();
    }

    public static function find(int $id): ?array
    {
        return QueryBuilder::table('users')->where('id_user', '=', $id)->first();
    }

    /** Cari admin yang cocok dengan kombinasi email dan nomor telepon. */
    public static function findByEmailAndPhone(string $email, string $telepon): ?array
    {
        return QueryBuilder::table('users')
            ->where('email', '=', $email)
            ->where('telepon', '=', $telepon)
            ->first();
    }

    /** Simpan hash token reset password beserta waktu kedaluwarsa. */
    public static function setResetToken(int $id, string $tokenHash, string $expiresAt): void
    {
        QueryBuilder::table('users')
            ->where('id_user', '=', $id)
            ->update(['reset_token' => $tokenHash, 'reset_expires' => $expiresAt]);
    }

    /** Cari admin berdasarkan hash token reset yang masih berlaku. */
    public static function findByResetToken(string $tokenHash): ?array
    {
        return QueryBuilder::table('users')
            ->where('reset_token', '=', $tokenHash)
            ->where('reset_expires', '>', date('Y-m-d H:i:s'))
            ->first();
    }

    /** Perbarui hash password dan hapus token reset yang sudah dipakai. */
    public static function updatePassword(int $id, string $passwordHash): void
    {
        QueryBuilder::table('users')
            ->where('id_user', '=', $id)
            ->update(['password' => $passwordHash, 'reset_token' => null, 'reset_expires' => null]);
    }
}
