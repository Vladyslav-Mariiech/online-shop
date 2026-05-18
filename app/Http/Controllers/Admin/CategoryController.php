<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // Показать список категорий
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    // Показать форму создания
    public function create()
    {
        return view('admin.categories.create');
    }

    // Сохранить новую категорию
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Создаём уникальное имя файла
            $imageName = uniqid() . '.' . $request->image->extension();

            // Сохраняем в public/storage
            $request->image->move(public_path('storage/category'), $imageName);

            // Путь, который будет в БД
            $validated['image_url'] = $imageName;
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Категория создана');
    }

    // Показать форму редактирования категории
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // Обновить категорию
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Создаём уникальное имя файла
            $imageName = uniqid() . '.' . $request->image->extension();

            // Сохраняем в public/storage
            $request->image->move(public_path('storage/category'), $imageName);

            // Путь, который будет в БД
            $validated['image_url'] = $imageName;
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Категория обновлена');
    }

    // Удалить категорию
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Категория удалена');
    }
}
