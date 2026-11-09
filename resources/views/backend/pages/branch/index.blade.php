@extends('backend.layouts.master')
@section('section-title', __('Branch'))
@section('page-title', __('Branch List'))
@if (check_permission('branch.store'))
    @section('action-button')
        <a href="#" data-toggle="modal" data-target="#addModal" class="btn add_list_btn">
            <i class="mr-2 feather icon-plus"></i>
            {{ __('Add Branch') }}
        </a>
    @endsection
@endif
@push('css')
    <style>
        @media print {

            table,
            table th,
            table td {
                color: black !important;
            }

            .h-hide {
                display: none;
            }
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30 card_style">
                <div class="card-body">
                    <div class="table-responsive mt-3">
                        <table id="datatable-buttons" class="table table-striped text-center">
                            <thead class="header_bg">
                                <tr>
                                    <th class="header_style_left">{{ __('#SL') }}</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Phone ') }}</th>
                                    <th>{{ __('Address') }}</th>
                                    <th>{{ __('SSL Gateway Permission') }}</th>
                                    <th class="header_style_right">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($branchs as $data)
                                    <tr>
                                        <td class="table_data_style_left">{{ $loop->index + 1 }}</td>
                                        <td><strong>{{ $data->name }}</strong></td>
                                        <td>{{ $data->phone }}</td>
                                        <td>{{ $data->address }}</td>
                                        <td>
                                            @if((int)($data->ssl_permission ?? 0) === 1)
                                                <span class="badge badge-success px-2 py-1" style="font-weight: 700; border-radius: 6px;">
                                                    <i class="feather icon-check-circle mr-1"></i> {{ __('Allowed') }}
                                                </span>
                                            @else
                                                <span class="badge badge-secondary px-2 py-1" style="font-weight: 600; border-radius: 6px; opacity: 0.85;">
                                                    <i class="feather icon-slash mr-1"></i> {{ __('Restricted') }}
                                                </span>
                                            @endif

                                            @if(auth()->user()->isSuperAdmin() || auth()->id() == 1)
                                                <form action="{{ route('branch.toggle.ssl', $data->id) }}" method="POST" class="d-inline ml-1">
                                                    @csrf
                                                    <button type="submit" class="btn btn-xs {{ (int)($data->ssl_permission ?? 0) === 1 ? 'btn-outline-danger' : 'btn-outline-success' }}" style="padding: 2px 8px; font-size: 11px; font-weight: 700; border-radius: 4px;" title="{{ (int)($data->ssl_permission ?? 0) === 1 ? __('Click to Revoke SSL Permission') : __('Click to Grant SSL Permission') }}">
                                                        {{ (int)($data->ssl_permission ?? 0) === 1 ? __('Revoke') : __('Grant Permission') }}
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                        <td class="table_data_style_right">
                                            <div class="dropdown">
                                                <button class="btn add_list_btn btn-sm dropdown-toggle" type="button"
                                                    id="dropdownMenuButton" data-toggle="dropdown">
                                                    {{ __('Action') }}
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    @if (check_permission('branch.update'))
                                                        <a href="#" data-toggle="modal"
                                                            data-target="#editModal-{{ $data->id }}"
                                                            class="dropdown-item text-primary">
                                                            <i class="feather icon-edit"></i> {{ __('Edit') }}
                                                        </a>
                                                    @endif

                                                    @if (check_permission('branch.destroy'))
                                                        @if ($data->id != 1)
                                                            <a href="#" data-toggle="modal"
                                                                data-target="#deleteModal-{{ $data->id }}"
                                                                class="dropdown-item text-danger">
                                                                <i class="feather icon-trash"></i> {{ __('Delete') }}
                                                            </a>
                                                        @endif
                                                    @endif

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center text-danger no_data_style">{{ __('No Data Available') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{--  Loop through again to render modals outside table for better layout --}}
                    @foreach ($branchs as $data)
                        <form action="{{ route('branch.update', $data->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <x-edit-modal title="{{ __('Edit Branch') }}" id="{{ $data->id }}">
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Branch Name *') }}</label>
                                    <input type="text" class="form-control" name="name" value="{{ $data->name }}" required placeholder="{{ __('Enter Name') }}">
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Phone *') }}</label>
                                    <input type="text" class="form-control" name="phone" value="{{ $data->phone }}" required placeholder="{{ __('Enter Phone') }}">
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Email') }}</label>
                                    <input type="email" class="form-control" name="email" value="{{ $data->email }}" placeholder="{{ __('Enter Email') }}">
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Shop Name') }}</label>
                                    <input type="text" class="form-control" name="shop_name" value="{{ $data->shop_name }}" placeholder="{{ __('Enter Shop Name') }}">
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Address') }}</label>
                                    <input type="text" class="form-control" name="address" value="{{ $data->address }}" placeholder="{{ __('Enter Address') }}">
                                </div>

                                @if(auth()->user()->isSuperAdmin() || auth()->id() == 1)
                                    <div class="col-md-12 p-3 my-2 rounded text-left border" style="background: rgba(99, 102, 241, 0.05); border-color: rgba(99, 102, 241, 0.25) !important;">
                                        <h6 class="font-weight-bold text-primary mb-2">
                                            <i class="feather icon-shield mr-1"></i> {{ __('SSLCommerz Gateway Permission (SuperAdmin Only)') }}
                                        </h6>
                                        <div class="custom-control custom-switch mb-2">
                                            <input type="checkbox" class="custom-control-input" id="ssl_permission_{{ $data->id }}" name="ssl_permission" value="1" {{ (int)($data->ssl_permission ?? 0) === 1 ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="ssl_permission_{{ $data->id }}">
                                                {{ __('Allow this merchant to accept bKash / Nagad / Cards via SSLCommerz') }}
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mb-3">
                                            {{ __('If enabled, this merchant can accept online payments. Uncheck to immediately disable online payment for this merchant.') }}
                                        </small>

                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label font-weight-bold small">{{ __('Custom Store ID (Optional)') }}</label>
                                                <input type="text" class="form-control form-control-sm" name="ssl_store_id" value="{{ $data->ssl_store_id }}" placeholder="{{ __('Leave blank to use default') }}">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label font-weight-bold small">{{ __('Custom Store Password (Optional)') }}</label>
                                                <input type="password" class="form-control form-control-sm" name="ssl_store_password" value="{{ $data->ssl_store_password }}" placeholder="{{ __('Leave blank to use default') }}">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label font-weight-bold small">{{ __('Gateway Mode') }}</label>
                                                <select class="form-control form-control-sm" name="ssl_mode">
                                                    <option value="sandbox" {{ ($data->ssl_mode ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox (Test Mode)</option>
                                                    <option value="live" {{ ($data->ssl_mode ?? '') === 'live' ? 'selected' : '' }}>Live (Production)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </x-edit-modal>
                        </form>

                        {{-- delete modal --}}
                        <form action="{{ route('branch.destroy', $data->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <x-delete-modal title="{{ __('Branch') }}" id="{{ $data->id }}" />
                        </form>
                    @endforeach

                </div>
            </div>
        </div>
    </div>

    {{-- Add Modal --}}
    <form action="{{ route('branch.store') }}" method="POST">
        @csrf
        <x-add-modal title="{{ __('Add Branch') }}">
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Branch Name *') }}</label>
                <input type="text" class="form-control" name="name" placeholder="{{ __('Enter Branch Name') }}" required>
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Phone *') }}</label>
                <input type="text" class="form-control" name="phone" placeholder="{{ __('Enter Phone') }}" required>
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Email') }}</label>
                <input type="email" class="form-control" name="email" placeholder="{{ __('Enter Email') }}">
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Shop Name') }}</label>
                <input type="text" class="form-control" name="shop_name" placeholder="{{ __('Enter Shop Name') }}">
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Address') }}</label>
                <input type="text" class="form-control" name="address" placeholder="{{ __('Enter Address') }}">
            </div>

            @if(auth()->user()->isSuperAdmin() || auth()->id() == 1)
                <div class="col-md-12 p-3 my-2 rounded text-left border" style="background: rgba(99, 102, 241, 0.05); border-color: rgba(99, 102, 241, 0.25) !important;">
                    <h6 class="font-weight-bold text-primary mb-2">
                        <i class="feather icon-shield mr-1"></i> {{ __('SSLCommerz Gateway Permission (SuperAdmin Only)') }}
                    </h6>
                    <div class="custom-control custom-switch mb-2">
                        <input type="checkbox" class="custom-control-input" id="add_ssl_permission" name="ssl_permission" value="1">
                        <label class="custom-control-label font-weight-bold" for="add_ssl_permission">
                            {{ __('Allow this merchant to accept bKash / Nagad / Cards via SSLCommerz') }}
                        </label>
                    </div>
                    <small class="text-muted d-block mb-3">
                        {{ __('Default is restricted. Only enabled merchants can use the online gateway.') }}
                    </small>

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label font-weight-bold small">{{ __('Custom Store ID (Optional)') }}</label>
                            <input type="text" class="form-control form-control-sm" name="ssl_store_id" placeholder="{{ __('Leave blank to use default') }}">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label font-weight-bold small">{{ __('Custom Store Password (Optional)') }}</label>
                            <input type="password" class="form-control form-control-sm" name="ssl_store_password" placeholder="{{ __('Leave blank to use default') }}">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label font-weight-bold small">{{ __('Gateway Mode') }}</label>
                            <select class="form-control form-control-sm" name="ssl_mode">
                                <option value="sandbox" selected>Sandbox (Test Mode)</option>
                                <option value="live">Live (Production)</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endif
        </x-add-modal>
    </form>

@endsection
