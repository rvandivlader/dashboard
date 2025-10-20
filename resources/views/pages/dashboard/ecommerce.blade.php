@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h3>Total Sales</h3>
                {{-- ... Konten lainnya dari template ... --}}
            </div>
            <div id="total_sales_chart" style="margin-bottom: -16px; margin-top: -1.5px;"></div>
        </div>
    </div>

    <div class="col-lg-6 col-xxl-3 col-xxxl-6">
        <div class="row">
            <div class="col-md-6 col-lg-12">
                <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h3 class="mb-10">Total Orders</h3>
                            <h2 class="fs-26 fw-medium mb-0 lh-1">{{ number_format($total_orders) }}</h2>
                        </div>
                        <div class="flex-shrink-0 ms-3">
                            <div class="bg-primary text-white text-center rounded-circle d-block" style="width: 75px; height: 75px; line-height: 105px;">
                                <i class="material-symbols-outlined fs-40">shopping_basket</i>
                            </div>
                        </div>
                    </div>
                    {{-- ... Konten lainnya dari template ... --}}
                </div>
            </div>
        </div>
    </div>
    {{-- ... Salin sisa konten yang Anda butuhkan untuk halaman ini ... --}}
</div>
@endsection