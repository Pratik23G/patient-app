<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Role gates — enforced server-side, so hiding buttons in the view
     * is backed up by real protection (nurse can't edit via direct URL).
     * admin  = everything
     * doctor = view + add/edit (no delete)
     * nurse  = view only
     */
    public function __construct()
    {
        $this->middleware('role:admin|doctor')->only(['create', 'store', 'edit', 'update']);
        $this->middleware('role:admin')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     *
    //  * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     *
    //  * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'dob'               => 'required|date',
            'diagnosis'         => 'required|string',
            'assigned_doctor'   => 'required|string|max:255',
        ]);

        Patient::create($request->all());

        return redirect()->route('patients.index')
                         ->with('success', 'Patient added.');
    }

    /**
     * Display the specified resource.
     *
    //  * @param  \App\Models\Patient  $patient
    //  * @return \Illuminate\Http\Response
     */
    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     *
    //  * @param  \App\Models\Patient  $patient
    //  * @return \Illuminate\Http\Response
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @param  \App\Models\Patient  $patient
    //  * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'dob'               => 'required|date',
            'diagnosis'         => 'required|string',
            'assigned_doctor'   => 'required|string|max:255',
        ]);

        $patient->update($request->all());

        return redirect()->route('patients.index')
                         ->with('success', 'Patient updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
    //  * @param  \App\Models\Patient  $patient
    //  * @return \Illuminate\Http\Response
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')
                         ->with('success', 'Patient deleted.');
    }
}
