<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Item Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $nama_barang
 * @property string|null $deskripsi
 * @property string $gambar_url
 * @property string $tempat_ditemukan
 * @property \Cake\I18n\DateTime $waktu_ditemukan
 * @property string|null $status
 * @property \Cake\I18n\DateTime $created_at
 *
 * @property \App\Model\Entity\User $user
 */
class Item extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'nama_barang' => true,
        'deskripsi' => true,
        'gambar_url' => true,
        'tempat_ditemukan' => true,
        'waktu_ditemukan' => true,
        'status' => true,
        'created_at' => true,
        'user' => true,
    ];
}
