<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommodityRequest;
use App\Models\Commodity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommodityController extends Controller
{
    public function publicIndex(Request $request)
    {
        $commodities = Commodity::query()
            ->where('status', 'published')
            ->when($request->q, fn ($q, $term) => $q->where(function ($sub) use ($term) {
                $sub->where('title', 'like', "%{$term}%")
                    ->orWhere('plot_location', 'like', "%{$term}%");
            }))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('komoditas.index', compact('commodities'));
    }

    public function publicShow(string $slug)
    {
        $commodity = Commodity::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('komoditas.show', compact('commodity'));
    }

    public function index()
    {
        $commodities = Commodity::latest()->paginate(10);

        return view('admin.commodities.index', compact('commodities'));
    }

    public function store(StoreCommodityRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('commodities', 's3');
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        Commodity::create($data);

        return redirect()->route('admin.commodities.index')
            ->with('status', 'Komoditas berhasil ditambahkan.');
    }

    public function update(StoreCommodityRequest $request, Commodity $commodity)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($commodity->image_path) {
                Storage::disk('s3')->delete($commodity->image_path);
            }
            $data['image_path'] = $request->file('image')->store('commodities', 's3');
        }

        if ($data['status'] === 'published' && ! $commodity->published_at) {
            $data['published_at'] = now();
        }

        $commodity->update($data);

        return redirect()->route('admin.commodities.index')
            ->with('status', 'Komoditas berhasil diperbarui.');
    }

    public function destroy(Commodity $commodity)
    {
        if ($commodity->image_path) {
            Storage::disk('s3')->delete($commodity->image_path);
        }

        $commodity->delete();

        return redirect()->route('admin.commodities.index')
            ->with('status', 'Komoditas berhasil dihapus.');
    }
}