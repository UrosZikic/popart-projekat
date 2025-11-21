<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ProductCategoryController extends Controller
{
    public function create_product_feature()
    {
        $assignable_categories = Category::where('is_parent', null)->get();
        return view('create-product', ['categories' => $assignable_categories, 'form_action' => route('product.create')]);
    }
    public function display_products_home()
    {
        $products = Product::paginate(8);
        $target_categories = Category::where('parent_id', null)->get();


        return view('welcome', compact('products', 'target_categories'));
    }

    public function get_product($id)
    {
        $product = Product::where("id", $id)->first();
        $target_categories = Category::where('parent_id', null)->get();


        return view('single-product', compact('product', 'target_categories'));

    }

    public function home_products_search(Request $request)
    {
        $q = $request->input('query');
        $products = Product::when($q, function ($queryBuilder) use ($q) {
            return $queryBuilder
                ->where('title', 'LIKE', "%{$q}%")
                ->orWhere('description', 'LIKE', "%{$q}%")
                ->orWhere('category', 'LIKE', "%{$q}%")
                ->orWhere('price', 'LIKE', "%{$q}%")    // <-- corrected: search `price`
                ->orWhere('location', 'LIKE', "%{$q}%");
        })
            ->paginate(8);

        $target_categories = Category::where('parent_id', null)->get();

        return view('welcome', compact('products', 'target_categories'));

    }


    public function display_products_category($category)
    {
        // target category id
        $category_id = $category;
        $validate_if_has_children = true;
        //retrieves the querried id as well as the children ids
        $category = Category::where("parent_id", $category)->orWhere('id', $category)->get();
        // serves as a definitive storage that will be passed to the product filter route
        $child_category_storage = [];
        // serves only for the purpose of the callback function
        $sub_cat = [];

        // get the primary children categories
        foreach ($category as $c) {
            array_push($child_category_storage, $c->id);
        }
        // if querried category has no children categories, this will abort the looping callback function
        if (!count($child_category_storage))
            $validate_if_has_children = false;

        $sub_cat = $child_category_storage;
        // original children - need this so I could sort 1st level child category in navigation
        $original_child_category = $child_category_storage;
        // get secondary children from primary children
        $check_for_children = function (&$sub_cat, &$child_category_storage, &$validate_if_has_children) {
            // this storage will store any new children id and distribute them to the other two arrays    
            $id_temp_storage = [];
            // check for children of the currently fetched batch
            $child_category = Category::whereIn('parent_id', $sub_cat)->get();
            // push children ids
            foreach ($child_category as $c) {
                array_push($id_temp_storage, $c->id);
            }
            // check if there are any pushed ids to the temp array
            if (count($id_temp_storage)) {
                //sub_cat will no be emptied of old values and filled with new ids to be checked on a callback
                $sub_cat = [];
                foreach ($id_temp_storage as $t_s) {
                    array_push($sub_cat, $t_s);
                    // child_category_storage is the main storage point and it takes the new ids
                    array_push($child_category_storage, $t_s);
                }
            } else {
                $validate_if_has_children = false;
                return $validate_if_has_children;
            }

        };
        // validate if the new batch has children
        while ($validate_if_has_children) {
            $check_for_children($sub_cat, $child_category_storage, $validate_if_has_children);
        }
        // if there are any duplicates, we want them filtered out so only unique numbers remain
        $clean_child_category_storage = array_unique($child_category_storage);

        // get the products of targeted categories
        $products = Product::whereIn('category_id', $clean_child_category_storage)->paginate(8);

        // get categories for navigation
        $target_categories = Category::whereIn('id', $original_child_category)->get();

        return view('welcome', compact('products', 'target_categories', 'clean_child_category_storage'));
    }


    public function display_products_user()
    {
        $products = Product::where('user_id', Auth::id())->get();
        return view('profile-product', ['products' => $products]);
    }

    public function home_sort($filter, Request $request)
    {
        $clean_child_category_storage = $request->query('category_list');

        // Start query builder
        $query = Product::query();

        // Apply category filter if present
        if (is_array($clean_child_category_storage) && !empty($clean_child_category_storage)) {
            $query->whereIn('category_id', $clean_child_category_storage);
        }

        // Apply sorting
        switch ($filter) {
            case "price_desc":
                $query->orderBy('price', 'desc');
                break;
            case "price_asc":
                $query->orderBy('price', 'asc');
                break;
            case "title":
                $query->orderBy('title', 'asc');
                break;
            case "category":
                $query->orderBy('category', 'asc');
                break;
            default:
                $query->orderBy('title', 'asc');
        }

        // Paginate at the end
        $products = $query->paginate(8);

        $target_categories = Category::where('parent_id', null)->get();

        return view('welcome', [
            'products' => $products,
            'target_categories' => $target_categories,
            'clean_child_category_storage' => $clean_child_category_storage
        ]);
    }
}
