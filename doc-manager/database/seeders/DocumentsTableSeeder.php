<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;

class DocumentsTableSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $docId = 1;
        foreach ($users as $user) {
            for ($i = 1; $i <= 4; $i++) {
                Document::create([
                    'id' => $docId++,
                    'user_id' => $user->id,
                    'title' => 'Document ' . $i . ' for ' . $user->name,
                    'description' => 'Sample content for document ' . $i . ' belonging to ' . $user->name,
                    'category_id' => rand(1, 6),
                    'path' => 'documents/' . $user->id . '/document_' . $i . '.pdf',
                ]);
            }
        }
    }
}
