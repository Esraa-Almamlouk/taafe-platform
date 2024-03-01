<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Fundraiser;
use Illuminate\Http\Request;

class FundraiserController extends Controller
{
    public function index()
    {
        $fundraisers = Fundraiser::all();
        return view('user.fundraisers.index', compact('fundraisers'));
    }
    public function show(Fundraiser $fundraiser)
    {
        return view('user.fundraisers.show', compact('fundraiser'));
    }

}
