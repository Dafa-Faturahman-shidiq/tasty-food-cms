<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Resources\ContactResource;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $contacts = Contact::latest()->when($request->boolean('unread'),
            fn ($query) => $query->where('is_read', false)
        )->paginate(10);

        return ContactResource::collection($contacts)->additional([
            'success' => true,
            'message' => 'Berhasil Mengambil Data Pesan.'
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        return (new ContactResource($contact))->additional([
            'success' => true,
            'message' => 'Berhasil Menampilkan data Pesan'
        ]);
    }

    public function markRead (Contact $contact)
    {
        $contact->update(['is_read' => true]);

        return (new ContactResource($contact))->additional([
            'success' => true,
            'message' => 'Berhasil Membaca Pesan'
        ]);
    }

    public function unreadCount()
    {
        $count = Contact::where('is_read', false)->count();

        return response()->json([
            'success' => true,
            'data' => ['unread_count' => $count]
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil Menghapus Pesan'
        ]);
    }
}
