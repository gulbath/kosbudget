@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Detail Tagihan</h3>
    <div>
        <a href="{{ route('bills.edit', $bill->id) }}" class="btn btn-primary shadow-sm me-2">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm border-0 mb-4">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger shadow-sm border-0 mb-4">
        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
    </div>
@endif

<div class="row">
    <div class="col-lg-4 mb-4">
        <!-- Ringkasan Tagihan -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle bg-light d-flex justify-content-center align-items-center text-primary me-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
                        @if($bill->type === 'subscription') <i class="fas fa-play-circle"></i>
                        @else <i class="fas fa-file-invoice-dollar"></i> @endif
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">{{ $bill->name }}</h5>
                        <span class="badge {{ $bill->status === 'active' ? 'bg-success' : 'bg-warning' }}">
                            {{ ucfirst($bill->status) }}
                        </span>
                    </div>
                </div>

                <div class="mb-4 text-center">
                    <p class="text-muted small mb-1">Nominal Tagihan</p>
                    <h2 class="fw-bold text-danger mb-0">{{ \App\Helpers\FormatHelper::rupiah((float)$bill->amount) }}</h2>
                    <p class="text-muted small">/ {{ ucfirst($bill->billing_cycle) }}</p>
                </div>
                
                <hr class="my-4">
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="far fa-calendar-alt me-2"></i> Jatuh Tempo Berikutnya:</span>
                    @php
                        $dueDate = \Carbon\Carbon::parse($bill->next_due_date);
                        $diff = \Carbon\Carbon::today()->diffInDays($dueDate, false);
                    @endphp
                    <span class="fw-bold {{ $diff <= 3 ? 'text-danger' : '' }}">{{ $dueDate->format('d M Y') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="fas fa-history me-2"></i> Pembayaran Terakhir:</span>
                    <span class="fw-bold">{{ $bill->last_paid_at ? \Carbon\Carbon::parse($bill->last_paid_at)->format('d M Y') : 'Belum Pernah' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="fas fa-heartbeat me-2"></i> Kesehatan Tagihan:</span>
                    <span class="fw-bold {{ $health === 'Excellent' || $health === 'Good' ? 'text-success' : ($health === 'Warning' ? 'text-warning' : 'text-danger') }}">
                        {{ $health }}
                    </span>
                </div>
            </div>
        </div>

        @if($bill->status === 'active')
        <!-- Form Bayar Tagihan -->
        <div class="card shadow-sm border-0 border-top border-primary border-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-wallet me-2 text-primary"></i> Bayar Tagihan Sekarang</h6>
                <form action="{{ route('bill_payments.store') }}" method="POST" id="formPayBill">
                    @csrf
                    <input type="hidden" name="bill_id" value="{{ $bill->id }}">
                    <input type="hidden" name="amount" value="{{ (float)$bill->amount }}">
                    <input type="hidden" name="payment_method" value="manual">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Ambil Uang Dari <span class="text-danger">*</span></label>
                        <select name="wallet_id" class="form-select form-select-sm" required>
                            <option value="">Pilih Dompet...</option>
                            @foreach($wallets as $wallet)
                                <option value="{{ $wallet->id }}" {{ $bill->wallet_id == $wallet->id ? 'selected' : '' }}>
                                    {{ $wallet->name }} ({{ \App\Helpers\FormatHelper::rupiah((float)$wallet->current_balance) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Bayar <span class="text-danger">*</span></label>
                        <input type="date" name="paid_at" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Catatan Pembayaran (Opsional)</label>
                        <input type="text" name="note" class="form-control form-control-sm" placeholder="Contoh: Pembayaran bulan ini">
                    </div>
                    
                    <button type="button" class="btn btn-primary btn-sm w-100 fw-bold" onclick="confirmPayment()">
                        Bayar {{ \App\Helpers\FormatHelper::rupiah((float)$bill->amount) }}
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-8">
        <!-- Tabel Riwayat Pembayaran -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Riwayat Pembayaran</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Dompet</th>
                                <th>Catatan</th>
                                <th>Terkait Expense</th>
                                <th>Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bill->payments as $payment)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-secondary"><i class="fas fa-wallet me-1"></i> {{ $payment->wallet->name }}</span>
                                </td>
                                <td>{{ $payment->note ?? '-' }}</td>
                                <td>
                                    @if($payment->expense_id)
                                        <span class="badge bg-success"><i class="fas fa-check"></i> Ya</span>
                                    @else
                                        <span class="badge bg-light text-dark"><i class="fas fa-times"></i> Tidak</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-danger">- {{ \App\Helpers\FormatHelper::rupiah((float)$payment->amount) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat pembayaran tagihan ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmPayment() {
        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: "Apakah Anda yakin ingin membayar tagihan ini sekarang? Saldo dompet akan terpotong.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Bayar Sekarang!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formPayBill').submit();
            }
        });
    }
</script>
@endpush
