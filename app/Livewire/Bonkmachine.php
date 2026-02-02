<?php

namespace App\Livewire;

use App\Services\UpApiService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Bonkmachine extends Component
{
    public string $upApiKey;
    public bool $testSuccessful = true;

    public int $itemsPerPage = 100;
    public $itemsSince;
    public $itemsUntil;
    public string $accountUuid = "ffcd1b96-2d88-4281-bd22-75b071c4107c";

    public function mount()
    {
        if (config('services.up.key') !== null) {
            $this->upApiKey = config('services.up.key');
        }
        $this->itemsSince = Carbon::createMidnightDate(2026, 01, 25, 'Australia/Adelaide')->toDateTime();
    }

    #[Layout('layouts::app')]
    public function render()
    {
        return view('livewire.bonkmachine');
    }

    public function testUpApiKey()
    {
        $api = new UpApiService($this->upApiKey);
        if ($api->ping()->successful()) {
            $this->testSuccessful = true;
        }
    }

    public function transactionsInAccount()
    {
        $api = new UpApiService($this->upApiKey);
        $transactions = $api->getTransactionsByAccount(
            id: $this->accountUuid,
            transactionsPerPage: $this->itemsPerPage,
            from: $this->itemsSince ?? null,
            to: $this->itemsUntil ?? null,
        );
        $transactions->storeExcel("tranasctions.xlsx");
    }
}
