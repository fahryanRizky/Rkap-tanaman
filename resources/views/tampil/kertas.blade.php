@extends('navside.navbar')
@section('title', 'Kertas Kerja')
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
                <span class="breadcrumb-current">Kertas Kerja</span>
            </div>
        </div>
    </div>

    <div class="mt-2">
        <h1>Kertas Kerja</h1>
    </div>

    <div class="container align-items-center justify-content-between p-1">
        <div class="mb-1">
            Gaji, tunjangan & Bysos Karpim
        </div>
        <div class="d-flex align-items-center">
            <a href="gajiKarpim" class="ubah d-flex align-items-center px-4 py-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: currentColor;">
                    <path d="M16 12h2v4h-2z"></path>
                    <path d="M20 7V5c0-1.103-.897-2-2-2H5C3.346 3 2 4.346 2 6v12c0 2.201 1.794 3 3 3h15c1.103 0 2-.897 2-2V9c0-1.103-.897-2-2-2zM5 5h13v2H5a1.001 1.001 0 0 1 0-2zm15 14H5.012C4.55 18.988 4 18.805 4 18V8.815c.314.113.647.185 1 .185h15v10z"></path>
                </svg>
                <span class="ms-2 fw-bold fs-6">Input Gaji Karpim</span>
            </a>
        </div>
    </div>

    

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
        
        .ubah {
            background-color: #1dacd6;
            border-radius: 25px;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .ubah:hover {
            color: #fff;
            background-color: #2e8b57;
            transform: scale(1.03);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        }

    </style>

</div>

@endsection