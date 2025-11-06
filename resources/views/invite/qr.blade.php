<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Wedding QR Code</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center bg-light d-flex flex-column align-items-center justify-content-center vh-100">
  <h2 class="text-primary mb-3">💍 Scan to RSVP 💐</h2>
  <div class="bg-white p-4 shadow rounded">
    {!! $qr !!}
  </div>
  <p class="mt-3 text-muted">Scan with your phone camera</p>
</body>
</html>
