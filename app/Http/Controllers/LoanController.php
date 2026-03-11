<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Helper pour formater toutes les réponses JSON selon la consigne.
     */
    private function sendResponse($message, $data = null, $status = 200)
    {
        return response()->json([
            'message' => $message,
            'data'    => $data
        ], $status);
    }

    // GET /api/loans - Lister tous les emprunts
    public function index()
    {
        $loans = Loan::all();
        return $this->sendResponse('Liste des emprunts récupérée avec succès.', $loans, 200);
    }

    // POST /api/loans - Enregistrer un nouvel emprunt
    public function store(Request $request)
    {
        // Validation des données en entrée
        $validatedData = $request->validate([
            'borrower_name'  => 'required|string|max:255',
            'borrower_email' => 'required|email|max:255',
            'book_title'     => 'required|string|max:255',
            'borrowed_at'    => 'nullable|date',
            'due_date'       => 'nullable|date',
        ]);

        $loan = Loan::create($validatedData);

        return $this->sendResponse('Emprunt créé avec succès.', $loan, 201);
    }

    // GET /api/loans/{id} - Afficher un emprunt spécifique
    public function show($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return $this->sendResponse('Emprunt introuvable.', null, 404);
        }

        return $this->sendResponse('Détails de l\'emprunt récupérés.', $loan, 200);
    }

    // PUT /api/loans/{id} - Modifier les infos d'un emprunt
    public function update(Request $request, $id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return $this->sendResponse('Emprunt introuvable.', null, 404);
        }

        // Validation avec 'sometimes' pour ne valider que les champs présents dans la requête
        $validatedData = $request->validate([
            'borrower_name'  => 'sometimes|required|string|max:255',
            'borrower_email' => 'sometimes|required|email|max:255',
            'book_title'     => 'sometimes|required|string|max:255',
            'borrowed_at'    => 'sometimes|date',
            'due_date'       => 'sometimes|date',
            'status'         => 'sometimes|in:active,returned,overdue'
        ]);

        $loan->update($validatedData);

        return $this->sendResponse('Emprunt mis à jour avec succès.', $loan, 200);
    }

    // PATCH /api/loans/{id}/return - Marquer un emprunt comme rendu
    public function returnLoan($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return $this->sendResponse('Emprunt introuvable.', null, 404);
        }

        $loan->update([
            'returned' => true,
            'status'   => 'returned'
        ]);

        return $this->sendResponse('Emprunt marqué comme rendu.', $loan, 200);
    }

    // DELETE /api/loans/{id} - Supprimer un emprunt
    public function destroy($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return $this->sendResponse('Emprunt introuvable.', null, 404);
        }

        $loan->delete();

        return response()->json([
            'message' => 'Emprunt supprimé avec succès.',
            'data'    => null
        ], 204);
    }
}
