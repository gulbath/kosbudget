<tr class="{{ !$category->is_active ? 'table-secondary opacity-75' : '' }}">
    <td class="ps-4">
        <div class="d-flex align-items-center">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width: 40px; height: 40px; background-color: {{ $category->color ?? '#6c757d' }};">
                <i class="fas {{ $category->icon ?? 'fa-tag' }}"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold">{{ $category->name }}
                    @if($category->is_default)
                        <span class="badge bg-secondary ms-1" style="font-size: 0.6rem;">Sistem</span>
                    @endif
                </h6>
                <small class="text-muted">{{ Str::limit($category->description, 30) }}</small>
            </div>
        </div>
    </td>
    <td>
        @if($category->type === 'income')
            <span class="badge bg-success-subtle text-success border border-success-subtle">Pemasukan</span>
        @else
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Pengeluaran</span>
        @endif
    </td>
    <td>
        @if($category->is_active)
            <span class="text-success"><i class="fas fa-check-circle me-1"></i> Aktif</span>
        @else
            <span class="text-muted"><i class="fas fa-times-circle me-1"></i> Nonaktif</span>
        @endif
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                <i class="fas fa-eye"></i>
            </a>
            @if(!$category->is_default)
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="delete-form d-inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            @else
                <button class="btn btn-sm btn-outline-secondary disabled" title="Kategori Sistem Tidak Bisa Diedit"><i class="fas fa-edit"></i></button>
                <button class="btn btn-sm btn-outline-secondary disabled" title="Kategori Sistem Tidak Bisa Dihapus"><i class="fas fa-trash"></i></button>
            @endif
        </div>
    </td>
</tr>
