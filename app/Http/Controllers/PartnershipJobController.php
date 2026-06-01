<?php

namespace App\Http\Controllers;

use App\Models\PartnershipJob;
use Illuminate\Http\Request;

class PartnershipJobController extends Controller
{
    public function show(int $id)
    {
        $job = PartnershipJob::where('is_active', true)->findOrFail($id);
        return view('jobs.show', compact('job'));
    }
}
