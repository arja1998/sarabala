@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

<div class="container-fluid">

    {{-- Welcome --}}

    <div class="row mb-4">

        <div class="col-lg-12">

            <div class="dashboard-welcome">

                <h2>Welcome Back 👋</h2>

                <p>Manage your events, bookings and website from one place.</p>

            </div>

        </div>

    </div>

    {{-- Statistics --}}

    <div class="row g-4">

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card">

                <div class="dashboard-icon">

                    <i class="bi bi-calendar-event"></i>

                </div>

                <h3>120</h3>

                <p>Total Events</p>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card">

                <div class="dashboard-icon bg-success">

                    <i class="bi bi-journal-check"></i>

                </div>

                <h3>350</h3>

                <p>Total Bookings</p>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card">

                <div class="dashboard-icon bg-warning">

                    <i class="bi bi-chat-left-text"></i>

                </div>

                <h3>54</h3>

                <p>Enquiries</p>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card">

                <div class="dashboard-icon bg-danger">

                    <i class="bi bi-currency-rupee"></i>

                </div>

                <h3>₹3,45,000</h3>

                <p>Revenue</p>

            </div>

        </div>

    </div>

    {{-- Charts --}}

    <div class="row mt-4">

        <div class="col-lg-8">

            <div class="card card-dark">

                <div class="card-header">

                    Booking Overview

                </div>

                <div class="card-body">

                    <div id="bookingChart"></div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card card-dark">

                <div class="card-header">

                    Upcoming Events

                </div>

                <div class="card-body">

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item bg-transparent text-white">

                            Wedding - 10 July

                        </li>

                        <li class="list-group-item bg-transparent text-white">

                            Birthday - 15 July

                        </li>

                        <li class="list-group-item bg-transparent text-white">

                            Reception - 18 July

                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

var options = {

    series:[{

        name:'Bookings',

        data:[20,35,40,50,60,55,70]

    }],

    chart:{

        height:350,

        type:'area',

        toolbar:{

            show:false

        }

    },

    stroke:{

        curve:'smooth'

    },

    colors:['#3B82F6'],

    xaxis:{

        categories:['Jan','Feb','Mar','Apr','May','Jun','Jul']

    },

    theme:{

        mode:'dark'

    }

};

new ApexCharts(document.querySelector("#bookingChart"),options).render();

</script>

@endpush