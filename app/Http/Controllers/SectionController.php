<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Section;
use Illuminate\Support\Facades\Storage;

class SectionController extends Controller
{
    public function store(Request $request)
    {
        $valid = $request->validate([
            'chapter_id' => 'required|exists:chapters,id',
            'type' => 'required|in:text,image',
            'content' => 'nullable',
            'image' => 'nullable|image|max:10240' // 10MB max
        ]);

        $latest = Section::where('chapter_id', $valid['chapter_id'])->max('order_index');

        $content = $valid['content'] ?? '';

        if ($valid['type'] === 'image' && $request->hasFile('image')) {
            $path = $request->file('image')->store('sections', 'public');
            $content = $path;
        }

        Section::create([
            'chapter_id' => $valid['chapter_id'],
            'type' => $valid['type'],
            'content' => $content,
            'order_index' => $latest + 1
        ]);

        return back();
    }

    public function update(Request $request, Section $section)
    {
        $valid = $request->validate([
            'content' => 'nullable',
            'image' => 'nullable|image|max:10240'
        ]);

        if ($section->type === 'image' && $request->hasFile('image')) {
            if ($section->content) {
                Storage::disk('public')->delete($section->content);
            }
            $section->content = $request->file('image')->store('sections', 'public');
        } elseif ($section->type === 'text') {
            $section->content = $valid['content'] ?? '';
        }

        $section->save();

        return back();
    }
}
