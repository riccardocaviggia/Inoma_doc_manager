<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Contracts\Role;
use Spatie\Permission\Traits\HasRoles;

class SettingsController extends Controller
{
    use HasRoles;

    public function numberOfUsers()
    {
        $admins_count = User::role('admin')->count();
        $admins = User::role('admin')->get(['id', 'name', 'email', 'created_at', 'enabled']);
        $standards = User::role('standard')->get(['id', 'name', 'email', 'created_at', 'enabled']);
        $standard_users_count = User::count() - $admins_count;
        $categories_count = Category::count();
        $categories = Category::withCount('documents')->get(['id', 'name', 'created_at', 'updated_at']);

        return Inertia::render('Settings', [
            'admins_count' => $admins_count,
            'admins' => $admins,
            'standard_users_count' => $standard_users_count,
            'standards' => $standards,
            'categories_count' => $categories_count,
            'categories' => $categories,
        ]);
    }

    public function disableUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->enabled = false;
            $user->save();
        }
        return redirect()->back();
    }

    public function enableUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->enabled = true;
            $user->save();
        }
        return redirect()->back();
    }

    public function createCategory(Request $request)
    {
        $request->validate([
              'name' => [
                 'required',
                 'string',
                 'unique:categories,name',
                 'regex:/^[A-Z][a-zA-Z]*$/',
              ],
        ]);

        Category::create([
              'name' => $request->name,
        ]);

        return redirect()->back();
    }

    public function updateCategory(Request $request)
    {
        $request->validate([
              'name' => [
                 'required',
                 'string',
                 'unique:categories,name,' . $request->id,
                 'regex:/^[A-Z][a-zA-Z]*$/',
              ],
              'id' => [
                 'required',
                 'integer',
                 'exists:categories,id',
              ],
        ]);

        $category = Category::find($request->id);
        if ($category) {
            $category->name = $request->name;
            $category->save();
        }

        return redirect()->back();
    }

    public function deleteCategory(Request $request)
    {
        $category = Category::findOrFail($request->id);
        $category->delete();

        return redirect()->back();
    }
}
