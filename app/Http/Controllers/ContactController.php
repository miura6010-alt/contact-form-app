<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('contact.index', compact('categories', 'tags'));
    }

    public function confirm(StoreContactRequest $request)
    {

        $validated = $request->validated();

        $category = Category::find($validated['category_id']);

        $tags = Tag::whereIn('id', $validated['tag_ids'] ?? [])->get();

        return view('contact.confirm', compact('validated', 'category', 'tags'));
    }

    public function store(StoreContactRequest $request)
    {
        
        $validated = $request->validated();
        
        $tagIds = $validated['tag_ids'] ?? [];

        unset($validated['tag_ids']); // Remove tag_ids from validated data before creating the contact

        DB::transaction(function () use ($validated, $tagIds) {
            $contact = Contact::create($validated);

            // Attach tags if any
            if (!empty($tagIds)) {
                $contact->tags()->attach($tagIds);
            }
        });

        return redirect()->route('contacts.thanks');
    }

    public function thanks()
    {
        return view('contact.thanks');
    }

}
