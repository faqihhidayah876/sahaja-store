@extends('emails.layout')

@section('body')
  <p>Halo <strong>{{ $user->name }}</strong> <span style="color:#6e6e73;">({{ $user->username }})</span>,</p>

  <p>Aplikasi berikut <strong>ditolak</strong> oleh admin SAHAJA Store:</p>

  <div style="background:#f5f5f7; border-left:3px solid #ff9f0a; padding:12px 16px; margin:16px 0; border-radius:6px;">
    <div style="font-weight:600;">{{ $app->name }}</div>
    <div style="font-size:13px; color:#6e6e73;">{{ $app->slug }}</div>
  </div>

  <p><strong>Alasan moderasi:</strong></p>
  <p style="background:#fffbeb; padding:12px 16px; border-radius:6px; color:#92400e;">{{ $reason }}</p>

  <p>Anda dapat memperbaiki informasi atau link aplikasi lalu mengunggah ulang.</p>

  <p style="margin-top:24px;">— <strong>SAHAJA Store Admin</strong></p>
@endsection

