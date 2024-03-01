<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatientRequestsRequest;
use App\Models\PatientRequest;
use Illuminate\Http\Request;

class PatientRequestController extends Controller
{
    public function index()
    {
        $requests = PatientRequest::paginate();
        return view('admin.requests.index', compact('requests'));
        //dashboard
    }
    public function create()
    {
        return view('user.patient');
        //user from the website
    }
    public function store(PatientRequestsRequest $request)
    {
        $patientRequest = PatientRequest::create($request->validated());
        return redirect()->route('home')->with('success', true);

    }

    public function show(PatientRequest $patientRequest)
    {
        return view('admin.requests.show', compact('patientRequest'));
    }
}
