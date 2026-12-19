<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #141B19; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #1B72AC;">Lead Permintaan Penawaran B2B Baru</h2>
    <p>Kode Referensi: <strong>{{ $quoteRequest->reference_code }}</strong></p>
    <ul>
        <li><strong>PIC:</strong> {{ $quoteRequest->name }}</li>
        <li><strong>Perusahaan:</strong> {{ $quoteRequest->company }} ({{ $quoteRequest->business_type }})</li>
        <li><strong>WhatsApp:</strong> {{ $quoteRequest->whatsapp }}</li>
        <li><strong>Email:</strong> {{ $quoteRequest->email }}</li>
        <li><strong>Produk:</strong> {{ implode(', ', $quoteRequest->interested_products) }}</li>
        <li><strong>Volume/Bulan:</strong> {{ $quoteRequest->monthly_volume }}</li>
        <li><strong>Kota Tujuan:</strong> {{ $quoteRequest->destination_city }}</li>
        <li><strong>Catatan:</strong> {{ $quoteRequest->notes ?: '-' }}</li>
    </ul>
    <p><a href="{{ url('/admin/quote-requests/' . $quoteRequest->id . '/edit') }}">Buka di Panel Admin Filament</a></p>
</body>
</html>
