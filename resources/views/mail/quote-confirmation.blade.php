<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #141B19; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #1B72AC; margin-bottom: 8px;">Permintaan Penawaran B2B Diterima</h2>
    <p>Yth. Bapak/Ibu <strong>{{ $quoteRequest->name }}</strong> ({{ $quoteRequest->company }}),</p>
    <p>Terima kasih telah menghubungi <strong>PT. Phalosari Unggul Jaya</strong>. Permintaan penawaran Anda telah kami catat dengan nomor referensi <strong>{{ $quoteRequest->reference_code }}</strong>.</p>
    <table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">
        <tr><td style="padding: 6px 0; color: #555;">Jenis Usaha</td><td style="padding: 6px 0;"><strong>{{ $quoteRequest->business_type }}</strong></td></tr>
        <tr><td style="padding: 6px 0; color: #555;">Produk Diminati</td><td style="padding: 6px 0;"><strong>{{ implode(', ', $quoteRequest->interested_products) }}</strong></td></tr>
        <tr><td style="padding: 6px 0; color: #555;">Volume Bulanan</td><td style="padding: 6px 0;"><strong>{{ $quoteRequest->monthly_volume }}</strong></td></tr>
        <tr><td style="padding: 6px 0; color: #555;">Kota Tujuan</td><td style="padding: 6px 0;"><strong>{{ $quoteRequest->destination_city }}</strong></td></tr>
    </table>
    <p>Tim Sales B2B kami akan segera menghubungi Anda melalui WhatsApp ({{ $quoteRequest->whatsapp }}) atau email dalam 1×24 jam hari kerja.</p>
    <p style="margin-top: 24px; font-size: 12px; color: #666;">Salam hangat,<br>Tim Sales & Kemitraan B2B<br>PT. Phalosari Unggul Jaya</p>
</body>
</html>
