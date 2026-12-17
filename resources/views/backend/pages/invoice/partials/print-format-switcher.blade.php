@php
    $currentInvDesign = $activeDesign ?? (request('design') ?: request('type') ?: (get_setting('inv_design', 'pos') ?: 'pos'));
    $printFormats = [
        'pos'     => ['label' => 'POS Mini (80mm)', 'icon' => 'fa-receipt'],
        'a4'      => ['label' => 'A4 Invoice',      'icon' => 'fa-file-invoice'],
        'a5'      => ['label' => 'A5 Compact',      'icon' => 'fa-file-alt'],
        'modern'  => ['label' => 'Modern A4',       'icon' => 'fa-gem'],
        'packing' => ['label' => 'Packing Slip',    'icon' => 'fa-box-open'],
    ];
@endphp
@if(!empty($invoice))
<div class="no-print print_hidden mb-3" style="max-width: 850px; margin: 12px auto 14px auto; padding: 0 6px;">
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px; box-shadow: 0 4px 14px -6px rgba(15,23,42,0.1); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;">
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 6px;">
            <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; margin-right: 2px;">
                <i class="fa fa-print mr-1"></i>{{ __('Format:') }}
            </span>
            @foreach($printFormats as $fmtKey => $fmtMeta)
                @php $isFmtActive = ($currentInvDesign === $fmtKey); @endphp
                <a href="{{ route('invoice.print', ['id' => $invoice->id, 'design' => $fmtKey]) }}"
                   class="btn btn-sm font-weight-bold"
                   style="border-radius: 8px; font-size: 11.5px; padding: 5px 10px; {{ $isFmtActive ? 'background: #872c00; color: #ffffff; border: 1px solid #872c00;' : 'background: #f8fafc; color: #334155; border: 1px solid #cbd5e1;' }}">
                    <i class="fa {{ $fmtMeta['icon'] }} mr-1"></i>{{ __($fmtMeta['label']) }}
                </a>
            @endforeach
        </div>
        <div style="display: flex; align-items: center; gap: 6px;">
            <button type="button" onclick="if (typeof print_receipt === 'function' && document.getElementById('print-area')) { print_receipt('print-area'); } else { window.print(); }"
                    class="btn btn-sm btn-dark font-weight-bold" style="border-radius: 8px; font-size: 11.5px; padding: 5px 12px;">
                <i class="fa fa-print mr-1"></i>{{ __('Print') }}
            </button>
            <a href="{{ route('invoice.create') }}" class="btn btn-sm btn-success font-weight-bold" style="border-radius: 8px; font-size: 11.5px; padding: 5px 12px;">
                <i class="fa fa-plus mr-1"></i>{{ __('New Sale') }}
            </a>
        </div>
    </div>
</div>
@endif
