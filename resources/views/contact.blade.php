@extends('layouts.app')
@section('title', 'Contact Us | Hot Wheels Store')
@section('content')

<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <h1 style="font-family:'Rajdhani',sans-serif;font-weight:700">
                <i class="fas fa-envelope text-danger me-2"></i>Contact Us
            </h1>
            <p class="text-muted">Have questions? We'd love to hear from you!</p>

            <div class="mt-4">
                <div class="d-flex gap-3 mb-3">
                    <div style="width:45px;height:45px;background:rgba(232,0,13,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-envelope text-danger"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Email</div>
                        <div class="text-muted">admin@hotwheels.com</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div style="width:45px;height:45px;background:rgba(232,0,13,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-phone text-danger"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Phone</div>
                        <div class="text-muted">+91 9898071464</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div style="width:45px;height:45px;background:rgba(232,0,13,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-map-marker-alt text-danger"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Address</div>
                        <div class="text-muted">Hot Wheels Store, AV Road,<br>Anand, Gujarat - 388120, India</div>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div style="width:45px;height:45px;background:rgba(232,0,13,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-clock text-danger"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Business Hours</div>
                        <div class="text-muted">Mon–Sat: 10:00 AM – 7:00 PM</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius:14px">
                <div class="card-body p-4">
                    <h5 class="brand-font mb-3">Send Us a Message</h5>
                    <p class="text-muted small mb-3">(This is a demo form for the lab project.)</p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Your Name</label>
                        <input type="text" id="contactName" class="form-control" placeholder="Full Name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" id="contactEmail" class="form-control" placeholder="you@example.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject</label>
                        <input type="text" id="contactSubject" class="form-control" placeholder="How can we help?">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea id="contactMessage" class="form-control" rows="4" placeholder="Your message..."></textarea>
                    </div>

                    <button class="btn btn-hw-primary w-100" onclick="alert('Message sent! (Demo mode)')">
                        <i class="fas fa-paper-plane me-2"></i>Send Message
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
