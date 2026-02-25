<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\UserDetail;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        $detail = $user->detail;

        return response()->json([
            'user' => $user,
            'detail' => $detail,
            'photo_url' => $detail && $detail->photo_path ? Storage::url($detail->photo_path) : null,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'postcode' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'id_type' => 'nullable|string|max:255',
            'id_number' => 'nullable|string|max:255',
        ]);

        $detail = $user->detail ?: new UserDetail(['user_id' => $user->id]);

        // handle photo upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $path = $file->store('profile_photos', 'public');

            // delete old file if exists
            if ($detail->photo_path && Storage::disk('public')->exists($detail->photo_path)) {
                Storage::disk('public')->delete($detail->photo_path);
            }

            $detail->photo_path = $path;
        }

        foreach ($data as $k => $v) {
            $detail->{$k} = $v;
        }

        $detail->save();

        return response()->json(['user' => $user, 'detail' => $detail, 'photo_url' => $detail->photo_path ? Storage::url($detail->photo_path) : null]);
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        // Revoke tokens
        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        // delete detail and its photo
        $detail = $user->detail;
        if ($detail) {
            if ($detail->photo_path && Storage::disk('public')->exists($detail->photo_path)) {
                Storage::disk('public')->delete($detail->photo_path);
            }
            $detail->delete();
        }

        $user->delete();

        return response()->json(null, 204);
    }
}
