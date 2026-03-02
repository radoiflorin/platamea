<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Email Notifications') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Test your email notification settings.') }}
        </p>
    </header>

    <div class="mt-6">
        <p class="text-sm text-gray-600 mb-4">
            {{ __('Send a test email to verify your notification settings are working correctly.') }}
        </p>

        @if (session('status') === 'test-email-sent')
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
                <p class="text-sm text-green-800">
                    {{ __('Test email sent successfully! Check your inbox for the email.') }}
                </p>
            </div>
        @endif

        <form method="post" action="{{ route('settings.test-email') }}" class="space-y-6">
            @csrf

            @if(config('mail.mailer') === 'log')
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-md">
                    <p class="text-sm text-blue-800 mb-2">
                        <strong>{{ __('Note:') }}</strong> {{ __('Mail is currently configured to log only.') }}
                    </p>
                    <p class="text-sm text-blue-700">
                        {{ __('To send real emails, configure your SMTP settings in the .env file:') }}
                    </p>
                    <code class="block mt-2 text-xs bg-white p-2 rounded border border-blue-300">
MAIL_MAILER=smtp<br>
MAIL_HOST=your-smtp-host<br>
MAIL_PORT=587<br>
MAIL_USERNAME=your-email<br>
MAIL_PASSWORD=your-password
                    </code>
                </div>
            @endif

            <div class="flex items-center gap-4">
                <x-primary-button>{{ __('Send Test Email') }}</x-primary-button>
            </div>
        </form>
    </div>
</section>
