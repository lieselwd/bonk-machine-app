<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use function Pest\Laravel\withHeader;

class UpApiService
{
    private string $endpoint;
    private string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
        $this->endpoint = config('services.up.endpoint');
    }

    private function sendResult(\GuzzleHttp\Promise\PromiseInterface|\Illuminate\Http\Client\Promises\LazyPromise|\Illuminate\Http\Client\Response $response)
    {
        if ($response->successful()) {
            return $response;
        }
    }

    private function toPositiveFloat(string $value): float
    {
        return abs(floatval($value));
    }

    /**
     * @return \GuzzleHttp\Promise\PromiseInterface|\Illuminate\Http\Client\Promises\LazyPromise|\Illuminate\Http\Client\Response
     * @throws ConnectionException
     */
    public function ping()
    {
        $response = Http::withToken($this->token)->get($this->endpoint.'/util/ping');
        return $this->sendResult($response);
    }

    public function getTransactionsByAccount(string $id, int $transactionsPerPage = 10, $from, $to): Collection
    {
        $request = Http::withToken($this->token)->get($this->endpoint . '/accounts/' . $id . '/transactions', [
            'page[size]' => $transactionsPerPage,
            'filter[since]' => $from ? Carbon::make($from)->toRfc3339String() : null,
            'filter[until]' => $to ? Carbon::make($to)->toRfc3339String() : null,
        ]);

        $transactions = Collection::make();

        foreach ($request->json('data') as $transaction) {
            $amount = $this->toPositiveFloat($transaction['attributes']['amount']['value']);
            if ($transaction['attributes']['roundUp']) {
                $amount += $this->toPositiveFloat($transaction['attributes']['roundUp']['amount']['value']);
            }

            $transactions->add([
                'id' => $transaction['id'],
                'description' => $transaction['attributes']['description'],
                'date' => $transaction['attributes']['createdAt'],
                'amount' => $amount,
            ]);
        }

        return $transactions;
    }
}
