<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlaylistController extends Controller
{
    // ============================
    // AUTO CONVERT YOUTUBE → EMBED
    // ============================
    private function convertToEmbed($url)
    {
        // Format: https://www.youtube.com/watch?v=XXXX
        if (preg_match('/watch\?v=([a-zA-Z0-9_-]+)/', $url, $match)) {
            return "https://www.youtube.com/embed/" . $match[1];
        }

        // Format: https://youtu.be/XXXX
        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $match)) {
            return "https://www.youtube.com/embed/" . $match[1];
        }

        // Kalau sudah format embed
        if (str_contains($url, "/embed/")) {
            return $url;
        }

        // Format lain → balikkan apa adanya
        return $url;
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string',
            'type' => 'required|in:learning,music',
        ]);

        // Auto convert sebelum disimpan
        $finalUrl = $this->convertToEmbed($request->url);

        Playlist::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'url' => $finalUrl,
            'type' => $request->type,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Saved.');
    }

    public function update(Request $request, Playlist $playlist)
    {
        abort_if($playlist->user_id !== Auth::id(), 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string',
            'type' => 'required|in:learning,music',
        ]);

        // Auto convert saat update juga
        $finalUrl = $this->convertToEmbed($request->url);

        $playlist->update([
            'title' => $request->title,
            'url' => $finalUrl,
            'type' => $request->type,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Updated.');
    }

    public function destroy(Playlist $playlist)
    {
        abort_if($playlist->user_id !== Auth::id(), 403);
        $playlist->delete();
        return back()->with('success', 'Removed.');
    }
}
