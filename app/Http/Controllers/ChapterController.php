<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Chapter;

class ChapterController extends Controller
{
    public function store(Request $request)
    {
        $valid = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required'
        ]);

        $latest = Chapter::where('project_id', $valid['project_id'])->max('order_index');

        Chapter::create([
            'project_id' => $valid['project_id'],
            'title' => $valid['title'],
            'order_index' => $latest + 1
        ]);

        return back();
    }

    public function update(Request $request, Chapter $chapter)
    {
        $valid = $request->validate([
            'title' => 'nullable',
            'content' => 'nullable'
        ]);

        $chapter->update($valid);

        return back();
    }
}
