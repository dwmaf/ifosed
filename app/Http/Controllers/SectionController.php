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
            'type' => 'required|in:text,image,h2,h3,h4',
            'content' => 'nullable',
            'image' => 'nullable|image|max:10240', // 10MB max
            'before_id' => 'nullable|exists:sections,id'
        ]);

        if ($request->filled('before_id')) {
            $beforeSection = Section::find($request->before_id);
            $orderIndex = $beforeSection->order_index;
            // Shift all sections after this one
            Section::where('chapter_id', $valid['chapter_id'])
                ->where('order_index', '>=', $orderIndex)
                ->increment('order_index');
        } else {
            $latest = Section::where('chapter_id', $valid['chapter_id'])->max('order_index');
            $orderIndex = ($latest ?? 0) + 1;
        }

        $content = $valid['content'] ?? '';

        if ($valid['type'] === 'image' && $request->hasFile('image')) {
            $path = $request->file('image')->store('sections', 'public');
            $content = $path;
        }

        Section::create([
            'chapter_id' => $valid['chapter_id'],
            'type' => $valid['type'],
            'content' => $content,
            'order_index' => $orderIndex
        ]);

        return back();
    }

    public function update(Request $request, Section $section)
    {
        $valid = $request->validate([
            'content' => 'nullable',
            'image' => 'nullable|image|max:10240',
            'metadata' => 'nullable|array'
        ]);

        if ($section->type === 'image' && $request->hasFile('image')) {
            if ($section->content) {
                Storage::disk('public')->delete($section->content);
            }
            $section->content = $request->file('image')->store('sections', 'public');
        } else {
            // Works for text and headings
            $section->content = $valid['content'] ?? '';
        }

        if ($request->has('metadata')) {
            $section->metadata = array_merge($section->metadata ?? [], $valid['metadata']);
        }

        $section->save();

        return back();
    }

    public function destroy(Section $section)
    {
        if ($section->type === 'image' && $section->content) {
            Storage::disk('public')->delete($section->content);
        }
        $section->delete();
        return back();
    }
}
