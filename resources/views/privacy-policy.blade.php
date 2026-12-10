<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Privacy Policy - Holy Cross Parish</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased py-12 px-6">
    <div class="max-w-3xl mx-auto bg-white p-8 md:p-12 rounded-3xl shadow-xl border border-gray-100">
        
        <div class="text-center mb-10">
            <img src="{{ asset('images/parishlogo.png') }}" alt="Logo" class="w-20 h-20 mx-auto mb-4 rounded-full border-4 border-[#4A3728]">
            <h1 class="text-3xl font-black text-[#4A3728] uppercase tracking-tight">Privacy Policy</h1>
            <p class="text-sm text-gray-500 mt-2">Last updated: December 11, 2026</p>
        </div>

        <div class="space-y-6 text-sm leading-relaxed text-gray-700">
            <p>Welcome to the <strong>Holy Cross Parish Portal</strong> mobile application. We value your privacy and are committed to protecting your personal data. This Privacy Policy explains how we collect, use, and safeguard your information when you use our app.</p>

            <h2 class="text-lg font-bold text-[#4A3728] mt-8 mb-2">1. Information We Collect</h2>
            <p>To provide you with our services, we may collect the following personal information:</p>
            <ul class="list-disc pl-5 space-y-1">
                <li><strong>Account Information:</strong> Name, Email Address, and Phone Number.</li>
                <li><strong>Booking Details:</strong> Sacrament types, requested dates, and event descriptions.</li>
                <li><strong>Device Information:</strong> We collect Firebase Cloud Messaging (FCM) tokens to send you push notifications regarding your bookings and parish updates.</li>
            </ul>

            <h2 class="text-lg font-bold text-[#4A3728] mt-8 mb-2">2. How We Use Your Information</h2>
            <p>We use the collected information for the following purposes:</p>
            <ul class="list-disc pl-5 space-y-1">
                <li>To process and manage your sacrament bookings and certificate requests.</li>
                <li>To communicate with you regarding your appointments (e.g., sending push notifications, OTPs, or approval emails).</li>
                <li>To process payments securely through our payment gateway partners (e.g., PayMongo). <em>We do not store your credit card information on our servers.</em></li>
            </ul>

            <h2 class="text-lg font-bold text-[#4A3728] mt-8 mb-2">3. Data Security</h2>
            <p>We implement industry-standard security measures to protect your data. All communication between the app and the server is encrypted using HTTPS. We do not sell or share your personal information with third parties for marketing purposes.</p>

            <h2 class="text-lg font-bold text-[#4A3728] mt-8 mb-2">4. Your Rights</h2>
            <p>You have the right to access, update, or delete your personal information. You can do this through the Profile settings in the app or by contacting the Parish Office. You may also opt-out of push notifications via your device settings.</p>

            <h2 class="text-lg font-bold text-[#4A3728] mt-8 mb-2">5. Contact Us</h2>
            <p>If you have any questions about this Privacy Policy, please contact us at:</p>
            <div class="mt-2 p-4 bg-gray-50 rounded-lg border border-gray-100">
                <p class="font-bold text-[#4A3728]">Holy Cross Parish Office</p>
                <p>Email: <a href="mailto:holycrossparish.app@gmail.com" class="text-[#4A3728] underline">holycrossparish.app@gmail.com</a></p>
                <p>Address: Poblacion West, Alcala, Pangasinan, 2425</p>
            </div>
        </div>

        <div class="text-center mt-12 pt-8 border-t border-gray-100">
            <a href="{{ route('login') }}" class="text-[#4A3728] font-bold hover:underline">← Back to Portal</a>
        </div>

    </div>
</body>
</html>