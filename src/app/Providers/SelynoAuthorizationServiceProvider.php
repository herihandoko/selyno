<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
class SelynoAuthorizationServiceProvider extends ServiceProvider {
 public function boot(): void {
  foreach ([\App\Models\Product::class,\App\Models\Article::class,\App\Models\Page::class] as $model) $model::observe(\App\Observers\SearchContentObserver::class);
  Gate::policy(\App\Models\ActivityLog::class, \App\Policies\ActivityLogPolicy::class);
  foreach ([\App\Models\Product::class,\App\Models\Category::class,\App\Models\Article::class,\App\Models\Page::class,\App\Models\Lead::class,\App\Models\WebsiteConfig::class,\App\Models\NavigationItem::class,\App\Models\SeoRedirect::class,\App\Models\MediaAsset::class] as $model) $model::observe(\App\Observers\ContentObserver::class);
  Gate::policy(\App\Models\SeoRedirect::class, \App\Policies\SeoRedirectPolicy::class);
  Gate::policy(\App\Models\NavigationItem::class, \App\Policies\NavigationItemPolicy::class);
  Gate::policy(\App\Models\WebsiteConfig::class, \App\Policies\WebsiteConfigPolicy::class);
  Gate::policy(\App\Models\BlogTag::class, \App\Policies\BlogTagPolicy::class);
  Gate::policy(\App\Models\BlogCategory::class, \App\Policies\BlogCategoryPolicy::class);
  Gate::policy(\App\Models\MediaAsset::class, \App\Policies\MediaAssetPolicy::class);
  Gate::policy(\App\Models\Product::class, \App\Policies\ProductPolicy::class);
  Gate::policy(\App\Models\Category::class, \App\Policies\CategoryPolicy::class);
  Gate::policy(\App\Models\Page::class, \App\Policies\PagePolicy::class);
  Gate::policy(\App\Models\Article::class, \App\Policies\ArticlePolicy::class);
  Gate::policy(\App\Models\SiteSetting::class, \App\Policies\SiteSettingPolicy::class);
  Gate::policy(\App\Models\Lead::class, \App\Policies\LeadPolicy::class);
  Gate::policy(\App\Models\User::class, \App\Policies\UserPolicy::class);
  Gate::policy(\Spatie\Permission\Models\Role::class, \App\Policies\RolePolicy::class);
  Gate::policy(\Spatie\Permission\Models\Permission::class, \App\Policies\PermissionPolicy::class);
 }
}
