@forelse($students as $sv)
<tr>
    <td class="ps-4 fw-medium">{{ $sv->MSSV }}</td>
    <td>{{ $sv->HoTen }}</td>
    <td>{{ $sv->GioiTinh }}</td>
    <td>{{ $sv->lopHanhChinh->TenLopHC ?? 'Chưa phân lớp' }}</td>
    <td>{{ $sv->Email }}</td>
    <td class="text-end pe-4">
        <a href="{{ route('admin.students.edit', $sv->MSSV) }}" class="btn btn-sm btn-light border text-dark me-1" title="Sửa">
            <i class="bi bi-pencil"></i>
        </a>
        <form action="{{ route('admin.students.destroy', $sv->MSSV) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-light border text-danger" title="Xóa">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center py-4 text-muted">
        Không tìm thấy sinh viên nào.
    </td>
</tr>
@endforelse
