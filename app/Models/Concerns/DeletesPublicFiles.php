<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

trait DeletesPublicFiles
{
    /**
     * @param  iterable<int, mixed>  $paths
     */
    protected function deletePublicFilesAfterCommit(iterable $paths): void
    {
        $validPaths = collect($paths)
            ->filter(fn (mixed $path): bool => is_string($path) && filled($path))
            ->unique()
            ->values()
            ->all();

        if ($validPaths === []) {
            return;
        }

        DB::afterCommit(static function () use ($validPaths): void {
            Storage::disk('public')->delete($validPaths);
        });
    }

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
