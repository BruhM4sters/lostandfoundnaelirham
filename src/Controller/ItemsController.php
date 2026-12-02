<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Items Controller
 *
 * @property \App\Model\Table\ItemsTable $Items
 */
class ItemsController extends AppController
{
    /**
     * Index method (Katalog Publik / Filter pencarian).
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Items->find()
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
     * View method.
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $item = $this->Items->get($id, contain: ['Users']);
        $currentUser = $this->getCurrentUser();
        $canManage = $this->isAdmin() || ($currentUser !== null && (int)$item->user_id === (int)$currentUser['id']);

        $this->set(compact('item', 'canManage'));
    }

    /**
     * Add method (Wajib login: Admin atau User).
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $currentUser = $this->getCurrentUser();
        $item = $this->Items->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            if (!$this->isAdmin()) {
                $data['user_id'] = $currentUser['id'];
            }

            $uploadedPath = $this->handleImageUpload();
            if ($uploadedPath !== null) {
                $data['gambar_url'] = $uploadedPath;
            }

            $item = $this->Items->patchEntity($item, $data);
            if ($this->Items->save($item)) {
                $this->Flash->success(__('Data barang berhasil disimpan.'));

                return $this->redirect($this->isAdmin()
                    ? ['controller' => 'Admin', 'action' => 'items']
                    : ['controller' => 'Users', 'action' => 'dashboard']);
            }
            $this->Flash->error(__('Data barang gagal disimpan. Silakan periksa kembali formulir.'));
        }

        $users = $this->Items->Users->find('list', limit: 200)->all();
        $this->set(compact('item', 'users'));
    }

    /**
     * Edit method (Hanya Admin atau Pemilik laporan).
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $currentUser = $this->getCurrentUser();
        $item = $this->Items->get($id, contain: []);

        if (!$this->isAdmin() && (int)$item->user_id !== (int)$currentUser['id']) {
            $this->Flash->error(__('Anda tidak memiliki izin untuk mengedit barang ini.'));

            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if (!$this->isAdmin()) {
                $data['user_id'] = $item->user_id;
            }

            $uploadedPath = $this->handleImageUpload();
            if ($uploadedPath !== null) {
                $data['gambar_url'] = $uploadedPath;
            }

            $item = $this->Items->patchEntity($item, $data);
            if ($this->Items->save($item)) {
                $this->Flash->success(__('Data barang berhasil diperbarui.'));

                return $this->redirect($this->isAdmin()
                    ? ['controller' => 'Admin', 'action' => 'items']
                    : ['controller' => 'Users', 'action' => 'dashboard']);
            }
            $this->Flash->error(__('Data barang gagal diperbarui. Silakan coba lagi.'));
        }

        $users = $this->Items->Users->find('list', limit: 200)->all();
        $this->set(compact('item', 'users'));
    }

    /**
     * Delete method (Hanya Admin atau Pemilik laporan).
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $this->request->allowMethod(['post', 'delete']);
        $currentUser = $this->getCurrentUser();
        $item = $this->Items->get($id);

        if (!$this->isAdmin() && (int)$item->user_id !== (int)$currentUser['id']) {
            $this->Flash->error(__('Anda tidak memiliki izin untuk menghapus barang ini.'));

            return $this->redirect(['action' => 'index']);
        }

        if ($this->Items->delete($item)) {
            $this->Flash->success(__('Data barang berhasil dihapus.'));
        } else {
            $this->Flash->error(__('Gagal menghapus data barang. Silakan coba lagi.'));
        }

        return $this->redirect($this->isAdmin()
            ? ['controller' => 'Admin', 'action' => 'items']
            : ['controller' => 'Users', 'action' => 'dashboard']);
    }

    /**
     * Handle uploaded image file and return relative webroot path if valid.
     */
    private function handleImageUpload(): ?string
    {
        $file = $this->request->getData('gambar_file');
        if (!$file || !is_object($file) || $file->getError() !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower((string)pathinfo((string)$file->getClientFilename(), PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $newName = 'item_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetDir = WWW_ROOT . 'img' . DS . 'uploads';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $file->moveTo($targetDir . DS . $newName);

        return 'uploads/' . $newName;
    }
}
