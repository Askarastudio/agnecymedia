<?php

namespace App\Http\ViewComposers;

use App\Models\Menu;
use Illuminate\View\View;

class MenuComposer
{
    public function compose(View $view)
    {
        $menus = collect();

        if (auth()->check()) {
            $user = auth()->user();

            if ($user->hasRole('super-admin')) {
                // Super admin sees all menus
                $menus = Menu::active()
                    ->parentMenus()
                    ->with(['children' => function ($query) {
                        $query->active()->orderBy('sort_order');
                    }])
                    ->get();
            } else {
                // Get menus based on user's roles
                $roleIds = $user->roles()->pluck('id');
                
                $menus = Menu::active()
                    ->parentMenus()
                    ->whereHas('roles', function ($query) use ($roleIds) {
                        $query->whereIn('roles.id', $roleIds);
                    })
                    ->with(['children' => function ($query) use ($roleIds) {
                        $query->active()
                            ->whereHas('roles', function ($q) use ($roleIds) {
                                $q->whereIn('roles.id', $roleIds);
                            })
                            ->orderBy('sort_order');
                    }])
                    ->get();
            }
        }

        $view->with('sidebarMenus', $menus);
    }
}
