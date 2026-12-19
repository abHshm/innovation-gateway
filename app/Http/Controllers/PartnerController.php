<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        return view('partners.index', ['partners' => Partner::withCount('projects')->orderBy('name')->get()]);
    }

    public function create() { return view('partners.form', ['partner' => new Partner]); }

    public function store(Request $request)
    {
        Partner::create($this->validated($request));

        return redirect()->route('partners.index')->with('success', __('Partner added.'));
    }

    public function edit(Partner $partner) { return view('partners.form', compact('partner')); }

    public function update(Request $request, Partner $partner)
    {
        $partner->update($this->validated($request));

        return redirect()->route('partners.index')->with('success', __('Partner updated.'));
    }

    public function destroy(Partner $partner)
    {
        $partner->delete();

        return redirect()->route('partners.index')->with('success', __('Partner deleted.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:200',
            'type' => 'required|in:'.implode(',', Partner::TYPES),
            'contact_email' => 'nullable|email',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
    }
}
