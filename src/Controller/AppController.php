<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
    }

    /**
     * Share auth user state to all views before rendering.
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $currentUser = $this->getCurrentUser();
        $isLoggedIn = $currentUser !== null;
        $isAdmin = $this->isAdmin();

        $this->set(compact('currentUser', 'isLoggedIn', 'isAdmin'));
    }

    /**
     * Get the currently authenticated user from session.
     *
     * @return array<string, mixed>|null
     */
    protected function getCurrentUser(): ?array
    {
        $user = $this->request->getSession()->read('Auth.User');

        return is_array($user) && !empty($user['id']) ? $user : null;
    }

    /**
     * Check if the current logged-in user is an admin.
     */
    protected function isAdmin(): bool
    {
        $user = $this->getCurrentUser();
        if ($user === null) {
            return false;
        }

        return strtolower((string)($user['role'] ?? '')) === 'admin';
    }

    /**
     * Store user data in session after successful login.
     */
    protected function setAuthUser(\App\Model\Entity\User $user): void
    {
        $this->request->getSession()->write('Auth.User', [
            'id' => $user->id,
            'nama' => $user->nama,
            'email' => $user->email,
            'role' => strtolower((string)($user->role ?: 'user')),
        ]);
    }

    /**
     * Require a logged-in user (optionally enforcing a specific role).
     *
     * @param string|null $requiredRole 'admin' or 'user', or null for any logged-in user.
     */
    protected function requireLogin(?string $requiredRole = null): ?Response
    {
        $user = $this->getCurrentUser();
        if ($user === null) {
            if ($requiredRole === 'admin') {
                $this->Flash->error(__('Silakan login sebagai Admin terlebih dahulu untuk mengakses halaman ini.'));

                return $this->redirect(['controller' => 'Users', 'action' => 'adminLogin']);
            }

            $this->Flash->error(__('Silakan login terlebih dahulu untuk melanjutkan.'));

            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        if ($requiredRole === 'admin' && !$this->isAdmin()) {
            $this->Flash->error(__('Akses ditolak. Halaman ini khusus untuk Administrator.'));

            return $this->redirect(['controller' => 'Users', 'action' => 'dashboard']);
        }

        if ($requiredRole === 'user' && $this->isAdmin()) {
            return $this->redirect(['controller' => 'Admin', 'action' => 'dashboard']);
        }

        return null;
    }
}
