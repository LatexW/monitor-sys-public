<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        $items = $user->items()->latest()->paginate(10);
        $stats = [
            'total' => $user->items()->count(),
            'with_files' => $user->items()->whereNotNull('file_path')->count(),
            'without_files' => $user->items()->whereNull('file_path')->count(),
            'last_added_at' => optional($user->items()->latest()->first()?->created_at),
        ];
        return view('dashboard', [
            'items' => $items,
            'stats' => $stats,
        ]);
    }

    public function create(): View
    {
        return view('items.create');
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validated();

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('items', 'public');
            $data['file_path'] = $path;
            $data['original_filename'] = $request->file('file')->getClientOriginalName();
            $data['file_size'] = $request->file('file')->getSize();
        }

        $user->items()->create($data);

        return back()->with('status', 'Item created');
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $this->authorizeItem($item);
        $data = $request->validated();

        if ($request->hasFile('file')) {
            if ($item->file_path) {
                Storage::disk('public')->delete($item->file_path);
            }
            $path = $request->file('file')->store('items', 'public');
            $data['file_path'] = $path;
            $data['original_filename'] = $request->file('file')->getClientOriginalName();
            $data['file_size'] = $request->file('file')->getSize();
        }

        $item->update($data);
        return redirect()->route('dashboard')->with('status', 'Item updated');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $this->authorizeItem($item);
        if ($item->file_path) {
            Storage::disk('public')->delete($item->file_path);
        }
        $item->delete();
        return redirect()->route('dashboard')->with('status', 'Item deleted');
    }

    public function edit(Item $item): View
    {
        $this->authorizeItem($item);
        return view('items.edit', compact('item'));
    }

    protected function authorizeItem(Item $item): void
    {
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }
    }
}


