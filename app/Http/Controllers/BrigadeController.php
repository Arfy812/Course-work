<?php

namespace App\Http\Controllers;

use App\Models\Brigade;
use Illuminate\Http\Request;

class BrigadeController extends Controller
{
    public function index()
    {
        $brigades = Brigade::all();
        return view('dispatcher.brigades', compact('brigades'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'members' => 'required|array',
            'contacts' => 'required',
            'qualification' => 'required',
            'specialization' => 'required',
            'status' => 'required|in:free,busy,on_way,on_site',
            'location' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        $brigade = Brigade::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Бригада создана',
            'brigade' => $brigade
        ]);
    }

    public function update(Request $request, $id)
    {
        $brigade = Brigade::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'members' => 'required|array',
            'contacts' => 'required',
            'qualification' => 'required',
            'specialization' => 'required',
            'status' => 'required|in:free,busy,on_way,on_site',
            'location' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        $brigade->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Бригада обновлена',
            'brigade' => $brigade
        ]);
    }

    public function destroy($id)
    {
        $brigade = Brigade::findOrFail($id);
        $brigade->delete();

        return response()->json([
            'success' => true,
            'message' => 'Бригада удалена'
        ]);
    }

    public function updateLocation(Request $request, $id)
    {
        $brigade = Brigade::findOrFail($id);

        $request->validate([
            'location' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        $brigade->update([
            'location' => $request->location,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Местоположение обновлено'
        ]);
    }
}
