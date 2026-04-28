<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class IdentityVerificationController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        
        // ✅ This correctly points to resources/js/Pages/Verification/Upload.vue
        return Inertia::render('Verification/Upload', [
            'user' => $user
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_photo' => 'required|image|mimes:jpeg,png,jpg|max:5120', // Max 5MB
            'selfie_photo' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $user = Auth::user();

        // Save files to storage/app/public/verifications
        $idPath = $request->file('id_photo')->store('verifications/ids', 'public');
        $selfiePath = $request->file('selfie_photo')->store('verifications/selfies', 'public');

        // Create the array of documents
        $documents = [
            'id_photo' => $idPath,
            'selfie_photo' => $selfiePath
        ];

        // Update user database replacing the separated paths with the JSON array
        $user->update([
            'verification_documents' => $documents, // Note: Eloquent will automatically encode this because we set it as 'array' in the User model casts
            'verification_status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Your documents have been submitted for review.');
    }
}