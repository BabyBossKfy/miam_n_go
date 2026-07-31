<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Liste publique des avis publiés.
     * Filtre optionnel : partner_id.
     */
    public function index(Request $request)
    {
        $query = Review::with('customer', 'partner')
            ->where('status', 'PUBLISHED');

        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Liste des avis récupérée avec succès',
            'data' => $query->latest('created_at')->get(),
        ]);
    }

    /**
     * Création d'un avis.
     * Réservé aux clients authentifiés (CUSTOMER).
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié.',
            ], 401);
        }

        if ($user->role !== 'CUSTOMER') {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé. Seul un client peut laisser un avis.',
            ], 403);
        }

        $customer = Customer::where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'partner_id' => 'sometimes|nullable|exists:partners,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'sometimes|nullable|string|max:2000',
        ]);

        $review = Review::create([
            'customer_id' => $customer->id,
            'partner_id' => $request->partner_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 'PUBLISHED',
            'state' => 'ACTIVE',
            'created_by' => $user->email,
        ]);

        $review->load('customer', 'partner');

        return response()->json([
            'success' => true,
            'message' => 'Avis publié avec succès',
            'data' => $review,
        ], 201);
    }

    /**
     * Voir un avis spécifique.
     */
    public function show(string $id)
    {
        $review = Review::with('customer', 'partner')->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Avis récupéré avec succès',
            'data' => $review,
        ]);
    }

    /**
     * Mise à jour d'un avis.
     * ADMIN peut tout modifier (ex: modération via status).
     * CUSTOMER peut modifier uniquement son propre avis.
     */
    public function update(Request $request, string $id)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié.',
            ], 401);
        }

        $review = Review::findOrFail($id);

        if ($user->role === 'ADMIN') {
            $request->validate([
                'rating' => 'sometimes|required|integer|min:1|max:5',
                'comment' => 'sometimes|nullable|string|max:2000',
                'status' => 'sometimes|required|string|max:50',
                'state' => 'sometimes|nullable|string|max:50',
            ]);
        } elseif ($user->role === 'CUSTOMER') {
            $customer = Customer::where('user_id', $user->id)->firstOrFail();

            if ((int) $review->customer_id !== (int) $customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Vous ne pouvez modifier que votre propre avis.',
                ], 403);
            }

            $request->validate([
                'rating' => 'sometimes|required|integer|min:1|max:5',
                'comment' => 'sometimes|nullable|string|max:2000',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé.',
            ], 403);
        }

        $review->update([
            'rating' => $request->rating ?? $review->rating,
            'comment' => $request->has('comment') ? $request->comment : $review->comment,
            'status' => $request->status ?? $review->status,
            'state' => $request->state ?? $review->state,
            'updated_by' => $user->email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Avis mis à jour avec succès',
            'data' => $review,
        ]);
    }

    /**
     * Suppression logique d'un avis.
     * ADMIN peut supprimer tout avis.
     * CUSTOMER peut supprimer uniquement son propre avis.
     */
    public function destroy(Request $request, string $id)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié.',
            ], 401);
        }

        $review = Review::findOrFail($id);

        if ($user->role === 'CUSTOMER') {
            $customer = Customer::where('user_id', $user->id)->firstOrFail();

            if ((int) $review->customer_id !== (int) $customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Vous ne pouvez supprimer que votre propre avis.',
                ], 403);
            }
        } elseif ($user->role !== 'ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé.',
            ], 403);
        }

        $review->update([
            'deleted_by' => $user->email,
        ]);

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Avis supprimé avec succès',
        ]);
    }
}
