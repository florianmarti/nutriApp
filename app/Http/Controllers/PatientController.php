<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\File;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StorePatientRequest;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $patients = $user->patients;
        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePatientRequest $request)
    {
        $validatedData = $request->validated();
        $fileData = null;

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $filePath = $request->file('file')->store('patients', 'public');

            $fileData = [
                'file_path' => $filePath,
                'file_name' => $request->file('file')->getClientOriginalName(),
                'mime_type' => $request->file('file')->getMimeType(),
            ];
        }

        unset($validatedData['file']);
        $validatedData['user_id'] = Auth::id();

        $patient = Patient::create($validatedData);

        if ($fileData) {
            $patient->files()->create($fileData);
        }

        return redirect()->route('patients.index')->with('success', 'Paciente y archivo creados correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        if (Auth::id() !== $patient->user_id) {
            abort(403, 'Acceso no autorizado.');
        }

        return view('patients.show', compact('patient'));
    }

    // Los métodos edit, update y destroy han sido eliminados para cumplir con los requisitos del bid.
}
