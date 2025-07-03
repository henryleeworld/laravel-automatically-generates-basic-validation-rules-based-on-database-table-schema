<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertiesUpdateRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class PropertiesController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request): View
    {
        return view('properties.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertiesUpdateRequest $request): RedirectResponse
    {
        Property::updateOrCreate(['user_id' => auth()->id()], $request->validated());
        return Redirect::route('properties.edit')->with('status', 'properties-updated');
    }
}
