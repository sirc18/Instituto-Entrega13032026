{{--Diseño pantalla grande no móvil--}}
<header class="hidden lg:flex flex-row justify-between items-center p-3 h-header"
        style="background-color: #2fa894;">

    <!-- IZQUIERDA: Logo -->
    <div class="flex items-center">
        <img class="h-24" src="{{ asset('/images/logo.png') }}" alt="logo">
    </div>

    <!-- CENTRO: Título -->
    <div class="flex-1 text-center">
        <h1 class="text-4xl font-bold text-titulo tracking-wide">
            {{ __("GESTION DE INSTITUTO") }}
        </h1>
    </div>

    <!-- DERECHA: Idioma + Auth -->
    <div class="flex items-center space-x-4">

        <!-- Selector idioma -->
        <form action="{{ route('set_lang') }}" method="POST">
            @csrf
            <select name="lang"
                    onchange="this.form.submit()"
                    class="select select-bordered select-sm">
                <option selected disabled>{{ __("Idioma") }}</option>
                @foreach(config("langs") as $lang => $detail)
                    <option value="{{ $lang }}">
                        {{ $detail['flag'] }} {{ $detail['name'] }}
                    </option>
                @endforeach
            </select>
        </form>

        @guest
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
                {{ __("Login") }}
            </a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-outline">
                {{ __("Register") }}
            </a>
        @endguest

        @auth
            <div class="flex items-center space-x-3">
                <span class="text-lg font-semibold text-green-800">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-error" type="submit">
                        Logout
                    </button>
                </form>
            </div>
        @endauth

    </div>
</header>

{{--Diseño pantalla móvil--}}
<header class="lg:hidden flex flex-row justify-between items-center p-5 bg-header">
    <!-- Logo a la izquierda -->
    <div class="flex-shrink-0">
        <img class="max-h-full w-30" src="{{asset('/images/logo.png')}}" alt="logo">
    </div>

    <!-- Menú y idioma a la derecha -->
    <div class="flex items-center space-x-4">
        @guest
            <!-- Menú hamburguesa -->
            <div class="relative">
                <label for="menu_login" class="cursor-pointer">
                    <img class="w-6 h-6" src="{{asset('/images/burguer.png')}}" alt="menu button">
                </label>
                <input type="checkbox" class="peer sr-only" id="menu_login">
                <div class="hidden peer-checked:flex flex-col absolute right-0 mt-2 bg-white p-2 shadow-lg">
                    <a href="{{route('login')}}">
                        <button class="btn btn-sm btn-primary">{{__('Login')}}</button>
                    </a>
                    <a href="{{route('register')}}">
                        <button class="btn btn-sm btn-primary">{{__('Register')}}</button>
                    </a>
                </div>
            </div>
        @endguest

        <!-- Icono de idiomas -->
        <div class="relative">
            <label for="menu_lang" class="cursor-pointer">
                <img class="w-6 h-6" src="{{asset('/images/lang.png')}}" alt="language button">
            </label>
            <input type="checkbox" class="peer sr-only" id="menu_lang">
            <form action="{{route('set_lang')}}" method="POST"
                  class="hidden peer-checked:flex flex-col absolute right-0 mt-2 bg-white p-2 shadow-lg">
                @csrf
                @foreach(config('langs') as $lang => $detail)
                    <button type="submit" name="lang" value="{{$lang}}">
                        {{$detail['flag']}}
                    </button>
                @endforeach
            </form>
        </div>
    </div>
</header>

