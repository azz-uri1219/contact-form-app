<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Contact::query();

        if ($keyword = request('keyword')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                    ->orwhere('last_name', 'like', "%{$keyword}%")
                    ->orwhere('email', 'like', "%{$keyword}%");
            });
        }

        if (request('gender') && request('gender') != 0) {
            $query->where('gender', request('gender'));
        }

        if (request('category_id')) {
            $query->where('category_id', request('category_id'));
        }

        if (request('date')) {
            $query->whereDate('created_at', request('date'));
        }

        $contacts = $query->with(['category', 'tags'])
            ->paginate(7)
            ->appends(request()->query());

        $categories = Category::all();

        $tags = Tag::all();

        return view('admin.index', compact('contacts', 'categories', 'tags'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        $contact->load('category', 'tags');

        return view('admin.show', compact('contact'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('admin');
    }
}
