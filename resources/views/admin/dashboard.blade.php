@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 mt-4" style="border-radius: 15px; background: linear-gradient(to bottom right, #ffffff, #f8f9fa);">
                <div class="card-body p-5 text-center">

                    <div class="mb-4">
                        <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Riyyan Collection Logo" 
                             style="max-width: 180px; height: auto; filter: drop-shadow(0px 5px 10px rgba(0,0,0,0.1));">
                    </div>

                    <h1 class="fw-bold text-dark mb-2" style="font-family: 'Playfair Display', serif;">The Journey of Riyyan Collection</h1>
                    <p class="text-muted text-uppercase" style="letter-spacing: 2px; font-size: 14px;">Resilience • Quality • Trust</p>
                    
                    <hr class="w-25 mx-auto mb-5 text-warning" style="height: 4px; border-radius: 5px; opacity: 1;">

                    <div class="text-start px-md-5 mx-md-4" style="font-size: 1.1rem; line-height: 1.9; color: #555;">
                        
                        <p>
                            <span class="text-danger fw-bold fs-5">🛑 The Beginning (2018):</span> 
                            Riyyan Collection didn't start in a fancy showroom. It began in a small, rented room with just two sewing machines and a dream. We had no investors, no team, and barely enough fabric to create our first 50 designs. For the first six months, the silence was deafening—no orders, no recognition.
                        </p>

                        <p>
                            <span class="text-danger fw-bold fs-5">📉 The Fall:</span> 
                            In 2020, disaster struck. Due to a sudden market shift and a logistics failure, we lost nearly <strong>70% of our stock</strong>. It was a financial nightmare. Critics said we were finished. We were on the verge of shutting down, buried under debt and doubt. It was the darkest phase of our journey.
                        </p>

                        <p>
                            <span class="text-success fw-bold fs-5">🚀 The Comeback:</span> 
                            But we refused to quit. We wiped our tears and went back to the drawing board. We realized that <em>"Fashion is temporary, but Style is forever."</em> We pivoted to premium quality and online accessibility. We personally packed every order, wrote handwritten thank-you notes, and treated every customer like family.
                        </p>

                        <p class="mt-4 p-4 bg-white shadow-sm rounded border-start border-5 border-success fst-italic text-center text-dark">
                            "Today, when you look at this dashboard, don't just see numbers. See the sleepless nights, the recovered losses, and the unshakeable spirit that turned <strong>Riyyan Collection</strong> into a brand people trust."
                        </p>
                    </div>

                    <div class="mt-5">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-dark btn-lg px-4 rounded-pill shadow-sm me-2">
                            <i class="fas fa-plus-circle me-2"></i> Add New Success
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark btn-lg px-4 rounded-pill shadow-sm">
                            <i class="fas fa-chart-line me-2"></i> View Growth
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection