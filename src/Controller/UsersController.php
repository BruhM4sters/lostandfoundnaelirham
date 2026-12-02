<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Cake\Http\Response;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Portal Login khusus User / Masyarakat.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function login()
    {
        if ($this->getCurrentUser() !== null) {
            return $this->redirect($this->isAdmin()
                ? ['controller' => 'Admin', 'action' => 'dashboard']
                : ['action' => 'dashboard']);
        }

        if ($this->request->is('post')) {
            $email = trim((string)$this->request->getData('email'));
            $password = (string)$this->request->getData('password');

            $user = $this->authenticateUser($email, $password);
            if ($user === null) {
                $this->Flash->error(__('Email atau password salah. Silakan coba lagi.'));

                return;
            }

            if ($user->isAdmin()) {
                $this->Flash->error(__('Akun ini terdaftar sebagai Administrator. Silakan login melalui halaman Login Admin.'));

                return $this->redirect(['action' => 'adminLogin']);
            }

            $this->setAuthUser($user);
            $this->Flash->success(__('Selamat datang kembali, {0}!', $user->nama));

            return $this->redirect(['action' => 'dashboard']);
        }
    }

    /**
     * Portal Login khusus Administrator.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function adminLogin()
    {
        if ($this->getCurrentUser() !== null) {
            return $this->redirect($this->isAdmin()
                ? ['controller' => 'Admin', 'action' => 'dashboard']
                : ['action' => 'dashboard']);
        }

        if ($this->request->is('post')) {
            $email = trim((string)$this->request->getData('email'));
            $password = (string)$this->request->getData('password');

            $user = $this->authenticateUser($email, $password);
            if ($user === null) {
                $this->Flash->error(__('Email atau password Admin salah.'));

                return;
            }

            if (!$user->isAdmin()) {
                $this->Flash->error(__('Akses ditolak. Akun Anda terdaftar sebagai User biasa, silakan masuk melalui Login User.'));

                return $this->redirect(['action' => 'login']);
            }

            $this->setAuthUser($user);
            $this->Flash->success(__('Login Administrator berhasil. Selamat datang, {0}.', $user->nama));

            return $this->redirect(['controller' => 'Admin', 'action' => 'dashboard']);
        }
    }

    /**
     * Pendaftaran akun User baru (otomatis role = 'user').
     *
     * @return \Cake\Http\Response|null|void
     */
    public function register()
    {
        if ($this->getCurrentUser() !== null) {
            return $this->redirect($this->isAdmin()
                ? ['controller' => 'Admin', 'action' => 'dashboard']
                : ['action' => 'dashboard']);
        }

        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['role'] = 'user';

            $user = $this->Users->patchEntity($user, $data, [
                'fields' => ['nama', 'email', 'password', 'role'],
            ]);

            if ($this->Users->save($user)) {
                $this->setAuthUser($user);
                $this->Flash->success(__('Pendaftaran berhasil! Selamat datang di SIMBA-57, {0}.', $user->nama));

                return $this->redirect(['action' => 'dashboard']);
            }
            $this->Flash->error(__('Pendaftaran gagal. Pastikan email belum terdaftar dan data sudah benar.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Logout method.
     */
    public function logout(): Response
    {
        $wasAdmin = $this->isAdmin();
        $this->request->getSession()->delete('Auth.User');
        $this->request->getSession()->destroy();
        $this->Flash->success(__('Anda telah berhasil keluar dari sistem.'));

        return $this->redirect($wasAdmin ? ['action' => 'adminLogin'] : ['action' => 'login']);
    }

    /**
     * Halaman Dashboard khusus User biasa.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function dashboard()
    {
        if ($redirect = $this->requireLogin('user')) {
            return $redirect;
        }

        $currentUser = $this->getCurrentUser();
        $itemsTable = $this->fetchTable('Items');

        $myItems = $itemsTable->find()
            ->where(['Items.user_id' => $currentUser['id']])
            ->orderBy(['Items.id' => 'DESC'])
            ->all();

        $myTotal = $myItems->count();
        $myFound = 0;
        $myReturned = 0;
        $myLost = 0;
        foreach ($myItems as $item) {
            $st = strtolower((string)($item->status ?? ''));
            if (str_contains($st, 'kembali') || str_contains($st, 'selesai') || str_contains($st, 'claimed')) {
                $myReturned++;
            } elseif (str_contains($st, 'hilang') || str_contains($st, 'lost')) {
                $myLost++;
            } else {
                $myFound++;
            }
        }

        $recentPublicItems = $itemsTable->find()
            ->contain(['Users'])
            ->orderBy(['Items.id' => 'DESC'])
            ->limit(6)
            ->all();

        $this->set(compact('myItems', 'myTotal', 'myFound', 'myReturned', 'myLost', 'recentPublicItems'));
    }

    /**
     * Halaman Profil Saya (User atau Admin).
     *
     * @return \Cake\Http\Response|null|void
     */
    public function profile()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $currentUser = $this->getCurrentUser();
        $user = $this->Users->get($currentUser['id']);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if (empty($data['password'])) {
                unset($data['password']);
            }
            unset($data['role']);

            $user = $this->Users->patchEntity($user, $data, [
                'fields' => ['nama', 'email', 'password'],
            ]);
            if ($this->Users->save($user)) {
                $this->setAuthUser($user);
                $this->Flash->success(__('Profil Anda berhasil diperbarui.'));

                return $this->redirect(['action' => 'profile']);
            }
            $this->Flash->error(__('Gagal memperbarui profil. Silakan periksa kembali data Anda.'));
        }

        $this->set(compact('user'));
    }

    /**
     * Index method (Khusus Admin).
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        if ($redirect = $this->requireLogin('admin')) {
            return $redirect;
        }

        $query = $this->Users->find()->orderBy(['Users.id' => 'DESC']);
        $users = $this->paginate($query);

        $this->set(compact('users'));
    }

    /**
     * View method (Khusus Admin).
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        if ($redirect = $this->requireLogin('admin')) {
            return $redirect;
        }

        $user = $this->Users->get($id, contain: ['Items']);
        $this->set(compact('user'));
    }

    /**
     * Add method (Khusus Admin).
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        if ($redirect = $this->requireLogin('admin')) {
            return $redirect;
        }

        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('Pengguna baru berhasil ditambahkan.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Gagal menambahkan pengguna. Silakan coba lagi.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Edit method (Khusus Admin).
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        if ($redirect = $this->requireLogin('admin')) {
            return $redirect;
        }

        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if (empty($data['password'])) {
                unset($data['password']);
            }

            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user)) {
                if ((int)$user->id === (int)$this->getCurrentUser()['id']) {
                    $this->setAuthUser($user);
                }
                $this->Flash->success(__('Data pengguna berhasil diperbarui.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Gagal memperbarui data pengguna. Silakan coba lagi.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method (Khusus Admin).
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        if ($redirect = $this->requireLogin('admin')) {
            return $redirect;
        }

        $this->request->allowMethod(['post', 'delete']);
        if ((int)$id === (int)$this->getCurrentUser()['id']) {
            $this->Flash->error(__('Anda tidak dapat menghapus akun yang sedang digunakan.'));

            return $this->redirect(['action' => 'index']);
        }

        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('Pengguna berhasil dihapus.'));
        } else {
            $this->Flash->error(__('Gagal menghapus pengguna. Silakan coba lagi.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Verify user credentials (supports hashed passwords and migrates legacy plain-text passwords).
     */
    private function authenticateUser(string $email, string $password): ?User
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $user = $this->Users->find()
            ->where(['Users.email' => $email])
            ->first();

        if (!$user instanceof User) {
            return null;
        }

        $stored = (string)$user->password;
        if (password_verify($password, $stored)) {
            return $user;
        }

        // Legacy fallback for unhashed seed passwords; upgrade to hash on login
        if ($stored !== '' && hash_equals($stored, $password)) {
            $user->password = $password;
            $this->Users->save($user);

            return $user;
        }

        return null;
    }
}
