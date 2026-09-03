@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('1-Click WhatsApp Quick Templates & Chat Dispatcher'))

@push('css')
    <style>
        .report-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .report-table thead th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 14px;
            border: none;
        }

        .report-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-size: 12.5px;
            vertical-align: middle;
        }

        .preview-box {
            background: #eef2f5;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            padding: 18px;
            font-size: 13.5px;
            white-space: pre-wrap;
            line-height: 1.6;
            color: #1e293b;
        }
    </style>
@endpush

@section('content')
<div class="row">
    <!-- LEFT: LIVE WHATSAPP DISPATCHER -->
    <div class="col-lg-5 mb-4">
        <div class="report-table-card h-100 mb-0">
            <div class="p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="fa fa-whatsapp mr-1 text-success"></i> {{ __('Quick Chat Dispatcher') }}
                </h5>
            </div>
            <div class="p-4">
                <div class="form-group mb-3">
                    <label class="font-weight-bold small text-muted text-uppercase">{{ __('Select Customer *') }}</label>
                    <select id="waCustomerSelect" class="form-control select2">
                        <option value="">{{ __('Choose a customer...') }}</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" 
                                    data-name="{{ $c->name }}" 
                                    data-phone="{{ preg_replace('/[^0-9]/', '', $c->phone) }}"
                                    data-due="{{ number_format($c->due_amount ?? 0, 2) }}">
                                {{ $c->name }} ({{ $c->phone }}) - Due: ৳{{ number_format($c->due_amount ?? 0, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold small text-muted text-uppercase">{{ __('Select Template') }}</label>
                    <select id="waTemplateSelect" class="form-control select2">
                        <option value="">{{ __('Custom Message (or pick a template)') }}</option>
                        @foreach($templates as $tpl)
                            <option value="{{ $tpl->id }}" data-text="{{ $tpl->template_text }}">
                                {{ $tpl->title }} ({{ $tpl->category }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold small text-muted text-uppercase">{{ __('Message Content') }}</label>
                    <textarea id="waMessageText" class="form-control" rows="5" placeholder="Write or customize your message here..."></textarea>
                    <small class="text-muted mt-1 d-block">
                        {{ __('Supported variables') }}: <code>{customer_name}</code>, <code>{due_amount}</code>, <code>{company_name}</code>
                    </small>
                </div>

                <button type="button" onclick="launchWhatsApp()" class="btn btn-success btn-block py-2 font-weight-bold shadow-sm" style="font-size: 15px;">
                    <i class="fa fa-whatsapp fa-lg mr-1"></i> {{ __('Open WhatsApp & Send') }}
                </button>
            </div>
        </div>
    </div>

    <!-- RIGHT: TEMPLATES ROSTER -->
    <div class="col-lg-7 mb-4">
        <div class="report-table-card h-100 mb-0">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-file-text mr-1 text-primary"></i> {{ __('WhatsApp Templates Library') }}
                </h5>
                <button type="button" class="btn btn-sm btn-primary font-weight-bold" data-toggle="modal" data-target="#createTemplateModal">
                    <i class="feather icon-plus mr-1"></i> {{ __('New Template') }}
                </button>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Category') }}</th>
                            <th>{{ __('Template Body Preview') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $tpl)
                            <tr>
                                <td><strong>{{ $tpl->title }}</strong></td>
                                <td><span class="badge badge-light border">{{ $tpl->category }}</span></td>
                                <td><small class="text-muted">{{ Str::limit($tpl->template_text, 65) }}</small></td>
                                <td style="text-align: center;">
                                    <form action="{{ route('crm.whatsapp.destroy', $tpl->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this template?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="feather icon-trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">{{ __('No templates found.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- CREATE TEMPLATE MODAL --}}
<div class="modal fade" id="createTemplateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('crm.whatsapp.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Create WhatsApp Template') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Template Title *') }}</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. VIP Promo Discount" required>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Category') }}</label>
                        <select name="category" class="form-control">
                            <option value="General">General</option>
                            <option value="Due Reminder">Due Reminder</option>
                            <option value="Invoice Receipt">Invoice Receipt</option>
                            <option value="VIP Promo">VIP Promo</option>
                            <option value="Birthday Wish">Birthday Wish</option>
                            <option value="Service Ready">Service Ready</option>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Message Template *') }}</label>
                        <textarea name="template_text" class="form-control" rows="5" placeholder="Dear {customer_name}, thank you for your order..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Save Template') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const custSelect = document.getElementById('waCustomerSelect');
        const tplSelect = document.getElementById('waTemplateSelect');
        const msgArea = document.getElementById('waMessageText');
        const comName = "{{ get_setting('com_name') ?: 'MultiShop POS' }}";

        function updateMessagePreview() {
            const opt = custSelect.options[custSelect.selectedIndex];
            const tplOpt = tplSelect.options[tplSelect.selectedIndex];
            
            let text = tplOpt ? tplOpt.getAttribute('data-text') || '' : '';
            if (!text) return;

            const custName = opt ? opt.getAttribute('data-name') || 'Customer' : '{customer_name}';
            const custDue = opt ? opt.getAttribute('data-due') || '0.00' : '{due_amount}';

            text = text.replace(/{customer_name}/g, custName);
            text = text.replace(/{due_amount}/g, custDue);
            text = text.replace(/{company_name}/g, comName);

            msgArea.value = text;
        }

        if (custSelect) custSelect.addEventListener('change', updateMessagePreview);
        if (tplSelect) tplSelect.addEventListener('change', updateMessagePreview);
    });

    function launchWhatsApp() {
        const custSelect = document.getElementById('waCustomerSelect');
        const msgArea = document.getElementById('waMessageText');
        
        const opt = custSelect.options[custSelect.selectedIndex];
        if (!opt || !opt.value) {
            alert('Please select a customer first!');
            return;
        }

        const phone = opt.getAttribute('data-phone');
        if (!phone) {
            alert('This customer does not have a valid phone number!');
            return;
        }

        const message = encodeURIComponent(msgArea.value.trim());
        const url = `https://wa.me/${phone}?text=${message}`;
        window.open(url, '_blank');
    }
</script>
@endsection
