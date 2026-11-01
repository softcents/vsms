<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terms and Conditions | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl w-full space-y-8 bg-white p-10 rounded-xl shadow-lg border border-gray-100">
            <div class="text-center border-b border-gray-200 pb-8">
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Terms and Conditions</h1>
                <p class="mt-2 text-sm text-gray-500">Please read these terms carefully before using our services.</p>
            </div>

            <div class="space-y-6 text-sm leading-relaxed">
                <!-- Introduction -->
                <div class="bg-amber-50 border-l-4 border-amber-400 p-4 rounded-r-md">
                    <div class="flex">
                        <div class="shrink-0">
                            <svg class="h-5 w-5 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-amber-700 font-medium">
                                Please read the complete Terms and Conditions carefully. If your account is suspended for any violation, no objections or appeals will be accepted.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Terms List -->
                <div class="space-y-6">
                    <!-- Item 1 -->
                    <div class="group">
                        <h3 class="text-gray-900 font-semibold mb-1">Data Retention</h3>
                        <p class="text-gray-600">Your sent SMS and voice broadcasts will not be stored on our servers for a long period of time.</p>
                    </div>

                    <!-- Item 2 -->
                    <div class="group border-t border-gray-100 pt-4">
                        <h3 class="text-gray-900 font-semibold mb-1">Package Validity & Rollover</h3>
                        <p class="text-gray-600">If a new package is recharged before the old package expires, the remaining balance will roll over to the new package. After expiration, previous unused balances will not be added.</p>
                    </div>

                    <!-- Item 3 -->
                    <div class="group border-t border-gray-100 pt-4">
                        <h3 class="text-red-600 font-semibold mb-1">Prohibited Content: Abuse & Illegal Activities</h3>
                        <p class="text-gray-600">Messages and calls cannot be used for any abuse, threats, or anti-national activities. Any illegal use is strictly prohibited. Legal action will be taken and the account will be permanently closed.</p>
                    </div>

                    <!-- Item 4 -->
                    <div class="group border-t border-gray-100 pt-4">
                        <h3 class="text-red-600 font-semibold mb-1">Prohibited Content: Personal & Inappropriate</h3>
                        <p class="text-gray-600">Personal communications such as threats, harassment, slang, adult content, or inappropriate messages are strictly prohibited. Violation will result in immediate permanent account suspension.</p>
                    </div>

                    <!-- Item 5 -->
                    <div class="group border-t border-gray-100 pt-4">
                        <h3 class="text-gray-900 font-semibold mb-1">Fraudulent Activities</h3>
                        <p class="text-gray-600">No fraudulent, phishing, or misleading promotional broadcasts are allowed (e.g., fake lottery or prize notifications).</p>
                    </div>

                    <!-- Item 6 -->
                    <div class="group border-t border-gray-100 pt-4">
                        <h3 class="text-gray-900 font-semibold mb-1">Restricted Marketing</h3>
                        <p class="text-gray-600">Marketing of adult or illegal products is strictly prohibited.</p>
                    </div>

                    <!-- Item 7 -->
                    <div class="group border-t border-gray-100 pt-4">
                        <h3 class="text-gray-900 font-semibold mb-1">Service Speed</h3>
                        <p class="text-gray-600">Broadcast dispatch is instant, though high-volume campaigns may queue based on carrier capacity. Please be patient.</p>
                    </div>

                    <!-- Item 8 -->
                    <div class="group border-t border-gray-100 pt-4">
                        <h3 class="text-red-600 font-semibold mb-1">Liability & Responsibility</h3>
                        <p class="text-gray-600">You are fully responsible for all broadcasts and messages sent from your account.
                            <strong>SOFTCENTS VOICE SMS</strong> will not be liable for any misuse. Legal action will be
                            taken for any illegal activity and the account will be permanently closed.
                        </p>
                    </div>

                    <!-- Item 9 -->
                    <div class="group border-t border-gray-100 pt-4">
                        <h3 class="text-red-600 font-semibold mb-1">Refund Policy & Monitoring</h3>
                        <div class="bg-red-50 p-4 rounded-md border-l-4 border-red-500">
                            <p class="text-red-800 font-medium">No refunds will be issued if an account is suspended for policy violations. All broadcasts are monitored for compliance, and any illegal or malicious usage will result in immediate account termination and legal action.</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 mt-8 pt-6 text-center">
                    <p class="text-gray-400 text-xs">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights
                        reserved.</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>