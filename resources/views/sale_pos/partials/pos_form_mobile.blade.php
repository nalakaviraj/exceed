<div class="pos-mobile__topbar">
	<button type="button" class="pos-mobile__menu-btn" aria-label="Menu" data-pos-mobile-menu-open>
		<i class="fa fa-bars" aria-hidden="true"></i>
	</button>
	<div class="pos-mobile__title">@lang('sale.pos_sale')</div>
	<button type="button" class="pos-mobile__icon-btn" aria-label="Options">
		<i class="fa fa-ellipsis-v" aria-hidden="true"></i>
	</button>
</div>

<div class="pos-mobile__drawer" id="pos_mobile_drawer">
	<div class="pos-mobile__drawer-overlay" data-pos-mobile-menu-close></div>
	<div class="pos-mobile__drawer-panel" role="dialog" aria-modal="true" aria-label="Menu">
		<div class="pos-mobile__drawer-header">
			<div class="pos-mobile__drawer-title">Menu</div>
			<button type="button" class="pos-mobile__drawer-close" data-pos-mobile-menu-close aria-label="Close">
				<i class="fa fa-times" aria-hidden="true"></i>
			</button>
		</div>
		<nav class="pos-mobile__drawer-links">
			<a href="{{ action([\App\Http\Controllers\SellPosController::class, 'index']) }}">Office</a>
			<a href="{{ action([\App\Http\Controllers\ProductController::class, 'create']) }}">Add Product</a>
			<a href="{{ action([\App\Http\Controllers\SellPosController::class, 'createMobile']) }}">POS Mobile</a>
		</nav>
	</div>
</div>

<div class="pos-mobile__content">
	<div class="pos-mobile__products">
		<div class="pos-mobile__card pos-mobile__card--compact pos-mobile__card--customer">
			<label class="pos-mobile__label">@lang('contact.customer')</label>
			<div class="form-group">
				<div class="input-group">
					<span class="input-group-addon">
						<i class="fa fa-user"></i>
					</span>
					<input type="hidden" id="default_customer_id" value="{{ $walk_in_customer['id'] ?? '' }}">
					<input type="hidden" id="default_customer_name" value="{{ $walk_in_customer['name'] ?? '' }}">
					<input type="hidden" id="default_customer_balance" value="{{ $walk_in_customer['balance'] ?? '' }}">
					<input type="hidden" id="default_customer_address" value="{{ $walk_in_customer['shipping_address'] ?? '' }}">
					@if (!empty($walk_in_customer['price_calculation_type']) && $walk_in_customer['price_calculation_type'] == 'selling_price_group')
						<input type="hidden" id="default_selling_price_group" value="{{ $walk_in_customer['selling_price_group_id'] ?? '' }}">
					@endif
					{!! Form::select('contact_id', [], null, ['class' => 'form-control mousetrap', 'id' => 'customer_id', 'placeholder' => 'Enter Customer name / phone', 'required']); !!}
					<span class="input-group-btn">
						<button type="button" class="btn btn-default bg-white btn-flat add_new_customer" data-name="" @if (!auth()->user()->can('customer.create')) disabled @endif>
							<i class="fa fa-plus-circle text-primary fa-lg"></i>
						</button>
					</span>
				</div>
				<small class="text-danger hide contact_due_text"><strong>@lang('account.customer_due'):</strong> <span></span></small>
			</div>
		</div>

		<div class="pos-mobile__card pos-mobile__card--search">
			<label class="pos-mobile__label">@lang('lang_v1.search_product') </label>
			<div class="form-group">
				<div class="input-group">
					<div class="input-group-btn">
						<button type="button" class="btn btn-default bg-white btn-flat" data-toggle="modal" data-target="#configure_search_modal" title="{{ __('lang_v1.configure_product_search') }}">
							<i class="fas fa-search-plus"></i>
						</button>
					</div>
					{!! Form::text('search_product', null, ['class' => 'form-control', 'id' => 'search_product', 'placeholder' => __('lang_v1.search_product_placeholder'),
						'disabled' => is_null($default_location) ? true : false,
						'autofocus' => is_null($default_location) ? false : true,
					]); !!}
					<span class="input-group-btn">
						@if (isset($pos_settings['enable_weighing_scale']) && $pos_settings['enable_weighing_scale'] == 1)
							<button type="button" class="btn btn-default bg-white btn-flat" id="weighing_scale_btn" data-toggle="modal" data-target="#weighing_scale_modal" title="@lang('lang_v1.weighing_scale')">
								<i class="fa fa-digital-tachograph text-primary fa-lg"></i>
							</button>
						@endif
						<button type="button" class="btn btn-default bg-white btn-flat pos_add_quick_product" data-href="{{ action([\App\Http\Controllers\ProductController::class, 'quickAdd']) }}" data-container=".quick_add_product_modal">
							<i class="fa fa-plus-circle text-primary fa-lg"></i>
						</button>
					</span>
				</div>
			</div>
		</div>

		<div class="pos-mobile__items">
			@include('sale_pos.partials.pos_sidebar')
		</div>

		<div class="pos-mobile__options">
			@if (!empty($pos_settings['show_invoice_layout']))
				<div class="form-group">
					{!! Form::select('invoice_layout_id', $invoice_layouts, $default_location->invoice_layout_id, ['class' => 'form-control select2', 'placeholder' => __('lang_v1.select_invoice_layout'), 'id' => 'invoice_layout_id']); !!}
				</div>
			@endif
			<input type="hidden" name="pay_term_number" id="pay_term_number" value="{{ $walk_in_customer['pay_term_number'] ?? '' }}">
			<input type="hidden" name="pay_term_type" id="pay_term_type" value="{{ $walk_in_customer['pay_term_type'] ?? '' }}">

			@if (!empty($commission_agent))
				@php
					$is_commission_agent_required = !empty($pos_settings['is_commission_agent_required']);
				@endphp
				<div class="form-group">
					{!! Form::select('commission_agent', $commission_agent, null, ['class' => 'form-control select2', 'placeholder' => __('lang_v1.commission_agent'), 'id' => 'commission_agent', 'required' => $is_commission_agent_required]); !!}
				</div>
			@endif
			@if (!empty($pos_settings['enable_transaction_date']))
				<div class="form-group">
					<div class="input-group">
						<span class="input-group-addon">
							<i class="fa fa-calendar"></i>
						</span>
						{!! Form::text('transaction_date', $default_datetime, ['class' => 'form-control', 'readonly', 'required', 'id' => 'transaction_date']); !!}
					</div>
				</div>
			@endif
			@if (config('constants.enable_sell_in_diff_currency') == true)
				<div class="form-group">
					<div class="input-group">
						<span class="input-group-addon">
							<i class="fas fa-exchange-alt"></i>
						</span>
						{!! Form::text('exchange_rate', config('constants.currency_exchange_rate'), ['class' => 'form-control input-sm input_number', 'placeholder' => __('lang_v1.currency_exchange_rate'), 'id' => 'exchange_rate']); !!}
					</div>
				</div>
			@endif
			@if (!empty($price_groups) && count($price_groups) > 1)
				<div class="form-group">
					<div class="input-group">
						<span class="input-group-addon">
							<i class="fas fa-money-bill-alt"></i>
						</span>
						@php
							reset($price_groups);
							$selected_price_group = !empty($default_price_group_id) && array_key_exists($default_price_group_id, $price_groups) ? $default_price_group_id : null;
						@endphp
						{!! Form::hidden('hidden_price_group', key($price_groups), ['id' => 'hidden_price_group']) !!}
						{!! Form::select('price_group', $price_groups, $selected_price_group, ['class' => 'form-control select2', 'id' => 'price_group']); !!}
						<span class="input-group-addon">
							@show_tooltip(__('lang_v1.price_group_help_text'))
						</span>
					</div>
				</div>
			@else
				@php
					reset($price_groups);
				@endphp
				{!! Form::hidden('price_group', key($price_groups), ['id' => 'price_group']) !!}
			@endif
			@if (!empty($default_price_group_id))
				{!! Form::hidden('default_price_group', $default_price_group_id, ['id' => 'default_price_group']) !!}
			@endif

			@if (in_array('types_of_service', $enabled_modules) && !empty($types_of_service))
				<div class="form-group">
					<div class="input-group">
						<span class="input-group-addon">
							<i class="fa fa-external-link-square-alt text-primary service_modal_btn"></i>
						</span>
						{!! Form::select('types_of_service_id', $types_of_service, null, ['class' => 'form-control', 'id' => 'types_of_service_id', 'style' => 'width: 100%;', 'placeholder' => __('lang_v1.select_types_of_service')]); !!}
						{!! Form::hidden('types_of_service_price_group', null, ['id' => 'types_of_service_price_group']) !!}
						<span class="input-group-addon">
							@show_tooltip(__('lang_v1.types_of_service_help'))
						</span>
					</div>
					<small><p class="help-block hide" id="price_group_text">@lang('lang_v1.price_group'): <span></span></p></small>
				</div>
				<div class="modal fade types_of_service_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
			@endif

			@if (!empty($pos_settings['show_invoice_scheme']))
				@php
					$invoice_scheme_id = $default_invoice_schemes->id;
					if (!empty($default_location->invoice_scheme_id)) {
						$invoice_scheme_id = $default_location->invoice_scheme_id;
					}
				@endphp
				<div class="form-group">
					{!! Form::select('invoice_scheme_id', $invoice_schemes, $invoice_scheme_id, ['class' => 'form-control', 'placeholder' => __('lang_v1.select_invoice_scheme'), 'id' => 'invoice_scheme_id']); !!}
				</div>
			@endif
			@if (in_array('subscription', $enabled_modules))
				<div class="form-group">
					<label>
						{!! Form::checkbox('is_recurring', 1, false, ['class' => 'input-icheck', 'id' => 'is_recurring']); !!} @lang('lang_v1.subscribe')?
					</label>
					<button type="button" data-toggle="modal" data-target="#recurringInvoiceModal" class="btn btn-link"><i class="fa fa-external-link-square-alt"></i></button>@show_tooltip(__('lang_v1.recurring_invoice_help'))
				</div>
			@endif
		</div>
	</div>

	<div class="pos-mobile__cart">
		<div class="pos-mobile__card pos-mobile__cart-card">
			<div class="pos-mobile__cart-header">
				<div class="pos-mobile__cart-title">Cart</div>
			</div>
			<div class="pos-mobile__cart-table">
				<input type="hidden" name="sell_price_tax" id="sell_price_tax" value="{{ $business_details->sell_price_tax }}">
				<input type="hidden" id="product_row_count" value="0">
				@php
					$hide_tax = '';
					if (session()->get('business.enable_inline_tax') == 0) {
						$hide_tax = 'hide';
					}
				@endphp
				<table class="table table-condensed table-bordered table-striped table-responsive" id="pos_table">
					<thead>
						<tr>
							<th class="tex-center tw-text-sm md:!tw-text-base tw-font-bold @if (!empty($pos_settings['inline_service_staff'])) col-md-3 @else col-md-4 @endif">
								@lang('sale.product') @show_tooltip(__('lang_v1.tooltip_sell_product_column'))
							</th>
							<th class="text-center tw-text-sm md:!tw-text-base tw-font-bold col-md-3">
								@lang('sale.qty')
							</th>
							@if (!empty($pos_settings['inline_service_staff']))
								<th class="text-center tw-text-sm md:!tw-text-base tw-font-bold col-md-2">
									@lang('restaurant.service_staff')
								</th>
							@endif
							<th class="text-center tw-text-sm md:!tw-text-base tw-font-bold col-md-2 {{ $hide_tax }}">
								@lang('sale.price_inc_tax')
							</th>
							<th class="text-center tw-text-sm md:!tw-text-base tw-font-bold col-md-2">
								@lang('sale.subtotal')
							</th>
							<th class="text-center"><i class="fas fa-times tw-text-base" aria-hidden="true"></i></th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
			</div>
			<div class="pos-mobile__summary">
				@include('sale_pos.partials.pos_form_totals')
			</div>
		</div>
	</div>
</div>
