<?php

namespace App\Services\Leads;

use App\Enums\ContactInquiryStatus;
use App\Models\ContactInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CreateContactInquiryService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, Request $request): ContactInquiry
    {
        return ContactInquiry::query()->create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'message' => $data['message'],
            'terms_accepted' => $data['terms_accepted'],
            'status' => ContactInquiryStatus::New,
            'internal_notes' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $this->userAgent($request),
        ]);
    }

    private function userAgent(Request $request): ?string
    {
        $userAgent = $request->userAgent();

        return $userAgent === null ? null : Str::substr($userAgent, 0, 1000);
    }
}
