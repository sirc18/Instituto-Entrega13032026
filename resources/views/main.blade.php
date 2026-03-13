<x-layouts.layout>
    @guest
        <div
            class="hero min-h-full"
            style="background-image: url(https://img.daisyui.com/images/stock/photo-1507358522600-9f71e620c44e.webp);"
        >
            <div class="hero-overlay"></div>
            <div class="hero-content text-neutral-content text-center">
                <div class="max-w-md">
                    <h1 class="mb-5 text-5xl font-bold">Hello there</h1>
                    <p class="mb-5">
                        {{date("H:m:s")}}
                        Usuario conectado {{$nombre}}
                    <h2>Número generado <span class="text-3xl text-red-100  ">{{$numero}}</h2>
                    </p>
                    <button class="btn btn-primary">Get Started</button>
                </div>
            </div>
        </div>
    @endguest

    @auth
            <div class="grid grid-cols-3 gap-8 p-10">

                <!-- PROYECTOS -->
                <div class="bg-white rounded-xl shadow">
                    <img src="{{ asset('images/project.jpg') }}" class="rounded-t-xl">

                    <div class="p-4">
                        <h3 class="text-lg font-bold">Gestión de Proyectos</h3>
                        <p>Administración de proyectos del instituto</p>

                        <a href="/projects" class="bg-indigo-600 text-white px-4 py-2 rounded">
                            Ver proyectos
                        </a>
                    </div>
                </div>

                <!-- PROFESORES -->
                <div class="bg-white rounded-xl shadow">
                    <img src="{{ asset('images/teacher.jpg') }}" class="rounded-t-xl">

                    <div class="p-4">
                        <h3 class="text-lg font-bold">Gestión de Profesores</h3>
                        <p>Administración de profesores</p>

                        <a href="/teachers" class="bg-indigo-600 text-white px-4 py-2 rounded">
                            Ver profesores
                        </a>
                    </div>
                </div>

                <!-- ESTUDIANTES -->
                <div class="bg-white rounded-xl shadow">
                    <img src="{{ asset('images/student.png') }}" class="rounded-t-xl">

                    <div class="p-4">
                        <h3 class="text-lg font-bold">Gestión de Estudiantes</h3>
                        <p>Administración de estudiantes</p>

                        <a href="/students" class="bg-indigo-600 text-white px-4 py-2 rounded">
                            Ver estudiantes
                        </a>
                    </div>
                </div>

            </div>
    @endauth
</x-layouts.layout>
