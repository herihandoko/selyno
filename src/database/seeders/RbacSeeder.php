<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;
class RbacSeeder extends Seeder {
 public function run(): void {
  app(PermissionRegistrar::class)->forgetCachedPermissions();
  $editor=[]; $sales=['leads.view','leads.update']; $all=$sales;
  foreach (['blog_categories','blog_tags','media','products','categories','pages','articles','settings'] as $module) {
   foreach (['view','create','update','delete'] as $action) {
    $all[]="$module.$action";
    if ($module !== 'settings') $editor[]="$module.$action";
   }
  }
  $all=array_merge($all,['users.view','roles.view','permissions.view']);
  foreach ($all as $name) Permission::findOrCreate($name,'web');
  foreach (['super-admin'=>$all,'editor'=>$editor,'sales'=>$sales] as $name=>$permissions) Role::findOrCreate($name,'web')->syncPermissions($permissions);
  app(PermissionRegistrar::class)->forgetCachedPermissions();
 }
}
