<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
  public function index()
  {
    // dd(request('tag'));
    return view('listings.index', [
      'listing' => Listing::latest()->filter(request(['tag', 'search']))->paginate(4)
    ]);
  }


  public function show(Listing $listing)
  {
    return view('listings.show', [
      'listing' => $listing
    ]);
  }

  public function create()
  {
    return view('listings.create');
  }

  public function store(Request $request)
  {
    // dd($request->file('logo'));
    $formFields = $request->validate([
      'company' => ['required', Rule::unique('listing', 'company')],
      'title' => 'required',
      'location' => 'required',
      'email' => ['required', 'email'],
      'website' => 'required',
      'tags' => 'required',
      'description' => 'required',
    ]);

    if ($request->hasFile('logo')) {
      $formFields['logo'] = $request->file('logo')->store('logos', 'public');
    }

    //Adding ownership to new listing
    $formFields['user_id'] = auth()->id();

    Listing::create($formFields);

    return redirect('/')->with('message', 'Listing created successfully!');
  }

  public function edit(Listing $listing)
  {
    // dd($listing->title);
    return view('listings.edit', ['listing' => $listing]);
  }

  public function update(Request $request, Listing $listing)
  {
    //To make sure user cannot edit gigs that are not his
    if ($listing->user_id != auth()->id()) {
      abort(403, 'Unauthorized Action');
    }

    // dd($request->file('logo'));
    $formFields = $request->validate([
      'company' => ['required'],
      'title' => 'required',
      'location' => 'required',
      'email' => ['required', 'email'],
      'website' => 'required',
      'tags' => 'required',
      'description' => 'required',
    ]);

    if ($request->hasFile('logo')) {
      $formFields['logo'] = $request->file('logo')->store('logos', 'public');
    }
    $listing->update($formFields);

    return back()->with('message', 'Listing updated successfully!');
  }

  public function destroy(Listing $listing)
  {

    $listing->delete();

    return redirect('/')->with('message', 'Listing deleted successfully!');
  }

  public function manage()
  {
    return view('listings.manage', ['listing' => auth()->user()->listing()->get()]);
  }
}
