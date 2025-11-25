<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProduktifController extends Controller
{
    public function index(Request $request)
    {
        $profile = [
            'name' => 'Faishal Muhammad Farhan',
            'npm' => '230631170135',
            'kelas' => 'IF - 5C',
            'mata_kuliah' => 'Framework Pemrograman Web ',
        ];

        // FILTER TASK
        $filter = $request->query('filter', 'all');

        $todoQuery = Todo::where('user_id', Auth::id());

        if ($filter === 'done') {
            $todoQuery->where('is_done', true);
        } elseif ($filter === 'undone') {
            $todoQuery->where('is_done', false);
        }

        $todo = $todoQuery->orderBy('is_done')->latest()->get();

        // FILTER PLAYLIST
        $ptype = $request->query('ptype', 'all');

        $playlistQuery = Playlist::where('user_id', Auth::id());

        if ($ptype === 'learning') {
            $playlistQuery->where('type', 'learning');
        } elseif ($ptype === 'music') {
            $playlistQuery->where('type', 'music');
        }

        $playlists = $playlistQuery->latest()->get();

        return view('dashboard', compact('profile', 'todo', 'playlists', 'filter', 'ptype'));
    }
}
