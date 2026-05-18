<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // Показать список категорий
    public function index()
    {
        $categories = Category::with('products')->get();
        return view('index.categories', compact('categories'));
    }

    // Показать форму создания
    public function create()
    {
        return view('categories.create');
    }

    // Сохранить новую категорию
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Категория создана');
    }

    // Показать форму редактирования категории
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // Обновить категорию
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Категория обновлена');
    }
    public function show(Category $category)
    {
        // Получаем товары категории с пагинацией
        $products = $category->activeProducts()
            ->latest()
            ->paginate(12);

        // Получаем все категории для навигации
        $categories = Category::all();

        return view('index.category-show', compact('category', 'products', 'categories'));
    }

    // Удалить категорию
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Категория удалена');
    }
}
