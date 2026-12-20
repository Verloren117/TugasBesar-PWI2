<?php

namespace App\Http\Controllers;

use App\Models\BookPage;
use Illuminate\Http\Request;

class BookPageController extends Controller
{
    public function index()
    {
        $pages = BookPage::orderBy('id')->paginate(10);
        return view('pages.index', compact('pages'));
    }

    public function create()
    {
        return view('pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_number' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'marker_code' => 'nullable|string|max:50',
            'is_ar_ready' => 'nullable|boolean',
        ]);

        $validated['is_ar_ready'] = $request->boolean('is_ar_ready');

        BookPage::create($validated);

        return redirect()->route('pages.index')->with('success', 'Halaman komik berhasil ditambahkan.');
    }

    public function show(BookPage $page)
    {
        return view('pages.show', compact('page'));
    }

    public function edit(BookPage $page)
    {
        return view('pages.edit', compact('page'));
    }

    public function update(Request $request, BookPage $page)
    {
        $validated = $request->validate([
            'page_number' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'marker_code' => 'nullable|string|max:50',
            'is_ar_ready' => 'nullable|boolean',
        ]);

        $validated['is_ar_ready'] = $request->boolean('is_ar_ready');

        $page->update($validated);

        return redirect()->route('pages.index')->with('success', 'Halaman komik berhasil diperbarui.');
    }

    public function destroy(BookPage $page)
    {
        $page->delete();

        return redirect()->route('pages.index')->with('success', 'Halaman komik berhasil dihapus.');
    }
}