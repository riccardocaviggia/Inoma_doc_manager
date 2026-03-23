<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocRequest;
use App\Models\Category;
use App\Models\Document;
use App\Models\StarredDocs;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Spatie\Permission\Traits\HasRoles;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\File as HttpFile;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class DocController extends Controller
{
    public function numberOfDocuments()
    {
        $totalDocuments = Document::count();
        $userDocuments = Document::where('user_id', Auth::id())->count();
        $lastUploaded = Document::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->first();
        $lastModified = Document::where('user_id', Auth::id())
            ->orderBy('updated_at', 'desc')
            ->first();
        $totalUsers = User::count();
        return Inertia::render('Dashboard', [
            'totalDocuments' => $totalDocuments,
            'userDocuments' => $userDocuments,
            'totalUsers' => $totalUsers,
            'lastUploaded' => $lastUploaded,
            'lastModified' => $lastModified,
        ]);
    }
    public function showDocs()
    {
        $user = Auth::user();

        $search = request("search");

        $documentsQuery = Document::with(['user', 'category']);
        if (!$user->is_admin) {
            $documentsQuery->where('user_id', $user->id);
        }

        $documents = QueryBuilder::for($documentsQuery)
            ->allowedFilters(['category_id'])
            ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
            ->when(request('user'), fn($q) => $q->where('user_id', request('user')))
            ->when($search, fn($q) => $q->where('title', 'like', "%$search%"))
            ->paginate(10)
            ->through(function ($doc) use ($user) {
                $doc->is_starred = StarredDocs::where('user_id', $user->id)
                    ->where('document_id', $doc->id)
                    ->exists();
                return $doc;
            })

            ->appends(request()->query());

        $categories = Category::all(['id', 'name']);
        $users = User::all(['id', 'name']);

        return Inertia::render("Documents", [
            'documents' => $documents,
            'route_uri' => request()->route() ? request()->getUri() : null,
            'categories' => $categories,
            'selectedCategory' => request('category'),
            'users' => $users,
        ]);
    }

    public function showMyDocs()
    {
        $user = Auth::user();

        $documents = QueryBuilder::for(Document::with(['user', 'category']))
            ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
            ->when(request('user'), fn($q) => $q->where('user_id', request('user')))
            ->when(request('search'), fn($q) => $q->where('title', 'like', '%' . request('search') . '%'))
            ->where('user_id', $user->id)
            ->paginate(10)
            ->through(function ($doc) use ($user) {
                $doc->is_starred = StarredDocs::where('user_id', $user->id)
                    ->where('document_id', $doc->id)
                    ->exists();
                return $doc;
            });

        $categories = Category::all(['id', 'name']);
        $users = User::all(['id', 'name']);
        return Inertia::render("Documents", [
            'documents' => $documents,
            'route_uri' => request()->route() ? request()->getUri() : null,
            'categories' => $categories,
            'users' => $users,
        ]);
    }

    public function showStarredDocs()
    {
        $user = Auth::user();

        $documents = QueryBuilder::for(Document::with(['user', 'category'])
            ->whereIn('id', function ($query) use ($user) {
                $query->select('document_id')
                    ->from('starred_docs')
                    ->where('user_id', $user->id);
            }))
            ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
            ->when(request('user'), fn($q) => $q->where('user_id', request('user')))
            ->when(request('search'), fn($q) => $q->where('title', 'like', '%' . request('search') . '%'))
            ->paginate(10)
            ->through(function ($doc) use ($user) {
                $doc->is_starred = true;
                return $doc;
            });

        $categories = Category::all(['id', 'name']);
        $users = User::all(['id', 'name']);
        return Inertia::render("Documents", [
            'documents' => $documents,
            'route_uri' => request()->route() ? request()->getUri() : null,
            'categories' => $categories,
            'users' => $users,
        ]);
    }

    public function showTrash()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            $documents = QueryBuilder::for(Document::onlyTrashed()
                ->with(['user', 'category']))
                ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
                ->when(request('user'), fn($q) => $q->where('user_id', request('user')))
                ->when(request('search'), fn($q) => $q->where('title', 'like', '%' . request('search') . '%'))
                ->paginate(10)
                ->through(function ($doc) use ($user) {
                    $doc->is_starred = StarredDocs::where('user_id', $user->id)
                        ->where('document_id', $doc->id)
                        ->exists();
                    return $doc;
                })
                ->appends(request()->query());
        } else {
            $documents = QueryBuilder::for(Document::onlyTrashed()
                ->with(['user', 'category'])
                ->where('user_id', $user->id))
                ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
                ->when(request('search'), fn($q) => $q->where('title', 'like', '%' . request('search') . '%'))
                ->paginate(10)
                ->through(function ($doc) use ($user) {
                    $doc->is_starred = StarredDocs::where('user_id', $user->id)
                        ->where('document_id', $doc->id)
                        ->exists();
                    return $doc;
                })
                ->appends(request()->query());
        }
        $categories = Category::all(['id', 'name']);
        $users = User::all(['id', 'name']);
        return Inertia::render("Documents", [
            'documents' => $documents,
            'route_uri' => request()->route() ? request()->getUri() : null,
            'categories' => $categories,
            'users' => $users,
        ]);
    }

    public function emptyTrash(Request $request)
    {
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);
        $documentIds = $validated['document_ids'];

        foreach ($documentIds as $docId) {
            $document = Document::onlyTrashed()->find($docId);
            if ($document) {
                $document->forceDelete();
            }
        }

        return redirect()->back();
    }

    public function restoreDocuments(Request $request)
    {
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);
        $documentIds = $validated['document_ids'];

        foreach ($documentIds as $docId) {
            $document = Document::onlyTrashed()->find($docId);
            if ($document) {
                $document->restore();
            }
        }

        return redirect()->back();
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->hasRole('admin')) {
            $validated = $request->validate([
                'receiver' => 'required|string|exists:users,name',
                'description' => 'required|string|max:255',
                'category' => 'required|integer|exists:categories,id',
                'docs' => 'required|array',
                'docs.*' => 'required|file|max:10240',
            ]);
            $receiver = User::where('name', $validated['receiver'])->first();
        } else {
            $validated = $request->validate([
                'category' => 'required|integer|exists:categories,id',
                'description' => 'required|string|max:255',
                'docs' => 'required|array',
                'docs.*' => 'required|file|max:10240',
            ]);
            $receiver = $user;
        }
        $category = Category::find($validated['category']);

        $uploadedDocs = [];
        $docs = $request->file('docs');
        if (!$docs) {
            return back()->withErrors(['docs' => 'No files uploaded.']);
        }

        $errors = [];
        foreach ($docs as $doc) {
            $exists = Document::withTrashed()
                ->where('user_id', $receiver->id)
                ->where('title', $doc->getClientOriginalName())
                ->exists();
            if ($exists) {
                $errors[] =  $receiver->name . " already has a document named '" . $doc->getClientOriginalName() . "'.";
                continue;
            }
            $path = $doc->store('documents/' . $receiver->id);
            $created = Document::create([
                'user_id' => $receiver->id,
                'title' => $doc->getClientOriginalName(),
                'description' => $validated['description'],
                'category_id' => $category->id,
                'path' => $path,
            ]);
            $uploadedDocs[] = $created;
        }
        if ($errors) {
            return back()->withErrors(['docs' => implode(' ', $errors)]);
        }

        return redirect()->back()->with('success', 'Upload successfully completed.');
    }

    public function addToFavourites(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);
        $documentIds = $validated['document_ids'];

        foreach ($documentIds as $docId) {
            $document = Document::find($docId);
            if ($document && $document->user_id === $user->id) {
                StarredDocs::create([
                    'document_id' => $docId,
                    'user_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                return redirect()->back()->withErrors(['document_ids' => 'You can only star your own documents.']);
            }
        }

        return redirect()->back();
    }

    public function removeFromFavourites(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);
        $documentIds = $validated['document_ids'];

        foreach ($documentIds as $docId) {
            $document = Document::find($docId);
            if ($document && $document->user_id === $user->id) {
                StarredDocs::where('document_id', $docId)
                    ->where('user_id', $user->id)
                    ->delete();
            }
        }

        return redirect()->back();
    }

    public function deleteDocuments(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);
        $documentIds = $validated['document_ids'];

        foreach ($documentIds as $docId) {
            $document = Document::find($docId);
            if ($document) {
                $document->delete();
            }
        }
        return redirect()->back();
    }

    public function modifyDocument(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'document_id' => 'required|integer|exists:documents,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'category' => 'required|integer|exists:categories,id',
        ]);
        $docId = $validated['document_id'];
        $newTitle = $validated['title'];
        $newDescription = $validated['description'];
        $newCategoryId = $validated['category'];

        $document = Document::find($docId);
        if ($document) {
            $exists = Document::withTrashed()
                ->where('user_id', $document->user_id)
                ->where('title', $newTitle)
                ->where('id', '!=', $docId)
                ->exists();
            if ($exists) {
                return back()->withErrors(['title' => 'You already have a document with this title.']);
            }
            $document->title = $newTitle;
            $document->description = $newDescription;
            $document->category_id = $newCategoryId;
            $document->save();
            return redirect()->back()->with('success', 'Document updated successfully.');
        } else {
            return redirect()->back()->withErrors(['document_id' => 'Document not found or access denied.']);
        }
    }

    public function download(Request $request)
    {
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);

        $documents = Document::whereIn('id', $validated['document_ids'])->get();

        if ($documents->isEmpty()) {
            return response()->json(['error' => 'No documents found.'], 404);
        }

        if ($documents->count() === 1) {
            $doc = $documents->first();
            $path = Storage::disk('local')->path($doc->path);

            if (!file_exists($path)) {
                return response()->json(['error' => 'File not found.'], 404);
            }

            return response()->download($path, $doc->title);
        }

        $zip = new ZipArchive();
        $zipName = 'documents_' . time() . '.zip';
        $zipDir = storage_path('app/tmp');
        $zipPath = $zipDir . '/' . $zipName;

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return response()->json(['error' => 'Could not create ZIP file.'], 500);
        }

        $added = false;
        foreach ($documents as $doc) {
            $filePath = Storage::disk('local')->path($doc->path);
            if (file_exists($filePath)) {
                $zip->addFile($filePath, $doc->title);
                $added = true;
            }
        }
        $zip->close();

        if (!$added) {
            if (file_exists($zipPath)) @unlink($zipPath);
            return response()->json(['error' => 'No valid files to add to ZIP.'], 404);
        }

        return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
    }



    public function createZip($documents): string
    {
        $zipPath = 'zip/' . Str::random() . '.zip';

        if (!Storage::exists(dirname($zipPath))) {
            Storage::makeDirectory(dirname($zipPath));
        }

        $zipFile = Storage::path($zipPath);
        $zip = new ZipArchive();

        if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $this->addDocsToZip($zip, $documents);
        }

        $zip->close();

        $publicName = basename($zipPath);
        $localFile = new HttpFile($zipFile);
        Storage::disk('public')->putFileAs('zip', $localFile, $publicName);

        return asset(Storage::url('zip/' . $publicName));
    }

    public function addDocsToZip($zip, $documents)
    {
        foreach ($documents as $doc) {
            if (Storage::exists($doc->path)) {
                $zip->addFile(Storage::path($doc->path), $doc->title);
            }
        }
    }
}
