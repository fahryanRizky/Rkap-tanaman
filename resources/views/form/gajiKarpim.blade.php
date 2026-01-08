@extends('navside.navbar')
@section('title', 'Input Gaji Karpim')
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
                    <a href="kertas" class="breadcrumb-link">
                        <i class="bx bx-chevron-right breadcrumb-arrow"></i>
                        <span>Kertas Kerja</span>
                    </a>
                    <i class="bx bx-chevron-right breadcrumb-arrow"></i>
                    <span class="breadcrumb-current">Gaji Karpim</span>
                </div>
            </div>
        </div>

        <section>
            <div class="bg bg-secondary">
                <h1>Gaji Karpim</h1>
                <div class="bg bg-primary">
                    <form action="">

                    </form>
                </div>
            </div>
        </section>

        <table class="table-auto w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">ID</th>
                    <th class="border px-4 py-2">Plant</th>
                    <th class="border px-4 py-2">Periode</th>
                    <th class="border px-4 py-2">Value</th>
                    <th class="border px-4 py-2">Satuan</th>
                    <th class="border px-4 py-2">Askep</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td class="border px-4 py-2">{{ $item->id ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $item->masterPlant-> plant ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $item->masterPeriode->periode ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $item->value ?? '0' }}</td>
                        <td class="border px-4 py-2">{{ $item->masterSatuan->satuan ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        


        {{-- css --}}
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
            
            .ubah{
                color: #000;
                text-decoration: none;
            }

            .ubah:hover {
                color:  #9b826d;
            }
        </style>
    </div>
@endsection
