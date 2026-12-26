<?php

namespace App\Filament\Resources\JobApplications\Pages;

use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Services\Careers\JobApplicationResumeService;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EditJobApplication extends EditRecord
{
    protected static string $resource = JobApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadResume')
                ->label('Download Resume')
                ->icon('heroicon-o-arrow-down-tray')
                ->visible(fn (): bool => filled($this->getRecord()->resume_path))
                ->disabled(fn (): bool => ! app(JobApplicationResumeService::class)->isDownloadable($this->getRecord()))
                ->tooltip(fn (): ?string => app(JobApplicationResumeService::class)->isDownloadable($this->getRecord())
                    ? null
                    : 'The stored resume is unavailable or has an invalid private path.')
                ->action(fn (): StreamedResponse => app(JobApplicationResumeService::class)->download($this->getRecord())),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return Arr::only($data, [
            'status',
            'internal_notes',
        ]);
    }
}
