    <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf
    <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name (ユーザ名）')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>


        <!-- 名前（漢字） -->
    <div class="mt-4">
    <x-input-label for="last_name" value="名前（漢字）" />
    <x-text-input id="name_kanji"
        class="block mt-1 w-full"
        type="text"
        name="name_kanji"
        :value="old('name_kanji')" />
    <x-input-error :messages="$errors->get('name_kanji')" class="mt-2" />
    </div>

    <!-- 名前（カナ） -->
    <div class="mt-4">
    <x-input-label for="first_name" value="名前（カナ）" />
    <x-text-input id="name_kana"
        class="block mt-1 w-full"
        type="text"
        name="name_kana"
        :value="old('name_kana')" />
    <x-input-error :messages="$errors->get('name_kana')" class="mt-2" />
    </div>



        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- ログインリンクを左、登録関連を右に配置 -->
    <div class="flex items-center justify-between mt-4">

    <a class="underline text-sm text-gray-600" href="{{ route('login') }}">
        login
    </a>

    <div class="flex items-center">
        <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            href="{{ route('login') }}">
            {{ __('Already registered?') }}
        </a>

        <x-primary-button class="ms-4">
            {{ __('Register') }}
        </x-primary-button>
    </div>

</div>
    </form>
</x-guest-layout>
