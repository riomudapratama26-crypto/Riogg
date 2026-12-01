<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Siswa = 'siswa';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<int, string>
     */
    public static function labels(): array
    {
        return [
            self::Admin->value => 'Admin',
            self::Editor->value => 'Editor',
            self::Siswa->value => 'Siswa',
        ];
    }

    public function label(): string
    {
        return self::labels()[$this->value];
    }

    public function canManageContent(): bool
    {
        return $this === self::Admin || $this === self::Editor;
    }

    public function canManageUsers(): bool
    {
        return $this === self::Admin;
    }
}
