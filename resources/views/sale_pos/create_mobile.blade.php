@extends('layouts.app')

@section('title', __('sale.pos_sale'))

@section('content')
    @php
        $pos_retail = true;
        $pos_mobile_view = true;
    @endphp
    <section class="content no-print pos-mobile">
        <input type="hidden" id="amount_rounding_method" value="{{ $pos_settings['amount_rounding_method'] ?? '' }}">
        @if (!empty($pos_settings['allow_overselling']))
            <input type="hidden" id="is_overselling_allowed">
        @endif
        @if (session('business.enable_rp') == 1)
            <input type="hidden" id="reward_point_enabled">
        @endif
        @php
            $is_discount_enabled = $pos_settings['disable_discount'] != 1 ? true : false;
            $is_rp_enabled = session('business.enable_rp') == 1 ? true : false;
        @endphp
        {!! Form::open([
            'url' => action([\App\Http\Controllers\SellPosController::class, 'store']),
            'method' => 'post',
            'id' => 'add_pos_sell_form',
            'novalidate' => 'novalidate',
        ]) !!}

        {!! Form::hidden('location_id', $default_location->id ?? null, [
            'id' => 'location_id',
            'data-receipt_printer_type' => !empty($default_location->receipt_printer_type)
                ? $default_location->receipt_printer_type
                : 'browser',
            'data-default_payment_accounts' => $default_location->default_payment_accounts ?? '',
        ]) !!}
        {!! Form::hidden('sub_type', isset($sub_type) ? $sub_type : null) !!}
        <input type="hidden" id="item_addition_method" value="{{ $business_details->item_addition_method }}">

        <div class="pos-mobile__app">
            @include('sale_pos.partials.pos_form_mobile')
            @include('sale_pos.partials.pos_form_actions', ['pos_retail' => $pos_retail])
        </div>

        @include('sale_pos.partials.payment_modal')

        @if (empty($pos_settings['disable_suspend']))
            @include('sale_pos.partials.suspend_note_modal')
        @endif

        @if (empty($pos_settings['disable_recurring_invoice']))
            @include('sale_pos.partials.recurring_invoice_modal')
        @endif

        {!! Form::close() !!}
    </section>

    <section class="invoice print_section" id="receipt_section"></section>
    <div class="modal fade contact_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        @include('contact.create', ['quick_add' => true])
    </div>
    <div class="modal fade register_details_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade close_register_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade quick_add_product_modal" tabindex="-1" role="dialog" aria-labelledby="modalTitle"></div>
    <div class="modal fade edit_product_modal" tabindex="-1" role="dialog" aria-labelledby="modalTitle"></div>

    <div class="modal fade" id="expense_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

    @include('sale_pos.partials.configure_search_modal')

    @include('sale_pos.partials.recent_transactions_modal')

    @include('sale_pos.partials.weighing_scale_modal')
@stop

@section('css')
    @if (!empty($pos_module_data))
        @foreach ($pos_module_data as $key => $value)
            @if (!empty($value['module_css_path']))
                @includeIf($value['module_css_path'])
            @endif
        @endforeach
    @endif
@stop

@push('pos_css')
    <link rel="stylesheet" href="{{ asset('css/pos_mobile.css?v=' . $asset_v) }}">
@endpush

@section('javascript')
    <script type="text/javascript">
        window.__pos_can_edit_product = {{ auth()->user()->can('product.update') ? 'true' : 'false' }};
    </script>
    <script src="{{ asset('js/pos.js?v=' . $asset_v) }}"></script>
    <script>
        if (typeof pos_local_product_list_enabled !== 'undefined') {
            pos_local_product_list_enabled = false;
        }
    </script>
    <script src="{{ asset('js/printer.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/product.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/opening_stock.js?v=' . $asset_v) }}"></script>
    @include('sale_pos.partials.keyboard_shortcuts')

    @if (in_array('tables', $enabled_modules) ||
            in_array('modifiers', $enabled_modules) ||
            in_array('service_staff', $enabled_modules))
        <script src="{{ asset('js/restaurant.js?v=' . $asset_v) }}"></script>
    @endif
    @if (!empty($pos_module_data))
        @foreach ($pos_module_data as $key => $value)
            @if (!empty($value['module_js_path']))
                @includeIf($value['module_js_path'], ['view_data' => $value['view_data']])
            @endif
        @endforeach
    @endif
    <script>
        (function () {
            var openBtn = document.querySelector('[data-pos-mobile-menu-open]');
            var closeBtns = document.querySelectorAll('[data-pos-mobile-menu-close]');
            var body = document.body;

            if (openBtn) {
                openBtn.addEventListener('click', function () {
                    body.classList.add('pos-mobile-menu-open');
                });
            }

            closeBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    body.classList.remove('pos-mobile-menu-open');
                });
            });
        })();
    </script>
@endsection
