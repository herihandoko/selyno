<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Spatie\Permission\Traits\HasRoles;
class User extends Authenticatable implements FilamentUser {
 use Notifiable, HasRoles;
 protected string $guard_name = "web";
 protected $fillable=['name','email','password'];
 protected $hidden=['password','remember_token'];
 protected $casts=['password'=>'hashed','is_admin'=>'boolean'];
 public function canAccessPanel(Panel $panel): bool { return $this->is_admin === true && $this->hasAnyRole(["super-admin", "editor", "sales"]); }
}
