<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait DeletesPublicFiles
{
    /**
     * @param  iterable<int, mixed>  $paths
     */
    protected function deletePublicFiles(iterable $paths): void
    {
        $validPaths = collect($paths)
            ->filter(fn (mixed $path): bool => is_string($path) && filled($path))
            ->unique()
            ->values()
            ->all();

        if ($validPaths !== []) {
            Storage::disk('public')->delete($validPaths);
        }
    }
}
