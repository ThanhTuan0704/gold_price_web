<?php

namespace App\Http\Controllers;

use App\Models\GoldPrice;
use Illuminate\Http\Request;

class AdminPriceController extends Controller
{
    public function index()
    {
        $gold = GoldPrice::where('type', 'gold')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $silver = GoldPrice::where('type', 'silver')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.prices', compact('gold', 'silver'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['price'] = $this->normalizePrice($data['price']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($data['price'] < 0) {
            return back()->withErrors(['price' => 'Giá không h?p l?.'])->withInput();
        }

        GoldPrice::create($data);

        return back()->with('status', 'Ðã thêm dòng giá m?i.');
    }

    public function update(Request $request, GoldPrice $price)
    {
        $data = $this->validatedData($request);
        $data['price'] = $this->normalizePrice($data['price']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($data['price'] < 0) {
            return back()->withErrors(['price' => 'Giá không h?p l?.'])->withInput();
        }

        $price->update($data);

        return back()->with('status', 'Ðã c?p nh?t dòng giá.');
    }

    public function destroy(GoldPrice $price)
    {
        $price->delete();

        return back()->with('status', 'Ðã xóa dòng giá.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:gold,silver'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required'],
            'unit' => ['required', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function normalizePrice(string $value): int
    {
        $normalized = preg_replace('/[^0-9]/', '', $value);

        if ($normalized === null || $normalized === '') {
            return -1;
        }

        return (int) $normalized;
    }
}

