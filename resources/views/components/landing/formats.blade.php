@php
    $rows = [
        ['sessions.payload', '<code>serialize()</code>', 'JSON'],
        ['failed_jobs', '<code>exception</code> column', '<code>error</code> column'],
        ['migrations', 'writes to a table named <code>migrations</code>', 'also writes to a table named <code>migrations</code>'],
    ];
@endphp

<section aria-labelledby="formats-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-16 sm:px-8 sm:py-24 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-3">The problem</x-landing.label>

        <div class="col-span-12 lg:col-span-9">
            <h2 id="formats-title" class="headline-2">Same table names. <span class="tone">Different formats.</span></h2>

            <div class="mt-12">
                <table class="w-full border-collapse text-left text-[15px] max-sm:block">
                    <thead class="max-sm:sr-only">
                        <tr class="border-y border-ink font-mono text-[11px] text-grey-500">
                            <th scope="col" class="w-[30%] py-2.5 pr-4 font-normal">Thing</th>
                            <th scope="col" class="w-[35%] py-2.5 pr-4 font-normal">PHP Laravel</th>
                            <th scope="col" class="w-[35%] py-2.5 font-normal">Laravel for Rust</th>
                        </tr>
                    </thead>
                    <tbody class="max-sm:block max-sm:border-t max-sm:border-ink [&_code]:font-mono [&_code]:text-[13px] [&_code]:text-ink">
                        @foreach ($rows as [$thing, $php, $rust])
                            <tr class="border-b border-hairline align-top max-sm:grid max-sm:gap-1 max-sm:py-4">
                                <th scope="row" class="py-4 pr-4 font-mono text-[13px] font-normal text-ink max-sm:p-0 max-sm:pb-1">{{ $thing }}</th>
                                <td data-label="PHP Laravel" class="py-4 pr-4 leading-6 text-grey-600 max-sm:flex max-sm:p-0 max-sm:before:mr-2 max-sm:before:w-[7.5rem] max-sm:before:shrink-0 max-sm:before:font-mono max-sm:before:text-[11px] max-sm:before:text-grey-500 max-sm:before:content-[attr(data-label)]"><span>{!! $php !!}</span></td>
                                <td data-label="Laravel for Rust" class="py-4 leading-6 text-grey-600 max-sm:flex max-sm:p-0 max-sm:before:mr-2 max-sm:before:w-[7.5rem] max-sm:before:shrink-0 max-sm:before:font-mono max-sm:before:text-[11px] max-sm:before:text-grey-500 max-sm:before:content-[attr(data-label)]"><span>{!! $rust !!}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-6 max-w-[36rem] text-base leading-7 text-ink">
                Pointing both apps at the same database looks like it works. It doesn't. <span class="text-grey-600">That's what Oxidize is for.</span>
            </p>
        </div>
    </div>
</section>
