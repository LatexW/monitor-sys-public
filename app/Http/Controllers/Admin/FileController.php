<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserFile;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function index(User $user)
    {
        $user->load(['files' => fn($q) => $q->latest()]);
        return view('admin.users.files.index', compact('user'));
    }

    public function store(Request $request, User $user, ActivityLogger $logger)
    {
        $maxMb = (int) Setting::get('max_file_upload_size_mb', 10);
        $allowed = Setting::get('allowed_file_types', ['jpg','jpeg','png','gif','pdf','doc','docx']);
        $mimes = implode(',', $allowed);

        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                'max:' . ($maxMb * 1024), // kilobytes
                'mimes:' . $mimes,
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'is_public' => ['nullable', 'boolean'],
            'file_category' => ['nullable', 'string', 'max:100'],
        ]);

        $uploaded = $validated['file'];
        $original = $uploaded->getClientOriginalName();
        $extension = $uploaded->getClientOriginalExtension();
        $storedName = Str::uuid()->toString() . '.' . $extension;
        $path = $uploaded->storeAs('user-files/' . $user->id, $storedName, 'public');

        $file = UserFile::create([
            'user_id' => $user->id,
            'original_filename' => $original,
            'stored_filename' => $storedName,
            'file_path' => $path,
            'file_type' => $uploaded->getClientMimeType(),
            'file_size' => $uploaded->getSize(),
            'file_category' => $validated['file_category'] ?? null,
            'is_public' => (bool) ($validated['is_public'] ?? false),
            'description' => $validated['description'] ?? null,
            'uploaded_via' => 'admin_panel',
        ]);

        // Log upload
        $logger->logUpload(auth()->user(), $file);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'File uploaded successfully.');
    }

    public function download(User $user, UserFile $file, ActivityLogger $logger): StreamedResponse
    {
        abort_unless($file->user_id === $user->id, 404);
        $logger->logDownload(auth()->user(), $file);
        return Storage::disk('public')->download($file->file_path, $file->original_filename);
    }

    public function destroy(User $user, UserFile $file)
    {
        abort_unless($file->user_id === $user->id, 404);
        $file->deleteFile();
        return redirect()->route('admin.users.show', $user)
            ->with('success', 'File deleted successfully.');
    }
}


