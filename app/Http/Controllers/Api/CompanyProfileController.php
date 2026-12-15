<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyProfileResource;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    /**
     * Baca profil perusahaan (hanya ada satu baris).
     */
    public function show()
    {
        $profile = CompanyProfile::firstOrFail();

        return (new CompanyProfileResource($profile))->additional([
            'success' => true,
            'message' => 'Berhasil mengambil profil perusahaan.',
        ]);
    }

    /**
     * Ubah profil perusahaan.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'about_text'   => 'required|string',
            'vision'       => 'required|string',
            'mission'      => 'required|string',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|string|max:50',
            'address'      => 'required|string|max:255',
            'maps_url'     => 'nullable|url',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url'  => 'nullable|url|max:255',
        ]);

        $profile = CompanyProfile::firstOrFail();
        $profile->update($validated);

        return (new CompanyProfileResource($profile))->additional([
            'success' => true,
            'message' => 'Berhasil memperbarui profil perusahaan.',
        ]);
    }
}