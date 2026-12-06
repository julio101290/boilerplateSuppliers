<?php

namespace julio101290\boilerplatesuppliers\Database\Seeds;

use CodeIgniter\Config\Services;
use CodeIgniter\Database\Seeder;
use Myth\Auth\Models\UserModel;

/**
 * Class BoilerplateSuppliers.
 */
class BoilerplateSuppliers extends Seeder
{
    /**
     * @var \Myth\Auth\Authorization\FlatAuthorization
     */
    protected $authorize;

    /**
     * @var \CodeIgniter\Database\BaseConnection
     */
    protected $db;

    /**
     * @var UserModel
     */
    protected $users;

    public function __construct()
    {
        $this->authorize = Services::authorization();
        $this->db        = \Config\Database::connect();
        $this->users     = new UserModel();
    }

    public function run()
    {
        // =====================================================================
        // 1. PERMISOS GRANULARES (VER, CREAR, ACTUALIZAR, BORRAR, HISTORIAL)
        // =====================================================================
        $permissions = [
            'proveedores-permission' => 'Catálogo de Proveedores (Ver / Acceso al módulo)',
            'proveedores-create'     => 'Crear nuevos proveedores',
            'proveedores-update'     => 'Actualizar / editar proveedores',
            'proveedores-delete'     => 'Eliminar proveedores',
            'proveedores-log'        => 'Ver historial de modificaciones de proveedores',
        ];

        foreach ($permissions as $permName => $permDesc) {
            $this->ensurePermission($permName, $permDesc, 1, ['admin', 'super-admin']);
        }

        // =====================================================================
        // 2. MENÚ PADRE "COMPRAS" + SUBMENÚ "PROVEEDORES"
        // =====================================================================
        $comprasMenuId = $this->ensureParentMenu([
            'title' => 'Compras',
            'icon'  => 'fas fa-shopping-bag',
            'route' => '#',
        ]);

        if ($comprasMenuId > 0) {
            $this->ensureMenuItem([
                'title'      => 'Proveedores',
                'icon'       => 'fas fa-truck-loading',
                'route'      => 'admin/proveedores',
                'permission' => 'proveedores-permission',
                'parent_id'  => $comprasMenuId,
                'sequence'   => 1,
            ]);
        }
    }

    /**
     * Crea el permiso si no existe y lo asigna al usuario y grupos indicados sin duplicar.
     */
    private function ensurePermission(string $name, string $description, int $userId = 1, array $groups = []): void
    {
        $perm = $this->db->table('auth_permissions')
            ->where('name', $name)
            ->get()
            ->getRowArray();

        if (!$perm) {
            $this->authorize->createPermission($name, $description);
            $perm = $this->db->table('auth_permissions')
                ->where('name', $name)
                ->get()
                ->getRowArray();
        }

        if (!$perm) {
            return;
        }

        $permId = (int) $perm['id'];

        // Asignar al usuario indicado (ej. admin ID 1)
        if ($userId > 0) {
            $userExists = $this->db->table('users')
                ->where('id', $userId)
                ->countAllResults();

            if ($userExists > 0) {
                $assigned = $this->db->table('auth_users_permissions')
                    ->where('user_id', $userId)
                    ->where('permission_id', $permId)
                    ->countAllResults();

                if ($assigned === 0) {
                    $this->authorize->addPermissionToUser($name, $userId);
                }
            }
        }

        // Asignar a los grupos administrativos existentes sin duplicar
        foreach ($groups as $groupName) {
            $group = $this->db->table('auth_groups')
                ->where('name', $groupName)
                ->get()
                ->getRowArray();

            if ($group) {
                $groupAssigned = $this->db->table('auth_groups_permissions')
                    ->where('group_id', (int) $group['id'])
                    ->where('permission_id', $permId)
                    ->countAllResults();

                if ($groupAssigned === 0) {
                    $this->authorize->addPermissionToGroup($name, $groupName);
                }
            }
        }
    }

    /**
     * Busca el menú padre "Compras" (parent_id = 0) o lo crea si no existe.
     */
    private function ensureParentMenu(array $config): int
    {
        if (!$this->db->tableExists('menu')) {
            return 0;
        }

        $fields = $this->db->getFieldNames('menu');
        $title  = $config['title'];

        $existing = $this->db->table('menu')
            ->where('LOWER(title)', mb_strtolower($title, 'UTF-8'))
            ->groupStart()
                ->where('parent_id', 0)
                ->orWhere('parent_id', null)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if ($existing) {
            $parentId = (int) $existing['id'];
            $this->ensureMenuGroups($parentId, $this->getDefaultGroupIds());
            return $parentId;
        }

        // Calcular siguiente secuencia para menús raíz
        $nextSeq = 50;
        if (in_array('sequence', $fields, true)) {
            $maxRow = $this->db->table('menu')
                ->selectMax('sequence')
                ->where('parent_id', 0)
                ->get()
                ->getRowArray();
            if (!empty($maxRow['sequence'])) {
                $nextSeq = ((int) $maxRow['sequence']) + 1;
            }
        }

        $now  = date('Y-m-d H:i:s');
        $data = [];

        if (in_array('parent_id', $fields, true)) {
            $data['parent_id'] = 0;
        }
        if (in_array('active', $fields, true)) {
            $data['active'] = 1;
        }
        if (in_array('title', $fields, true)) {
            $data['title'] = $title;
        }
        if (in_array('icon', $fields, true)) {
            $data['icon'] = $config['icon'] ?? 'fas fa-shopping-bag';
        }
        if (in_array('route', $fields, true)) {
            $data['route'] = $config['route'] ?? '#';
        }
        if (in_array('sequence', $fields, true)) {
            $data['sequence'] = $nextSeq;
        }
        if (in_array('created_at', $fields, true)) {
            $data['created_at'] = $now;
        }
        if (in_array('updated_at', $fields, true)) {
            $data['updated_at'] = $now;
        }

        $this->db->table('menu')->insert($data);
        $menuId = (int) $this->db->insertID();

        if ($menuId === 0) {
            $row    = $this->db->table('menu')
                ->where('LOWER(title)', mb_strtolower($title, 'UTF-8'))
                ->where('parent_id', 0)
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
            $menuId = (int) ($row['id'] ?? 0);
        }

        if ($menuId > 0) {
            $this->ensureMenuGroups($menuId, $this->getDefaultGroupIds());
        }

        return $menuId;
    }

    /**
     * Inserta el submenú si no existe, o lo reubica bajo el padre indicado si estaba suelto.
     */
    private function ensureMenuItem(array $config): void
    {
        if (!$this->db->tableExists('menu')) {
            return;
        }

        $fields   = $this->db->getFieldNames('menu');
        $route    = $config['route'];
        $parentId = (int) ($config['parent_id'] ?? 0);

        $exists = $this->db->table('menu')
            ->where('route', $route)
            ->get()
            ->getRowArray();

        if ($exists) {
            $menuId  = (int) $exists['id'];
            $updates = [];

            if (in_array('parent_id', $fields, true) && $parentId > 0 && (int) ($exists['parent_id'] ?? 0) !== $parentId) {
                $updates['parent_id'] = $parentId;
            }
            if (in_array('permission', $fields, true) && !empty($config['permission']) && ($exists['permission'] ?? '') !== $config['permission']) {
                $updates['permission'] = $config['permission'];
            }
            if (in_array('active', $fields, true) && (int) ($exists['active'] ?? 0) !== 1) {
                $updates['active'] = 1;
            }

            if (!empty($updates)) {
                if (in_array('updated_at', $fields, true)) {
                    $updates['updated_at'] = date('Y-m-d H:i:s');
                }
                $this->db->table('menu')->where('id', $menuId)->update($updates);
            }

            $this->ensureMenuGroups($menuId, $this->getMenuGroupIds($parentId));
            return;
        }

        $now  = date('Y-m-d H:i:s');
        $data = [];

        if (in_array('parent_id', $fields, true)) {
            $data['parent_id'] = $parentId;
        }
        if (in_array('active', $fields, true)) {
            $data['active'] = 1;
        }
        if (in_array('title', $fields, true)) {
            $data['title'] = $config['title'];
        }
        if (in_array('icon', $fields, true)) {
            $data['icon'] = $config['icon'];
        }
        if (in_array('route', $fields, true)) {
            $data['route'] = $route;
        }
        if (in_array('sequence', $fields, true)) {
            $data['sequence'] = (int) ($config['sequence'] ?? 1);
        }
        if (in_array('permission', $fields, true)) {
            $data['permission'] = $config['permission'];
        }
        if (in_array('created_at', $fields, true)) {
            $data['created_at'] = $now;
        }
        if (in_array('updated_at', $fields, true)) {
            $data['updated_at'] = $now;
        }

        $this->db->table('menu')->insert($data);
        $newMenuId = (int) $this->db->insertID();

        if ($newMenuId === 0) {
            $row       = $this->db->table('menu')->where('route', $route)->orderBy('id', 'DESC')->get()->getRowArray();
            $newMenuId = (int) ($row['id'] ?? 0);
        }

        if ($newMenuId > 0) {
            $this->ensureMenuGroups($newMenuId, $this->getMenuGroupIds($parentId));
        }
    }

    /**
     * Obtiene los grupos asignados a un menú padre o usa los grupos por defecto.
     */
    private function getMenuGroupIds(int $menuId): array
    {
        if ($menuId > 0 && $this->db->tableExists('groups_menu')) {
            $rows = $this->db->table('groups_menu')
                ->select('group_id')
                ->where('menu_id', $menuId)
                ->get()
                ->getResultArray();

            if (!empty($rows)) {
                return array_map('intval', array_column($rows, 'group_id'));
            }
        }

        return $this->getDefaultGroupIds();
    }

    /**
     * Devuelve los IDs de grupos existentes (para que el menú padre Compras no oculte submenús por grupo).
     */
    private function getDefaultGroupIds(): array
    {
        if ($this->db->tableExists('auth_groups')) {
            $rows = $this->db->table('auth_groups')
                ->select('id')
                ->get()
                ->getResultArray();

            if (!empty($rows)) {
                return array_map('intval', array_column($rows, 'id'));
            }
        }

        return [1];
    }

    /**
     * Asocia un menú en groups_menu evitando duplicados.
     */
    private function ensureMenuGroups(int $menuId, array $groupIds): void
    {
        if ($menuId <= 0 || !$this->db->tableExists('groups_menu')) {
            return;
        }

        foreach (array_unique($groupIds) as $gId) {
            $gId = (int) $gId;
            if ($gId <= 0) {
                continue;
            }

            $exists = $this->db->table('groups_menu')
                ->where('group_id', $gId)
                ->where('menu_id', $menuId)
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('groups_menu')->insert([
                    'group_id' => $gId,
                    'menu_id'  => $menuId,
                ]);
            }
        }
    }

    public function down()
    {
        //
    }
}