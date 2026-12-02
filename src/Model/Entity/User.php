<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property string $nama
 * @property string $email
 * @property string $password
 * @property string|null $role
 * @property \Cake\I18n\DateTime $created_at
 *
 * @property \App\Model\Entity\Item[] $items
 */
class User extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'nama' => true,
        'email' => true,
        'password' => true,
        'role' => true,
        'created_at' => true,
        'items' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];

    /**
     * Automatically hash password when set (unless already hashed).
     *
     * @param string $password Plain text password.
     * @return string
     */
    protected function _setPassword(string $password): string
    {
        if (strlen($password) > 0 && password_get_info($password)['algo'] === null) {
            return password_hash($password, PASSWORD_DEFAULT);
        }

        return $password;
    }

    /**
     * Check whether this user has admin privileges.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return strtolower((string)($this->role ?? '')) === 'admin';
    }
}
