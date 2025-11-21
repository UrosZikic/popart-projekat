<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use DB;
class CategoryController extends Controller
{
    // public function create_default()
    // {
    //     if (Category::exists()) {
    //         return redirect('home');

    //     }

    //     // create primary category
    //     $default_parent_category = new Category();
    //     $default_parent_category->category = "Računari";
    //     $default_parent_category->is_parent = 1;
    //     $default_parent_category->save();
    //     // create it's children
    //     // desktop
    //     $fetch_parent = Category::where('category', 'Računari')->first();
    //     $desktop_category = new Category();
    //     $desktop_category->category = "Desktop";
    //     $desktop_category->parent_id = $fetch_parent->id;
    //     $desktop_category->save();
    //     // laptop
    //     $laptop_category = new Category();
    //     $laptop_category->category = "Laptop";
    //     $laptop_category->parent_id = $fetch_parent->id;
    //     $laptop_category->save();
    //     // component
    //     $component_category = new Category();
    //     $component_category->category = "Komponente";
    //     $component_category->parent_id = $fetch_parent->id;
    //     $component_category->save();


    //     return redirect('home');
    // }

    public function admin_category_manager()
    {
        return view('admin_category_manager/admin-category-manager');
    }
    public function admin_category_create()
    {
        $categories = Category::all();
        return view('admin_category_manager/admin-category-create', ['categories' => $categories]);
    }
    public function admin_category_create_category(Request $request)
    {
        $category = new Category();

        $passed_parent_id = $request->parent_id == 'null' ? null : $request->parent_id;

        $validate_parent = Category::where('id', $request->parent_id)->first();

        if (!$validate_parent && $passed_parent_id != null) {
            return redirect('/admin/category-manager/create');
        } else {
            $category->category = $request->category;
            $category->parent_id = $passed_parent_id;
            $category->save();

            if ($validate_parent->is_parent == null) {
                $validate_parent->is_parent = 1;
                $validate_parent->save();
            }
        }
        return redirect('/admin/category-manager/create');
    }
    public function admin_category_edit()
    {
        $categories = Category::all();

        return view('admin_category_manager/admin-category-edit', ['categories' => $categories]);
    }
    public function admin_category_edit_rename(Category $category)
    {
        return view('admin_category_manager/admin-category-edit-rename', ['category' => $category]);
    }
    public function admin_category_edit_rename_execute(Category $category, Request $request)
    {
        $data = $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $category->category = $request->category_name;
        $category->save();

        Product::where('category_id', $category->id)->update([
            'category' => $data['category_name'],
        ]);

        return redirect('/admin/category-manager/edit');
    }

    public function admin_category_edit_delete(Category $category)
    {
        // don't echo — use redirects / flash messages instead
        $target_children = Category::where('parent_id', $category->id)->get();

        // If category has children — cannot delete
        if ($target_children->count()) {
            return redirect()->route('admin.category.edit')
                ->with('error', 'Ne možete obrisati kategoriju koja ima sub-kategorije')
                ->with('id', $category->id);
        }

        // If it's a child (has a parent) -> move products to parent, possibly update parent's is_parent, delete category
        if ($category->parent_id !== null) {
            DB::transaction(function () use ($category) {
                $parent = Category::find($category->parent_id);

                if ($parent) {
                    // Reassign products by category_id (more reliable than matching by name)
                    Product::where('category_id', $category->id)->update([
                        'category' => $parent->category,
                        'category_id' => $parent->id,
                    ]);

                    // check if parent will have zero children AFTER deleting current category
                    $otherChildrenCount = Category::where('parent_id', $parent->id)
                        ->where('id', '!=', $category->id)
                        ->count();

                    if ($otherChildrenCount === 0) {
                        // set to value that your DB expects (null/0/false). You used null before.
                        $parent->is_parent = null;
                        $parent->save();
                    }

                    // now delete the category
                    $category->delete();
                } else {
                    // Parent not found — throw to rollback
                    throw new \Exception('Parent category not found');
                }
            });

            return redirect('/admin/category-manager/edit')
                ->with('success', 'Kategorija je obrisana i proizvodi su premješteni.');
        }

        // If it's a root category (no parent)
        if ($category->parent_id === null) {
            $find_products = Product::where('category_id', $category->id)->get();

            if ($find_products->count()) {
                return redirect('/admin/category-manager/edit')
                    ->with('error', 'Ne možete obrisati kategoriju koja ima aktivne proizvode, ali ne i parent kategoriju')
                    ->with('id', $category->id);
            }

            // No products and no children -> safe to delete
            $category->delete();

            return redirect('/admin/category-manager/edit')
                ->with('success', 'Kategorija obrisana.');
        }

        // fallback (shouldn't be reached)
        return redirect('/admin/category-manager/edit')
            ->with('error', 'Greška pri brisanju kategorije')
            ->with('id', $category->id);
    }

}
