@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endpush


@section('title', 'Contact Us')

@section('content')

    <!-- Contact Us Section -->
    <section class="contact-wrapper">
        <div class="contact-card">
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p>We'd love to hear from you! Whether you have a question or just want to share feedback, feel free to
                    contact us.</p>
                <div class="info-box">
                    <p><strong>Email:</strong> support@chalo.com</p>
                    <p><strong>Phone:</strong> +91 98765 43210</p>
                    <p><strong>Office:</strong> Bandra Kurla Complex, Mumbai</p>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/476/476863.png" alt="Contact Illustration"
                    class="contact-img" />
            </div>

            <div class="contact-form-section" id="contact-form">
                <h3>Send Us a Message</h3>
                <form action="#" method="POST" class="contact-form">
                    <input type="text" name="name" placeholder="Your Full Name" required />
                    <input type="email" name="email" placeholder="Your Email Address" required />
                    <input type="text" name="subject" placeholder="Subject" required />
                    <textarea name="message" rows="5" placeholder="Write your message here..." required></textarea>
                    <button type="submit">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Google Map Section -->
    <section class="map-section">
        <h3>Visit Our Office</h3>
        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3672.039118586847!2d72.5105917154014!3d23.0302617849515!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e9bd8b2f93d6f%3A0x4c7056b2877d37a6!2sSafal%20Prelude%2C%20308%2C%20Corporate%20Rd%2C%20opp.%20Spipa%2C%20Prahlad%20Nagar%2C%20Ahmedabad%2C%20Gujarat%20380015!5e0!3m2!1sen!2sin!4v1688626384471"
                width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

        </div>
    </section>

@endsection
