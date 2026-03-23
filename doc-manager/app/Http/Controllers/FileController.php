<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FileController extends Controller
{
	public function showDocs(Request $request)
	{
        $documents = Document::with('user')->get()->map(function ($doc) {
            return [
                'id' => $doc->id,
                'owner_name' => $doc->user ? ($doc->user->username ?? $doc->user->name) : '',
                'title' => $doc->title,
                'description' => $doc->description,
                'path' => $doc->path,
                'created_at' => $doc->created_at,
                'updated_at' => $doc->updated_at,
            ];
        })->values();

        return Inertia::render("Documents", [
            'documents' => $documents
        ]);
	}
}
