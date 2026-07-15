@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Edit Rencana Keuangan</h3>
    <a href="{{ route('financial_plans.show', $plan->id) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger shadow-sm border-0 mb-4">
        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
    </div>
@endif

<form action="{{ route('financial_plans.update', $plan->id) }}" method="POST" id="budgetForm">
    @csrf
    @method('PUT')
    
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="fw-bold border-bottom pb-2 mb-3">Informasi Utama</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Rencana <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $plan->name) }}" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Total Pemasukan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="total_income" id="total_income" class="form-control form-control-lg text-success fw-bold" value="{{ old('total_income', (int)$plan->total_income) }}" min="0" required>
                    </div>
                    
                    <div class="p-3 bg-light rounded mb-4">
                        <h6 class="fw-bold mb-3 text-center">Budget Simulator</h6>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Pemasukan:</span>
                            <span class="fw-bold" id="sim_income">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Alokasi:</span>
                            <span class="fw-bold text-danger" id="sim_allocated">Rp 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Sisa Belum Dialokasikan:</span>
                            <span class="fw-bold fs-5 text-primary" id="sim_remaining">Rp 0</span>
                        </div>
                        
                        <div id="sim_message" class="alert alert-info mt-3 mb-0 small text-center" style="display: none;">
                            <!-- Message filled by JS -->
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm" id="btnSubmit">
                        <i class="fas fa-save me-1"></i> Perbarui Rencana
                    </button>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="alert alert-warning small mb-4">
                        <i class="fas fa-info-circle me-1"></i> <strong>Perhatian:</strong> Mengubah alokasi akan menghitung ulang jumlah dana terpakai berdasarkan transaksi pengeluaran yang telah terjadi di bulan {{ date('F', mktime(0,0,0,$plan->month,1)) }} {{ $plan->year }}.
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                        <h5 class="fw-bold mb-0">Alokasi Anggaran per Kategori</h5>
                        <button type="button" class="btn btn-sm btn-outline-success" id="btnAddCategory">
                            <i class="fas fa-plus me-1"></i> Tambah Kategori
                        </button>
                    </div>
                    
                    <div id="allocationsContainer">
                        @foreach($plan->budgetAllocations as $index => $alloc)
                            <div class="allocation-row row align-items-center mb-3 pb-3 border-bottom">
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <label class="form-label small fw-bold text-muted">Kategori</label>
                                    <select name="allocations[{{ $index }}][category_id]" class="form-select category-select" required>
                                        <option value="">Pilih Kategori...</option>
                                        @foreach($categories as $category)
                                            @if($category->type === 'expense' || $category->type === 'both')
                                            <option value="{{ $category->id }}" {{ $category->id == $alloc->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <label class="form-label small fw-bold text-muted">Nominal Anggaran (Rp)</label>
                                    <input type="number" name="allocations[{{ $index }}][allocated_amount]" class="form-control allocation-amount" value="{{ (int)$alloc->allocated_amount }}" min="0" required>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <label class="form-label small fw-bold text-muted">Batas Peringatan (%)</label>
                                    <div class="input-group">
                                        <input type="number" name="allocations[{{ $index }}][warning_percentage]" class="form-control" value="{{ $alloc->warning_percentage }}" min="50" max="100" required>
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                                <div class="col-md-1 text-end mt-4">
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Template for JS -->
<template id="allocationRowTemplate">
    <div class="allocation-row row align-items-center mb-3 pb-3 border-bottom">
        <div class="col-md-4 mb-2 mb-md-0">
            <label class="form-label small fw-bold text-muted">Kategori</label>
            <select name="allocations[INDEX][category_id]" class="form-select category-select" required>
                <option value="">Pilih Kategori...</option>
                @foreach($categories as $category)
                    @if($category->type === 'expense' || $category->type === 'both')
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-2 mb-md-0">
            <label class="form-label small fw-bold text-muted">Nominal Anggaran (Rp)</label>
            <input type="number" name="allocations[INDEX][allocated_amount]" class="form-control allocation-amount" value="0" min="0" required>
        </div>
        <div class="col-md-3 mb-2 mb-md-0">
            <label class="form-label small fw-bold text-muted">Batas Peringatan (%)</label>
            <div class="input-group">
                <input type="number" name="allocations[INDEX][warning_percentage]" class="form-control" value="80" min="50" max="100" required>
                <span class="input-group-text">%</span>
            </div>
        </div>
        <div class="col-md-1 text-end mt-4">
            <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row"><i class="fas fa-times"></i></button>
        </div>
    </div>
</template>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let indexCounter = {{ count($plan->budgetAllocations) }};
        const container = document.getElementById('allocationsContainer');
        const template = document.getElementById('allocationRowTemplate');
        
        document.getElementById('btnAddCategory').addEventListener('click', addRow);
        
        document.getElementById('total_income').addEventListener('input', calculateSimulation);
        
        // Attach event listeners to existing rows
        document.querySelectorAll('.allocation-row').forEach(function(row) {
            row.querySelector('.btn-remove-row').addEventListener('click', function() {
                row.remove();
                calculateSimulation();
            });
            row.querySelector('.allocation-amount').addEventListener('input', calculateSimulation);
        });
        
        function addRow() {
            const clone = template.content.cloneNode(true);
            const row = clone.querySelector('.allocation-row');
            
            row.innerHTML = row.innerHTML.replace(/INDEX/g, indexCounter);
            
            row.querySelector('.btn-remove-row').addEventListener('click', function() {
                row.remove();
                calculateSimulation();
            });
            
            row.querySelector('.allocation-amount').addEventListener('input', calculateSimulation);
            
            container.appendChild(clone);
            indexCounter++;
        }
        
        function calculateSimulation() {
            const totalIncome = parseFloat(document.getElementById('total_income').value) || 0;
            let totalAllocated = 0;
            
            document.querySelectorAll('.allocation-amount').forEach(function(input) {
                totalAllocated += parseFloat(input.value) || 0;
            });
            
            const remaining = totalIncome - totalAllocated;
            
            // Update UI
            document.getElementById('sim_income').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalIncome);
            document.getElementById('sim_allocated').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalAllocated);
            document.getElementById('sim_remaining').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(remaining);
            
            const msgBox = document.getElementById('sim_message');
            msgBox.style.display = 'block';
            
            if (remaining > 0) {
                msgBox.className = 'alert alert-warning mt-3 mb-0 small text-center';
                msgBox.innerHTML = '<i class="fas fa-info-circle"></i> Sisa dana <b>Rp ' + new Intl.NumberFormat('id-ID').format(remaining) + '</b> belum dialokasikan.';
                document.getElementById('sim_remaining').className = 'fw-bold fs-5 text-warning';
            } else if (remaining === 0) {
                msgBox.className = 'alert alert-success mt-3 mb-0 small text-center';
                msgBox.innerHTML = '<i class="fas fa-check-circle"></i> Seluruh pemasukan telah dialokasikan dengan sempurna!';
                document.getElementById('sim_remaining').className = 'fw-bold fs-5 text-success';
            } else {
                msgBox.className = 'alert alert-danger mt-3 mb-0 small text-center';
                msgBox.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Defisit! Alokasi Anda melebihi total pemasukan.';
                document.getElementById('sim_remaining').className = 'fw-bold fs-5 text-danger';
            }
        }
        
        calculateSimulation();
        
        document.getElementById('budgetForm').addEventListener('submit', function(e) {
            const totalIncome = parseFloat(document.getElementById('total_income').value) || 0;
            let totalAllocated = 0;
            document.querySelectorAll('.allocation-amount').forEach(function(input) {
                totalAllocated += parseFloat(input.value) || 0;
            });
            
            if (totalAllocated > totalIncome) {
                e.preventDefault();
                alert('Transaksi ditolak! Total alokasi tidak boleh melebihi Total Pemasukan. Sesuaikan kembali anggaran Anda.');
            }
        });
    });
</script>
@endpush
