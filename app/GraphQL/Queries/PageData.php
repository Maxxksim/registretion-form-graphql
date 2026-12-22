<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Member;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Symfony\Component\Intl\Countries;

final readonly class PageData
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args, GraphQLContext $context): array
    {
        $request = $context->request();

        return [
            'initialCountry' => $this->initCountry($request),
            'countries' => Countries::getNames('en'),
            'memberData' => $request->session()->get('memberData'),
            'membersCount' => Member::membersCount(),
        ];
    }

    private function initCountry(Request $request): string
    {
        try {
            $country = Cache::remember(
                "initCountryFor:{$request->ip()}",
                now()->addDay(),
                fn () => Http::timeout(3)
                    ->get("https://ipapi.co/{$request->ip()}/json")
                    ->json('country_code')
            );
        } catch (ConnectionException) {
            $country = 'us';
        }

        return strtolower($country ?? 'us');
    }
}
