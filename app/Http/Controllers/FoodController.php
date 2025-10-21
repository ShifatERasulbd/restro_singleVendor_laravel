<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\MenuCategory;
use App\Models\CustomizeItems;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foods = Food::with('menuCategory')->get();
        return view('Backend.Food.index', compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menuCategories = MenuCategory::where('status', 1)->get();
       
        return view('Backend.Food.create', compact('menuCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'offerPrice' => 'nullable|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string|max:255',
            'status' => 'required|in:0,1',
            'is_featured' => 'required|in:0,1',
            'is_available' => 'required|in:0,1',
            'is_popular' => 'required|in:0,1',
            'stock' => 'required|integer|min:0',
            'customize_names' => 'nullable|array',
            'customize_names.*' => 'string|max:255',
            'customize_prices' => 'nullable|array',
            'customize_prices.*' => 'numeric|min:0',
            'ingredients' => 'nullable|array',
        ]);

        // Process customize options
        $names = $request->customize_names ?? [];
        $prices = $request->customize_prices ?? [];
        if (count($names) !== count($prices)) {
            return back()->withErrors(['customize_names' => 'Number of option names and prices must match.'])->withInput();
        }
        $customizeOption = [];
        foreach ($names as $index => $name) {
            if (isset($prices[$index]) && trim($name) !== '') {
                $customizeOption[] = [
                    'name' => trim($name),
                    'price' => (float) $prices[$index]
                ];
            }
        }
       
        $image = $request->file('image');
        $imageName = time() . '.' . $image->extension();
        $image->move(public_path('food/images'), $imageName);

        Food::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'offerPrice' => $request->offerPrice,
            'image' => 'food/images/' . $imageName,
            'category' => $request->category,
            'status' => $request->status,
            'is_featured' => $request->is_featured,
            'is_available' => $request->is_available,
            'is_popular' => $request->is_popular,
            'stock' => $request->stock,
            'customizeOption' => $customizeOption,
            'ingredients' => $request->ingredients ?? [],
        ]);

        return redirect()->route('foods.index')->with('success', 'Food created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Food $food)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Food $food)
    {
        $menuCategories = MenuCategory::where('status', 1)->get();
        return view('Backend.Food.edit', compact('food', 'menuCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Food $food)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'offerPrice' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string|max:255',
            'status' => 'required|in:0,1',
            'is_featured' => 'required|in:0,1',
            'is_available' => 'required|in:0,1',
            'is_popular' => 'required|in:0,1',
            'stock' => 'required|integer|min:0',
            'customize_names' => 'nullable|array',
            'customize_names.*' => 'string|max:255',
            'customize_prices' => 'nullable|array',
            'customize_prices.*' => 'numeric|min:0',
            'ingredients' => 'nullable|array',
        ]);

        // Process customize options
        $names = $request->customize_names ?? [];
        $prices = $request->customize_prices ?? [];
        if (count($names) !== count($prices)) {
            return back()->withErrors(['customize_names' => 'Number of option names and prices must match.'])->withInput();
        }
        $customizeOption = [];
        foreach ($names as $index => $name) {
            if (isset($prices[$index]) && trim($name) !== '') {
                $customizeOption[] = [
                    'name' => trim($name),
                    'price' => (float) $prices[$index]
                ];
            }
        }

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'offerPrice' => $request->offerPrice,
            'category' => $request->category,
            'status' => $request->status,
            'is_featured' => $request->is_featured,
            'is_available' => $request->is_available,
            'is_popular' => $request->is_popular,
            'stock' => $request->stock,
            'customizeOption' => $customizeOption,
            'ingredients' => $request->ingredients ?? [],
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($food->image && file_exists(public_path($food->image))) {
                unlink(public_path($food->image));
            }
            // Upload new image
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('food/images'), $imageName);
            $data['image'] = 'food/images/' . $imageName;
        }

        $food->update($data);

        return redirect()->route('foods.index')->with('success', 'Food updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Food $food)
    {
        // Delete the image file if it exists
        if ($food->image && file_exists(public_path($food->image))) {
            unlink(public_path($food->image));
        }

        $food->delete();

        return redirect()->route('foods.index')->with('success', 'Food deleted successfully.');
    }
}
