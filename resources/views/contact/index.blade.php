@extends('v_layouts.app')

@section('title', 'Customer Support - 24/7 Help')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center mb-4">🆘 Customer Support</h1>
            <p class="text-center mb-5">We're here to help you 24/7 with your game topup needs!</p>
        </div>
    </div>

    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📝 Send us a Message</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-control" id="subject" required>
                                <option value="">Choose a topic...</option>
                                <option value="payment">Payment Issues</option>
                                <option value="delivery">Topup Delivery Problems</option>
                                <option value="refund">Refund Request</option>
                                <option value="account">Account Issues</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">📞 Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>📧 Email:</strong><br>
                        support@topupgame.com
                    </div>
                    <div class="mb-3">
                        <strong>📱 WhatsApp:</strong><br>
                        +62 812-3456-7890
                    </div>
                    <div class="mb-3">
                        <strong>💬 Live Chat:</strong><br>
                        Available 24/7
                    </div>
                    <div class="mb-3">
                        <strong>⏰ Response Time:</strong><br>
                        Within 1 hour
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">❓ Quick Help</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Payment not received?</strong><br>
                        Check your email for confirmation
                    </div>
                    <hr>
                    <div class="mb-2">
                        <strong>Topup not delivered?</strong><br>
                        Contact us with your order ID
                    </div>
                    <hr>
                    <div class="mb-2">
                        <strong>Wrong game/ID?</strong><br>
                        We can help fix it quickly
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12 text-center">
            <div class="alert alert-warning">
                <h5>⚡ Emergency Support</h5>
                <p>For urgent issues, please use our WhatsApp number for immediate assistance!</p>
            </div>
        </div>
    </div>
</div>
@endsection