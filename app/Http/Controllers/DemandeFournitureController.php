<?php

namespace App\Http\Controllers;

use App\Http\Requests\FournitureRequest;
use App\Models\Fourniture;


class DemandeFournitureController extends Controller
{
    public function accueil()
    {
        $total = Fourniture::count();
        $urgentes = Fourniture::where('urgence', 'Urgent')->count();
        $parDepartement = Fourniture::selectRaw('departement, count(*) as total')
            ->groupBy('departement')
            ->pluck('total', 'departement');

        return view('welcome', compact('total', 'urgentes', 'parDepartement'));
    }
    public function ajouterFourniture()
    {
        return view('ajouterFourniture');
    }

    public function sauvegarder(FournitureRequest $request)
    {
        $fourniture1 = new Fourniture();

        $fourniture1->libelle_article = $request->input("libelle_article");
        $fourniture1->quantite = $request->input("quantite");
        $fourniture1->departement = $request->input("departement");
        $fourniture1->urgence = $request->input("urgence");

        $fourniture1->save();

        return redirect()->route('afficherFournitures')->with('succes', 'La demande a été ajoutée avec succès');
    }

    public function afficherFourniture()
    {
        $listeFournitures = Fourniture::all();

        return view('afficherFourniture', ['fournitures' => $listeFournitures]);
    }

    public function supprimerFourniture($id)
    {
        $fourniture = new Fourniture();
        $fourniture = Fourniture::find($id);
        $fourniture->delete();

        return redirect()->route('afficherFournitures')->with('succes', "La demande n°$id a été supprimée avec succès");
    }

    public function afficherModifierFourniture($id)
    {
        $fourniture = Fourniture::find($id);

        return view('modifierFourniture', ['fourniture' => $fourniture]);
    }

    public function modifierFourniture($id, FournitureRequest $request)
    {
        $fourniture = Fourniture::find($id);

        $fourniture->libelle_article = $request->input("libelle_article");
        $fourniture->quantite = $request->input("quantite");
        $fourniture->departement = $request->input("departement");
        $fourniture->urgence = $request->input("urgence");

        $fourniture->save();

        return redirect()->route('afficherFournitures')->with('succes', "La demande n°$id a été modifiée avec succès");
    }
}
