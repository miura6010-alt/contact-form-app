<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexContactRequest;
use App\Http\Requests\Api\V1\StoreContactRequest;
use App\Http\Requests\Api\V1\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexContactRequest $request)
    {
        $validated = $request->validated();

        $keyword = $validated['keyword'] ?? null;
        $gender = $validated['gender'] ?? null;
        $categoryId = $validated['category_id'] ?? null;
        $date = $validated['date'] ?? null;
        $perPage = $validated['per_page'] ?? 20;

        $query = Contact::with(['category', 'tags']);

        if (! empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                    ->orWhere('last_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");

            });

        }

        if (! empty($validated['gender'])) {

            $query->where('gender', $gender);

        }

        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }
        if (! empty($date)) {
            $query->whereDate('created_at', $date);
        }

        $contacts = $query->latest()->paginate($perPage)->withQueryString();

        return ContactResource::collection($contacts);

    }

    public function show(Contact $contact)
    {
        return new ContactResource($contact->load(['category', 'tags']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContactRequest $request)
    {

        $validated = $request->validated();

        $tagIds = $validated['tag_ids'] ?? [];

        unset($validated['tag_ids']); // Remove tag_ids from validated data before creating the contact

        $contact = DB::transaction(function () use ($validated, $tagIds) {
            $contact = Contact::create($validated);

            // Attach tags if any
            if (! empty($tagIds)) {
                $contact->tags()->attach($tagIds);
            }

            return $contact;
        });

        return new ContactResource($contact->load(['category', 'tags']));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $validated = $request->validated();

        $tagIds = $validated['tag_ids'] ?? [];

        unset($validated['tag_ids']); // Remove tag_ids from validated data before creating the contact

        DB::transaction(function () use ($validated, $tagIds, $contact) {
            $contact->update($validated);

            $contact->tags()->sync($tagIds);

        });

        return new ContactResource($contact->load(['category', 'tags']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return response()->json(null, 204);
    }
}
