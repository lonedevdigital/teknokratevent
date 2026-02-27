@extends('templateAdminLTE.home')

@section('content')
    <div class="container-fluid">

        <h3 class="mb-3">QR Presensi — {{ $event->nama_event }}</h3>

        <div class="card">
            <div class="card-body">

                <p>Bagikan link ini kepada panitia:</p>

                <input type="text"
                       class="form-control mb-3"
                       value="{{ $qrLink }}"
                       readonly>

                <a href="{{ $qrLink }}" target="_blank" class="btn btn-primary">
                    Tampilkan QR
                </a>

                <p class="mt-3 text-muted">
                    QR berlaku sampai: <b>{{ $expires }}</b>
                </p>

            </div>
        </div>

    </div>
@endsection
