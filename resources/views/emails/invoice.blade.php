<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Invoice #{{ $order->id }}</title>
	<style>
		body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; color:#222; }
		.invoice-wrapper { max-width:720px; margin:0 auto; padding:24px; }
		.brand { display:flex; align-items:center; gap:12px; }
		.brand img { height:48px; }
		.meta { margin-top:12px; display:flex; justify-content:space-between; flex-wrap:wrap; }
		.box { background:#f8fafc; padding:12px; border-radius:8px; }
		table { width:100%; border-collapse:collapse; margin-top:16px; }
		th, td { padding:8px 10px; text-align:left; border-bottom:1px solid #eef2f6; }
		th { background:#fbfbfd; font-weight:600; }
		.text-right { text-align:right; }
		.total-row td { font-weight:700; border-top:2px solid #e6eef7; }
		.small { font-size:13px; color:#6b7280; }
		.footer { margin-top:28px; font-size:13px; color:#6b7280; }
		@media (max-width:520px) { .meta { flex-direction:column; gap:8px; } }
	</style>
</head>
<body>
	<div class="invoice-wrapper">
		<div class="brand">
			{{-- optional logo: put logo path or leave blank --}}
			@if(file_exists(public_path('images/logo.png')))
				<img src="{{ asset('images/logo.png') }}" alt="{{ config('SergunahStore.name') }}">
			@else
				<div style="font-weight:700;font-size:18px;">{{ config('SergunahStore.name') }}</div>
			@endif
			<div class="small">Invoice Pesanan</div>
		</div>

		@php
			$paymentMethod = $meta['payment_method'] ?? 'COD';
			$notes = $meta['notes'] ?? '';
		@endphp

		<div class="meta">
			<div class="box">
				<div><strong>Nomor Pesanan</strong></div>
				<div>#{{ $order->id }}</div>
				<div class="small">Tanggal: {{ $order->created_at ? $order->created_at->format('d M Y H:i') : date('d M Y') }}</div>
			</div>

			<div class="box">
				<div><strong>Penerima</strong></div>
				<div>{{ $order->customer_name ?? 'Pelanggan' }}</div>
				<div class="small">{{ $order->customer_phone ?? '' }}</div>
				<div class="small">{{ $order->address_line ?? 'Alamat tidak tersedia' }}</div>
				<div class="small mt-2"><strong>Metode Pembayaran:</strong> {{ $paymentMethod }}</div>
				@if(!empty($notes))
					<div class="small mt-1"><strong>Catatan Pesanan:</strong> {{ $notes }}</div>
				@endif
			</div>
		</div>

		<table role="presentation">
			<thead>
				<tr>
					<th>Produk</th>
					<th class="text-right">Harga</th>
					<th class="text-right">Qty</th>
					<th class="text-right">Jumlah</th>
				</tr>
			</thead>
			<tbody>
				@php $items = is_array($order->items) ? $order->items : json_decode($order->items, true) ?? []; @endphp
				@forelse($items as $item)
					<tr>
						<td>
							<div style="font-weight:600">{{ $item['name'] ?? 'Produk' }}</div>
							@if(!empty($item['size']))<div class="small">Ukuran: {{ $item['size'] }}</div>@endif
						</td>
						<td class="text-right">Rp{{ number_format($item['price'] ?? 0,0,',','.') }}</td>
						<td class="text-right">{{ $item['quantity'] ?? 1 }}</td>
						<td class="text-right">Rp{{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1),0,',','.') }}</td>
					</tr>
				@empty
					<tr><td colspan="4">Tidak ada item.</td></tr>
				@endforelse
			</tbody>
			<tfoot>
				<tr>
					<td colspan="3" class="text-right small">Subtotal</td>
					<td class="text-right">Rp{{ number_format($order->subtotal ?? 0,0,',','.') }}</td>
				</tr>
				<tr>
					<td colspan="3" class="text-right small">Biaya Pengiriman</td>
					<td class="text-right">Rp{{ number_format($order->shipping ?? 0,0,',','.') }}</td>
				</tr>
				<tr>
					<td colspan="3" class="text-right small">Biaya Layanan</td>
					<td class="text-right">Rp{{ number_format($order->service_fee ?? 0,0,',','.') }}</td>
				</tr>
				<tr>
					<td colspan="3" class="text-right small">Voucher / Diskon</td>
					<td class="text-right">-Rp{{ number_format($order->voucher_amount ?? 0,0,',','.') }}</td>
				</tr>
				<tr class="total-row">
					<td colspan="3" class="text-right">Total Pembayaran</td>
					<td class="text-right">Rp{{ number_format($order->total ?? 0,0,',','.') }}</td>
				</tr>
			</tfoot>
		</table>

		<div class="footer">
			<div>Jika Anda memiliki pertanyaan mengenai pesanan ini, balas email ini atau hubungi layanan pelanggan.</div>
			<div style="margin-top:8px">Terima kasih,<br>{{ config('SergunahStore.name') }}</div>
		</div>
	</div>
</body>
</html>
