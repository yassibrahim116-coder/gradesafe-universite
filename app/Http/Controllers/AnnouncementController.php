<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $items = Announcement::visibleTo($request->user())->with('author')
            ->orderByDesc('pinned')->latest()->paginate(10);

        return view('announcements.index', compact('items'));
    }

    public function create()
    {
        return view('announcements.form', ['item' => new Announcement(['audience' => 'tous'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['author_id'] = $request->user()->id;
        Announcement::create($data);

        return redirect()->route('announcements.index')->with('success', 'Annonce publiée.');
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.form', ['item' => $announcement]);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($this->validated($request));

        return redirect()->route('announcements.index')->with('success', 'Annonce modifiée.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Annonce supprimée.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'body' => ['required', 'string', 'max:5000'],
            'audience' => ['required', Rule::in(['tous', 'etudiant', 'enseignant'])],
        ]);
        $data['pinned'] = $request->boolean('pinned');

        return $data;
    }
}
