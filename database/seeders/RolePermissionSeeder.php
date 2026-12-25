<?php
namespace Database\Seeders;

use App\Models\AssetCategory;
use App\Models\ActivityCategory;
use App\Models\Department;
use App\Models\InventoryCategory;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles/permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $modules = ['dashboard','work_plans','activities','reports','assets',
            'maintenance','helpdesk','inventory','procurement','users','settings','audit',
            'erp','cctv','printers','budgets','master_data','projects','notifications'];
        $actions = ['view','create','edit','delete','approve','export'];

        foreach ($modules as $m) {
            foreach ($actions as $a) {
                Permission::firstOrCreate(['name' => "{$m}.{$a}", 'guard_name' => 'web']);
            }
        }

        $roles = [
            'Admin' => Permission::pluck('name')->toArray(),
            'ICT Manager' => array_merge(
                $this->perms($modules, ['view','approve','export']),
                ['reports.create','work_plans.create','work_plans.approve','erp.view','erp.create','erp.edit','erp.export','cctv.view','printers.view','budgets.view','budgets.approve']
            ),
            'ICT Officer' => $this->perms(
                ['dashboard','work_plans','activities','assets','maintenance','helpdesk','inventory','reports','erp','cctv','printers'],
                ['view','create','edit','export']),
            'ICT Technician' => $this->perms(
                ['dashboard','activities','maintenance','helpdesk','reports'], ['view','create','edit','export']),
            'Help Desk Officer' => $this->perms(
                ['dashboard','helpdesk','reports'], ['view','create','edit','export']),
            'Field Technician' => $this->perms(
                ['dashboard','maintenance','helpdesk','reports'], ['view','create','edit','export']),
            'Storekeeper' => $this->perms(
                ['dashboard','inventory','procurement','assets'], ['view','create','edit']),
            'Procurement Officer' => $this->perms(
                ['dashboard','procurement','inventory'], ['view','create','edit']),
            'Finance Officer' => $this->perms(
                ['dashboard','procurement','reports','budgets'], ['view','export','approve']),
            'Department Manager' => $this->perms(
                ['dashboard','reports','assets','helpdesk','erp','cctv'], ['view','export']),
            'Employee' => $this->perms(['dashboard','helpdesk'], ['view','create']),
            'Maintenance Supervisor' => $this->perms(
                ['dashboard','assets','maintenance','inventory','reports'], ['view','create','edit','approve','export']),
            'ERP Support Officer' => $this->perms(
                ['dashboard','erp','reports'], ['view','create','edit','export']),
        ];

        foreach ($roles as $name => $permissions) {
            $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            $role->syncPermissions($permissions);
        }

        foreach ([['ICT','ICT Department'],['OPS','Operations'],['FIN','Finance']] as [$code,$name]) {
            Department::firstOrCreate(['code' => $code], ['name' => $name]);
        }
        foreach (['Computers','Printers','Network','CCTV','Servers'] as $c) {
            AssetCategory::firstOrCreate(['code' => strtoupper(substr($c,0,4))], ['name' => $c]);
        }
        foreach (['Hardware','Software','Network','Printer','Access'] as $c) {
            TicketCategory::firstOrCreate(['name' => $c]);
        }
        foreach (['Toner & Ink','Memory','Storage','Cables','CCTV Spares'] as $c) {
            InventoryCategory::firstOrCreate(['name' => $c]);
        }
        foreach (['Maintenance','Installation','Inspection','Reporting','Procurement'] as $c) {
            ActivityCategory::firstOrCreate(['name' => $c]);
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $admin->syncRoles(['Admin']);

        $this->command->info('===========================================');
        $this->command->info('Admin user: admin@example.com');
        $this->command->info('Password:   password');
        $this->command->info('Roles:      ' . implode(', ', Role::pluck('name')->toArray()));
        $this->command->info('===========================================');
    }

    private function perms(array $modules, array $actions): array
    {
        $out = [];
        foreach ($modules as $m) {
            foreach ($actions as $a) { $out[] = "{$m}.{$a}"; }
        }
        return $out;
    }
}
