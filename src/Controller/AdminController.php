<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Admin Controller
 *
 * Halaman panel khusus Administrator untuk mengelola seluruh barang temuan & pengguna.
 */
class AdminController extends AppController
{
    /**
     * Dashboard utama Administrator.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function dashboard()
    {
        if ($redirect = $this->requireLogin('admin')) {
            return $redirect;
        }

        $itemsTable = $this->fetchTable('Items');
        $usersTable = $this->fetchTable('Users');

        $allItems = $itemsTable->find()->all();
        $totalItems = $allItems->count();
        $foundCount = 0;
        $returnedCount = 0;
        $lostCount = 0;

        foreach ($allItems as $item) {
            $st = strtolower((string)($item->status ?? ''));
            if (str_contains($st, 'kembali') || str_contains($st, 'selesai') || str_contains($st, 'claimed')) {
                $returnedCount++;
            } elseif (str_contains($st, 'hilang') || str_contains($st, 'lost')) {
                $lostCount++;
            } else {
                $foundCount++;
            }
        }

        $totalUsers = $usersTable->find()->count();
        $adminCount = $usersTable->find()->where(['Users.role' => 'admin'])->count();

        $recentItems = $itemsTable->find()
            ->contain(['Users'])
            ->orderBy(['Items.id' => 'DESC'])
            ->limit(8)
            ->all();

        $recentUsers = $usersTable->find()
            ->orderBy(['Users.id' => 'DESC'])
            ->limit(5)
            ->all();

        $this->set(compact(
            'totalItems',
            'foundCount',
            'returnedCount',
            'lostCount',
            'totalUsers',
            'adminCount',
            'recentItems',
            'recentUsers'
        ));
    }

    /**
     * Halaman manajemen seluruh barang oleh Admin.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function items()
    {
        if ($redirect = $this->requireLogin('admin')) {
            return $redirect;
        }

        $itemsTable = $this->fetchTable('Items');
        $query = $itemsTable->find()
            ->contain(['Users'])
            ->orderBy(['Items.id' => 'DESC']);

        $q = trim((string)$this->request->getQuery('q', ''));
        $status = trim((string)$this->request->getQuery('status', ''));

        if ($q !== '') {
            $query->where([
                'OR' => [
                    'Items.nama_barang LIKE' => '%' . $q . '%',
                    'Items.tempat_ditemukan LIKE' => '%' . $q . '%',
                    'Items.deskripsi LIKE' => '%' . $q . '%',
                ],
            ]);
        }

        if ($status !== '') {
            $query->where(['Items.status' => $status]);
        }

        $items = $this->paginate($query);
        $this->set(compact('items', 'q', 'status'));
    }

    /**
     * Quick update status barang oleh Admin.
     *
     * @param string|null $id Item id.
     */
    public function updateStatus($id = null)
    {
        if ($redirect = $this->requireLogin('admin')) {
            return $redirect;
        }

        $this->request->allowMethod(['post']);
        $itemsTable = $this->fetchTable('Items');
        $item = $itemsTable->get($id);

        $newStatus = (string)$this->request->getData('status', '');
        $allowedStatuses = ['Ditemukan', 'Dikembalikan', 'Hilang'];
        if (!in_array($newStatus, $allowedStatuses, true)) {
            $this->Flash->error(__('Status tidak valid.'));

            return $this->redirect($this->referer(['action' => 'items'], true));
        }

        $item->status = $newStatus;
        if ($itemsTable->save($item)) {
            $this->Flash->success(__('Status "{0}" diubah menjadi {1}.', $item->nama_barang, $newStatus));
        } else {
            $this->Flash->error(__('Gagal mengubah status barang.'));
        }

        return $this->redirect($this->referer(['action' => 'items'], true));
    }
}
