@extends('navside.navbar')
@section('tittle','Settingan')
@section('content')
<div>
    <div class="office-breadcrumb p-2">
        <div class="breadcrumb-container">
            <div class="breadcrumb-icon">
                <i class="bx bx-file"></i>
            </div>
            <div class="breadcrumb-path">
                <a href="home" class="breadcrumb-link">
                    <i class="bx bx-home-alt"></i>
                    <span>Home</span>
                </a>
                <i class="bx bx-chevron-right breadcrumb-arrow"></i>
                <span class="breadcrumb-current">Setting</span>
            </div>
        </div>
    </div>

    <form action="settingan" method="POST">
        @csrf
<div class="container-fluid py-3 mt-3">
    <!-- Header Section -->
    <div class="border-bottom pb-3 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <h4 class="mb-0 me-2">Periode</h4>
                <select class="form-select" name="periode_is_active" style="width: auto; min-width: 200px;">
                    @foreach ($periode as $item)
                        <option value="{{ $item->id }}" 
                            {{ isset($periodeAktif) && $periodeAktif->id == $item->id ? 'selected' : '' }}>
                            {{ $item->periode }}
                        </option>
                    @endforeach
                </select>
            </div>
            <h1>Setting Sistem Admin RKAP TANAMAN</h1>
        </div>
    </div>

    <!-- Content Section -->
    <div class="py-2">
        <!-- Simple Search -->
        <div class="row mb-3">
            <div class="">
                <div class="input-group p-1">
                    <input type="text" class="form-control " placeholder="Cari berdasarkan Nama Akun/unit/kebun/distrik ...">
                    <button class="btn btn-outline-success" type="button">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive text-center">
            <table class="table table-hover table-bordered border-warning">
                <thead class="table-warning">
                    <tr>
                        <th>No</th>
                        <th>Nama Akun</th>
                        <th>Unit</th>
                        <th>Kebun</th>
                        <th>distrik</th>
                        <th class="text-center">Aktifkan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tampil as $item)
                    <tr>
                        <td class="fw-medium">
                            {{ $loop->iteration }}</td>
                        <td class="fw-medium" onclick="copyText('{{ $item->username }}')" style="cursor: pointer;">
                            {{ $item->username }}</td>
                        <td class="fw-medium" onclick="copyText('{{ $item->unit }}')" style="cursor: pointer;">
                            {{ $item-> unit }}</td>
                        <td class="fw-medium" onclick="copyText('{{ $item->plant }}')" style="cursor: pointer;">
                            {{ $item -> plant }}</td>
                        <td class="fw-medium" onclick="copyText('{{ $item->distrik }}')" style="cursor: pointer;">
                            {{ $item -> distrik ?? 'tidak diketahui' }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center">
                                <div class="d-flex justify-content-center">
                                    <div class="form-check form-switch">
                                        <input 
                                            class="form-check-input" 
                                            type="checkbox" 
                                            role="switch" 
                                            name="is_active[{{ $item->id }}]"
                                            {{ $item->is_active ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-warning">Edit</button>
                            <button class="btn btn-danger">Hapus</button>
                        </td>
                </tbody>
                    @endforeach
            </table>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                {{ $tampil->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
            <button class="btn btn-primary px-4">Simpan</button>
        </div>
    </form>
    </div>
    
</div>

@if(session('error'))
<!-- Modal untuk pemberitahuan akun dinonaktifkan -->
<div class="modal fade" id="nonActiveModal" tabindex="-1" aria-labelledby="nonActiveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Akun Dinonaktifkan</h5>
            </div>
            <div class="modal-body">
                {{ session('error') }}
            </div>
            <div class="modal-footer">
                <a href="{{ route('logout') }}" class="btn btn-danger">Logout Sekarang</a>
            </div>
        </div>
    </div>
</div>

<script>
    var myModal = new bootstrap.Modal(document.getElementById('nonActiveModal'), {});
    myModal.show();
</script>
@endif

</div>

<style>
        .office-breadcrumb {
            background-color: transparent;
            border-left: 3px solid #2c5282;
            border-radius: 4px;
        }
        .breadcrumb-container {
            display: flex;
            align-items: center;
        }
        
        .breadcrumb-icon {
            background-color: rgba(44, 82, 130, 0.08);
            color: #2c5282;
            width: 36px;
            height: 36px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 16px;
            font-size: 18px;
        }
        
        .breadcrumb-path {
            display: flex;
            align-items: center;
            font-size: 20px;
        }
        
        .breadcrumb-link {
            display: flex;
            align-items: center;
            color: #4a5568;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .breadcrumb-link:hover {
            color: #2c5282;
        }
        
        .breadcrumb-link i {
            font-size: 16px;
            margin-right: 6px;
        }
        
        .breadcrumb-arrow {
            color: #a0aec0;
            margin: 0 10px;
            font-size: 14px;
        }
        
        .breadcrumb-current {
            color: #2c5282;
            font-weight: 600;
        }
        
        @media print {
            .office-breadcrumb {
                display: none;
            }
        }
        .pagination .page-link {
        border-radius: 25% !important;
        width: 40px;
        margin-right: 5px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<script>
    function copyText(text) {
  // Salin teks ke clipboard
  navigator.clipboard
    .writeText(text)
    .then(() => {
      // Buat toast notification sederhana
      const toast = document.createElement("div")
      toast.textContent = "✓ berhasil disalin: " + text

      // Styling toast
      Object.assign(toast.style, {
        position: "fixed",
        bottom: "20px",
        right: "20px",
        backgroundColor: "#4CAF50",
        color: "white",
        padding: "12px 20px",
        borderRadius: "4px",
        boxShadow: "0 2px 5px rgba(0,0,0,0.2)",
        zIndex: "9999",
        opacity: "0",
        transition: "opacity 0.3s ease",
      })

      // Tambahkan ke body
      document.body.appendChild(toast)

      // Animasi fade in
      setTimeout(() => {
        toast.style.opacity = "1"
      }, 10)

      // Hapus toast setelah 3 detik
      setTimeout(() => {
        toast.style.opacity = "0"
        setTimeout(() => {
          document.body.removeChild(toast)
        }, 300)
      }, 3000)
    })
    .catch((err) => {
      // Buat toast notification error
      const toast = document.createElement("div")
      toast.textContent = "✗ Gagal menyalin teks"

      // Styling toast error
      Object.assign(toast.style, {
        position: "fixed",
        bottom: "20px",
        right: "20px",
        backgroundColor: "#F44336",
        color: "white",
        padding: "12px 20px",
        borderRadius: "4px",
        boxShadow: "0 2px 5px rgba(0,0,0,0.2)",
        zIndex: "9999",
        opacity: "0",
        transition: "opacity 0.3s ease",
      })

      // Tambahkan ke body
      document.body.appendChild(toast)

      // Animasi fade in
      setTimeout(() => {
        toast.style.opacity = "1"
      }, 10)

      // Hapus toast setelah 3 detik
      setTimeout(() => {
        toast.style.opacity = "0"
        setTimeout(() => {
          document.body.removeChild(toast)
        }, 300)
      }, 3000)

      console.error("Gagal menyalin: ", err)
    })
}
</script>

<!-- Add Bootstrap Icons if not already included -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection