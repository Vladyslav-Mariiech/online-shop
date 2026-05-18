<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'name'        => 'required|string|max:255',
                'description' => 'nullable|string',
                'price'       => 'required|numeric|min:0',
                'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            // Если есть файл картинки
            if ($request->hasFile('image')) {
                // Создаём уникальное имя файла
                $imageName = uniqid() . '.' . $request->image->extension();

                // Сохраняем в public/storage
                $request->image->move(public_path('storage/product'), $imageName);

                // Путь, который будет в БД
                $validated['image_url'] = $imageName;
            }

            $product = Product::create($validated);

            Log::info('Created product:', $product->toArray());

            return redirect()->route('admin.products.index')->with('success', 'Товар создан!');

        } catch (\Exception $e) {
            Log::error('Error in store method: ' . $e->getMessage());
            return back()->with('error', 'Ошибка при создании продукта');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // Похожие товары из той же категории
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->limit(4)
            ->get();

        return view('index.product-show', compact('product', 'relatedProducts'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Если есть новый файл картинки
        if ($request->hasFile('image')) {
            // Удаляем старый файл
            if ($product->image_url && file_exists(public_path('storage/product/' . $product->image_url))) {
                unlink(public_path('storage/product/' . $product->image_url));
            }

            // Сохраняем новый файл
            $imageName = uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('storage/product'), $imageName);
            $validated['image_url'] = $imageName;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Удаляем файл изображения
        if ($product->image_url && file_exists(public_path('storage/product/' . $product->image_url))) {
            unlink(public_path('storage/product/' . $product->image_url));
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Товар удалён!');
    }
}
