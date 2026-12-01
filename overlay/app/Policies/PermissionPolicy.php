<?php
namespace App\Policies;
use App\Models\User;
class PermissionPolicy {
 public function viewAny(User $user): bool { return $user->is_admin && $user->can("permissions.view"); }
 public function view(User $user): bool { return $user->is_admin && $user->can("permissions.view"); }
 public function create(User $user): bool { return false; }
 public function update(User $user): bool { return false; }
 public function delete(User $user): bool { return false; }
 public function deleteAny(User $user): bool { return false; }
 public function restore(User $user): bool { return false; }
 public function restoreAny(User $user): bool { return false; }
 public function forceDelete(User $user): bool { return false; }
 public function forceDeleteAny(User $user): bool { return false; }
 public function replicate(User $user): bool { return false; }
 public function reorder(User $user): bool { return false; }
}
