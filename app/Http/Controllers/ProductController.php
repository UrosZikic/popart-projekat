<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
  public function handle_product(Request $request)
  {
    $request->validate(
      [
        'title' => 'required|string|max:50',
        'description' => 'required|string',
        'product_condition' => 'required|string|in:novo,polovno', // adjust options as needed
        'price' => 'required|numeric|min:0',
        'contact_number' => 'required|string|max:20',
        'location' => 'required|string|max:100',
        'category' => 'required|exists:categories,category',
      ]
    );


    $product = new Product();
    $product->title = $request->title;
    $product->description = $request->description;
    $product->product_condition = $request->product_condition;
    $product->price = $request->price;
    $product->contact_number = $request->contact_number;
    $product->location = $request->location;
    $product->category = $request->category;


    $file = $request->file('image')->store('/', 'dir_public');
    $product->image = "/uploads/" . $file;


    $fetch_cat_id = Category::where('category', $product->category)->first();
    $product->category()->associate($fetch_cat_id);
    $product->user()->associate(Auth::user());
    $product->save();

    return redirect('/products');

  }

  public function delete_product($id)
  {
    $get_product = Product::find($id);
    File::delete(public_path($get_product->image));
    $get_product->delete();
    return redirect('/products');
  }

  public function edit_product($id)
  {
    $product = Product::where('id', $id)->where('user_id', Auth::id())->first();
    $categories = Category::all();
    return view('create-product', ['product' => $product, 'categories' => $categories, 'form_action' => route('product.edit.execute', ['id' => $id])]);
  }

  public function execute_edit_product(Request $request, $id)
  {
    $product = Product::where('id', $id)->first();
    $product->title = $request->title;
    $product->description = $request->description;
    $product->product_condition = $request->product_condition;
    $product->price = $request->price;
    $product->contact_number = $request->contact_number;
    $product->location = $request->location;
    $product->category = $request->category;

    if ($request->image) {
      // assign new image
      $file = $request->file('image')->store('/', 'dir_public');
      $product->image = "/uploads/" . $file;
      // remove old image from the uploads
      $get_product = Product::find($id);
      File::delete(public_path($get_product->image));

    }

    $product->save();

    return redirect('/products');
  }

  // admin - product management
  public function admin_product_manager()
  {
    $users = User::where('role', "!=", "admin")->paginate(1);

    return view('admin_product_manager/admin-product-manager', compact('users'));
  }

  public function admin_user_product_find(Request $request)
  {
    $user = $request->user;
    $users = User::where('role', '!=', 'admin')
      ->where(function ($q) use ($user) {
        $q->where('email', 'LIKE', "%$user%")
          ->orWhere('name', 'LIKE', "%$user%");
      })
      ->paginate(1);
    $routeName = \Route::currentRouteName();

    return view('admin_product_manager/admin-product-manager', compact('users', 'routeName'));
  }

  public function admin_user_product($id)
  {
    $user = $id;
    $user_target = User::where('id', $user)->first();
    $products = Product::where('user_id', $user)->paginate(4);

    return view('admin_product_manager/admin-product-page', compact('products', 'user_target'));
  }

  public function admin_user_product_delete($id)
  {
    $product = Product::find($id);
    $product->delete();
    File::delete(public_path($product->image));

    return back()->withInput();
  }
}
