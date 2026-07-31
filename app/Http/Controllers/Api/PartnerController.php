<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Liste des partenaires récupérée avec succès',
            'data' => Partner::with('products')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'label_partners' => 'required|string|max:250',
            'image' => 'sometimes|nullable|image|max:4096',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('partners', 'public')
            : null;

        $partner = Partner::create([
            'label_partners' => $request->label_partners,
            'image' => $imagePath,
            'state' => $request->state ?? 'ACTIVE',
            'created_by' => $request->user()->email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Partenaire créé avec succès',
            'data' => $partner
        ], 201);
    }

    /**
     * Display the specified resource (par ID ou par slug).
     */
    public function show(string $id)
    {
        $partner = Partner::findByIdOrSlugOrFail($id)->load('products');

        return response()->json([
            'success' => true,
            'message' => 'Partenaire récupéré avec succès',
            'data' => $partner
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $partner = Partner::findByIdOrSlugOrFail($id);

        $request->validate([
            'label_partners' => 'sometimes|required|string|max:250',
            'state' => 'sometimes|nullable|string|max:50',
            'image' => 'sometimes|nullable|image|max:4096',
        ]);

        $imagePath = $partner->getRawOriginal('image');

        if ($request->hasFile('image')) {
            if ($imagePath) {
                \Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('partners', 'public');
        }

        $partner->update([
            'label_partners' => $request->label_partners ?? $partner->label_partners,
            'image' => $imagePath,
            'state' => $request->state ?? $partner->state,
            'updated_by' => $request->user()->email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Partenaire mis à jour avec succès',
            'data' => $partner
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $partner = Partner::findByIdOrSlugOrFail($id);

        $partner->update([
            'deleted_by' => $request->user()->email,
        ]);

        $partner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Partenaire supprimé avec succès'
        ]);
    }
}