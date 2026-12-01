<?php
namespace App\Policies;
use App\Models\User;
class ActivityLogPolicy {
 public function viewAny(User $user): bool {return $user->is_admin && $user->hasRole('super-admin');}
 public function view(User $user): bool {return $this->viewAny($user);}
 public function create(User $user): bool {return false;}
 public function update(User $user): bool {return false;}
 public function delete(User $user): bool {return false;}
 public function deleteAny(User $user): bool {return false;}
}
