@php
    $attachs = collect($data?->attachs ?? []);
@endphp
<x-ui.section :data="$data" :spacing="$attachs->isEmpty() ? 'flush' : 'tight'">
    @if($attachs->isNotEmpty())
        <x-ui.heading :title="__('Attachments')"/>
        <div class="attach-table-wrap">
            <table class="attach-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('Name') }}</th>
                        <th scope="col" class="attach-col-file">{{ __('File name') }}</th>
                        <th scope="col">{{ __('Size') }}</th>
                        <th scope="col"><span class="x-sr-only">{{ __('Download') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attachs as $attach)
                        <tr>
                            <th scope="row">
                                @if($attach->is_premium)
                                    <i class="ri-verified-badge-line attach-premium" aria-hidden="true"></i>
                                    <span class="x-sr-only">{{ __('Premium') }}</span>
                                @endif
                                {{ $attach->title }}
                            </th>
                            <td class="attach-col-file">
                                {{ $attach->title }} <span class="attach-ext">[ {{ $attach->ext }} ]</span>
                            </td>
                            <td class="attach-size">{{ formatFileSize($attach->size) }}</td>
                            <td class="attach-action">
                                <a href="{{ $attach->tempUrl() }}" class="x-btn x-btn--outline x-btn--sm x-btn--icon attach-download"
                                   aria-label="{{ __('Download') }} {{ $attach->title }}">
                                    <i class="ri-download-2-line" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-ui.section>
