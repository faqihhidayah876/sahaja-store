@extends('emails.layout')

@section('body')
  <p>Halo <strong>{{ $user->name }}</strong> <span style="color:#6e6e73;">({{ $user->username }})</span>,</p>

  <p>Aplikasi berikut telah <strong>diturunkan</strong> dari katalog SAHAJA Store:</p>

  <div style="background:#f5f5f7; border-left:3px solid #ff3b30; padding:12px 16px; margin:16px 0; border-radius:6px;">
    <div style="font-weight:600;">{{ $app->name }}</div>
    <div style="font-size:13px; color:#6e6e73;">{{ $app->slug }}</div>
  </div>

  <p><strong>Alasan moderasi:</strong></p>
  <p style="background:#fff5f5; padding:12px 16px; border-radius:6px; color:#c0392b;">{{ $reason }}</p>

  <p>Jika Anda merasa keputusan ini keliru, silakan hubungi admin SAHAJA Store.</p>

  <p style="margin-top:24px;">— <strong>SAHAJA Store Admin</strong></p>
@endsection

