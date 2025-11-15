<!doctype html>
<html>
  <body style="font-family: Arial, sans-serif; line-height:1.5; color:#111;">
    <div style="max-width:560px;margin:24px auto;padding:16px;border:1px solid #eee;border-radius:8px;">
      <h2 style="margin:0 0 8px 0;">{{ $title }}</h2>
      <div>
        @foreach($lines as $line)
          <p style="margin:8px 0;">{{ $line }}</p>
        @endforeach
      </div>
      @if(!empty($actionText) && !empty($actionUrl))
        <p style="margin:16px 0;">
          <a href="{{ $actionUrl }}" style="display:inline-block;padding:10px 16px;background:#4f46e5;color:#fff;text-decoration:none;border-radius:6px;">
            {{ $actionText }}
          </a>
        </p>
      @endif
      <p style="margin-top:24px;color:#666;font-size:12px;">This is an automated message.</p>
    </div>
  </body>
</html>