<?php

namespace App\Services\Leads;

use App\Enums\ProductLeadStatus;
use App\Models\BrandProduct;
use App\Models\ProductLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateProductLeadService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, Request $request): ProductLead
    {
        return DB::transaction(function () use ($data, $request): ProductLead {
            $product = BrandProduct::query()
                ->published()
                ->where('slug', $data['product_slug'])
                ->sharedLock()
                ->first();

            if ($product === null) {
                throw ValidationException::withMessages([
                    'product_slug' => 'The selected product is unavailable.',
                ]);
            }

            return ProductLead::query()->create([
                'product_id' => $product->getKey(),
                'product_name_snapshot' => $product->name,
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'message' => $data['message'],
                'terms_accepted' => $data['terms_accepted'],
                'status' => ProductLeadStatus::New,
                'internal_notes' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $this->userAgent($request),
            ]);
        });
    }

    private function userAgent(Request $request): ?string
    {
        $userAgent = $request->userAgent();

        return $userAgent === null ? null : Str::substr($userAgent, 0, 1000);
    }
}
