<?php
namespace App\Policies;
use App\Models\User;
class ProductPolicy {
 public function viewAny(User $user): bool { return $user->is_admin && $user->can("products.view"); }
 public function view(User $user): bool { return $user->is_admin && $user->can("products.view"); }
 public function create(User $user): bool { return $user->is_admin && $user->can("products.create"); }
 public function update(User $user): bool { return $user->is_admin && $user->can("products.update"); }
 public function delete(User $user): bool { return $user->is_admin && $user->can("products.delete"); }
 public function deleteAny(User $user): bool { return $user->is_admin && $user->can("products.delete"); }
 public function restore(User $user): bool { return false; }
 public function restoreAny(User $user): bool { return false; }
 public function forceDelete(User $user): bool { return false; }
 public function forceDeleteAny(User $user): bool { return false; }
 public function replicate(User $user): bool { return false; }
 public function reorder(User $user): bool { return false; }
}
