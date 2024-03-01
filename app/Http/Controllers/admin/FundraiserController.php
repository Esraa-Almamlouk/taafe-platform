<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FundraiserRequest;
use App\Models\Fundraiser;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FundraiserController extends Controller
{
    public function index(): View
    {
        $fundraisers = Fundraiser::all();
        return view('admin.fundraisers.index', compact('fundraisers'));
    }

    public function create(): View
    {
        $patients = Patient::all();
        return view('admin.fundraisers.create', compact('patients'));
    }

    public function store(FundraiserRequest $request): RedirectResponse
    {
        $fundraiser = Fundraiser::create($request->validated());
        return redirect()->route('admin.fundraisers.index');
    }

    public function show(Fundraiser $fundraiser): View
    {
        return view('admin.fundraisers.show', compact('fundraiser'));
    }

    public function edit(Fundraiser $fundraiser)
    {
        $patients = Patient::all();
        return view('admin.fundraisers.edit', compact('fundraiser', 'patients'));
    }

    public function update(FundraiserRequest $request, Fundraiser $fundraiser)
    {
        $fundraiser->update($request->validated());
        return redirect()->route('admin.fundraisers.show', $fundraiser);
    }

    public function destroy(Fundraiser $fundraiser)
    {
        $fundraiser->delete();
        return redirect()->route('admin.fundraisers.index');
    }
}
