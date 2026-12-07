<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContentBlockRequest;
use App\Http\Requests\UpdateContentBlockRequest;
use App\Models\ContentBlock;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentBlockController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(ContentBlock::class, 'content_block');
    }

    public function index(): View
    {
        $contentBlocks = ContentBlock::query()
            ->when(request('search'), fn ($query, $search) => $query->where(fn ($q) => $q
                ->where('key', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%")))
            ->orderBy(...$this->resolveSort(['key', 'title'], 'key', 'asc'))
            ->paginate(15)
            ->withQueryString();

        return view('content-blocks.index', compact('contentBlocks'));
    }

    public function create(): View
    {
        return view('content-blocks.create');
    }

    public function store(StoreContentBlockRequest $request): RedirectResponse
    {
        ContentBlock::create($request->validated());

        return redirect()->route('admin.content-blocks.index')->with('success', 'Content block created.');
    }

    public function show(ContentBlock $content_block): View
    {
        return view('content-blocks.show', ['contentBlock' => $content_block]);
    }

    public function edit(ContentBlock $content_block): View
    {
        return view('content-blocks.edit', ['contentBlock' => $content_block]);
    }

    public function update(UpdateContentBlockRequest $request, ContentBlock $content_block): RedirectResponse
    {
        $content_block->update($request->validated());

        return redirect()->route('admin.content-blocks.index')->with('success', 'Content block updated.');
    }

    public function destroy(ContentBlock $content_block): RedirectResponse
    {
        $content_block->delete();

        return redirect()->route('admin.content-blocks.index')->with('success', 'Content block deleted.');
    }
}
