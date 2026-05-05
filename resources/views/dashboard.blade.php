@extends('layouts.app')

@section('title', 'Tap Kartu - Voucher Makan')

@section('content')
    <div class="flex flex-col items-center justify-center min-h-[60vh]">
        <div class="text-center w-full max-w-5xl px-4">
            @if (session('success') || session('warning') || session('error'))
                <div class="animate-pulse-slow">
                    @if (session('success'))
                        <h2 class="text-5xl md:text-6xl font-black text-green-600 dark:text-green-400 uppercase tracking-tighter leading-tight">
                            {{ session('success') }}
                        </h2>
                    @endif

                    @if (session('warning'))
                        <h2 class="text-5xl md:text-6xl font-black text-yellow-500 dark:text-yellow-400 uppercase tracking-tighter leading-tight">
                            {{ session('warning') }}
                        </h2>
                    @endif

                    @if (session('error'))
                        <h2 class="text-5xl md:text-6xl font-black text-red-600 dark:text-red-400 uppercase tracking-tighter leading-tight">
                            {{ session('error') }}
                        </h2>
                    @endif
                </div>
            @else
                <div class="mb-8 inline-flex items-center justify-center w-32 h-32 bg-blue-50 dark:bg-blue-900/20 rounded-full animate-bounce-subtle">
                    <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 21.48V22"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 7v10m-4-4h8"></path>
                    </svg>
                </div>
                
                <h2 class="text-5xl md:text-6xl font-black text-[#1b1b18] dark:text-[#EDEDEC] tracking-tighter uppercase">
                    Silahkan tap kartu anda
                </h2>
            @endif

            <form action="{{ route('dashboard.tap') }}" method="POST" id="rfid-form">
                @csrf
                <input type="text" name="rfid" id="rfid-input" autofocus autocomplete="off" 
                    class="absolute opacity-0 pointer-events-none" />
            </form>
        </div>
    </div>

    <style>
        @keyframes bounce-subtle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-bounce-subtle {
            animation: bounce-subtle 2s infinite ease-in-out;
        }
    </style>

    <script>
        // Auto-focus logic
        document.addEventListener('click', (e) => {
            // Don't steal focus if clicking on a button, link, or input
            if (!e.target.closest('button') && !e.target.closest('a') && !e.target.closest('input')) {
                document.getElementById('rfid-input').focus();
            }
        });

        const rfidInput = document.getElementById('rfid-input');
        rfidInput.addEventListener('blur', (e) => {
            // Re-focus only if the new focused element is not an interactive element
            setTimeout(() => {
                if (!document.activeElement || (document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'BUTTON' && document.activeElement.tagName !== 'A')) {
                    rfidInput.focus();
                }
            }, 10);
        });


        // Reset view after 3 seconds if showing notification
        @if (session('success') || session('warning') || session('error'))
            setTimeout(() => {
                window.location.href = "{{ route('dashboard') }}";
            }, 3000);
        @endif
    </script>
@endsection
