<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::orderBy('sort_order')->paginate(20);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial]);
    }

    public function store(Request $request): RedirectResponse
    {
        $testimonial = Testimonial::create($this->validatedData($request));

        return redirect()->route('admin.testimonials.index')->with('success', "Testimonial from {$testimonial->customer_name} created.");
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($this->validatedData($request, $testimonial));

        return redirect()->route('admin.testimonials.index')->with('success', "Testimonial from {$testimonial->customer_name} updated.");
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $name = $testimonial->customer_name;
        $testimonial->delete();

        return back()->with('success', "Testimonial from {$name} removed.");
    }

    private function validatedData(Request $request, ?Testimonial $testimonial = null): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max' => 120],
            'customer_role' => ['nullable', 'string', 'max' => 200],
            'message' => ['required', 'string', 'max' => 5000],
            'rating' => ['nullable', 'integer', 'between' => 1, 5],
            'avatar_url' => ['nullable', 'string', 'max' => 1000],
            'sort_order' => ['integer', 'min' => 0],
        ]) + [
            'rating' => $request->integer('rating', 5),
            'sort_order' => $request->integer('sort_order', 0),
        ];
    }
}
