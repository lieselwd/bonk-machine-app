<div>
    <div class="container mx-auto px-4 my-10">
        <h2 class="text-2xl">Bonk machine</h2>
        <div class="my-10">
            <div class="fieldset">
                <legend class="fieldset-legend">Up API key</legend>
                <div class="join">
                    <input wire:model.blur="upApiKey" class="input w-full" placeholder="Enter Up API key..." type="text">
                    <button wire:click="testUpApiKey" class="btn btn-primary join-item">Test</button>
                </div>
                <p class="fieldset-label">Obtain your API key<a class="link link-primary" href="#">here.</a></p>
            </div>
            <div class="mt-4">
                @if ($testSuccessful)
                @else
                    <div class="bg-base-200 flex flex-col justify-center items-center w-full h-36">
                        <p class="text-xl italic">Please test Up API key before continuing.</p>
                    </div>
                @endif
            </div>
            <div class="data-loading:hidden mt-10">
                <fieldset class="fieldset bg-base-300 border-base-300 rounded-box w-full border p-4">
                    <legend class="fieldeset-legend">Options</legend>
                    <div class="flex flex-row grow space-x-4 w">
                        <div class="w-22">
                            <label for="" class="label">Items per page</label>
                            <input type="number" wire:model="itemsPerPage" class="input">
                        </div>
                        <div class="w-48">
                            <label for="" class="label">Items since</label>
                            <input type="datetime-local" wire:model="itemsSince" class="input">
                        </div>
                        <div class="w-48">
                            <label for="" class="label">Items until</label>
                            <input type="datetime-local" wire:model="itemsUntil" class="input">
                        </div>
                        <div class="">
                            <label for="" class="label">Account UUID</label>
                            <input type="text" wire:model="accountUuid" class="input">
                        </div>
                    </div>
                </fieldset>
                <div class="flex flex-row space-x-3 mt-4">
                    <button wire:click="transactionsInAccount" class="btn btn-primary">Transactions in account</button>
                </div>
            </div>
            <!-- Loading -->
            <div class="not-data-loading:hidden">
                <div class="flex flex-row space-x-3 items-center justify-center mt-10">
                    <span class="loading loading-spinner loading-xl"></span>
                    <span>Loading ...</span>
                </div>
            </div>
        </div>
    </div>
</div>
