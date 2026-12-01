<?php
namespace App\Policies;
use App\Models\User;
class MediaAssetPolicy {
 public function viewAny(User $user): bool { return $user->is_admin && $user->can("media.view"); }
 public function view(User $user): bool { return $user->is_admin && $user->can("media.view"); }
 public function create(User $user): bool { return $user->is_admin && $user->can("media.create"); }
 public function update(User $user): bool { return $user->is_admin && $user->can("media.update"); }
 public function delete(User $user): bool { return $user->is_admin && $user->can("media.delete"); }
 public function deleteAny(User $user): bool { return $user->is_admin && $user->can("media.delete"); }
 public function restore(User $user): bool { return false; }
 public function restoreAny(User $user): bool { return false; }
 public function forceDelete(User $user): bool { return false; }
 public function forceDeleteAny(User $user): bool { return false; }
 public function replicate(User $user): bool { return false; }
 public function reorder(User $user): bool { return false; }
}
