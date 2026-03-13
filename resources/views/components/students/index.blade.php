<x-layouts.layout>
    <a class="btn btn-primary">Añadir Alumno</a>

    <div class="flex justify-center ">
        <div class="overflow-x-auto h-96 ">
            <table class="table table-xs table-pin-rows table-pin-cols">
                <thead>
                <tr  class="lg:text-2xl">
                    <th>Nombre</th>
                    <th >Email</th>
                    <th>DNI</th>
                    <th >Fecha de nacimiento </th>
                </tr>
                </thead>
                <tbody>
                @foreach($students as $students)
                    <tr class="lg:text-sm">
                        <td>{{$student->name}}</td>
                        <td>{{$student->email}}</td>
                        <td>{{$student->DNI}}</td>
                        <td>{{$student->birthday}}</td>
                        <td>
                            {{--                        <form action="{{route("projects.destroy",$project->id)}}" method="POST">--}}
                            <form method="POST">
                                <input type="submit" value="Borrar" class="btn btn-warning">
                            </form>
                        </td>
                        <td>
                            <a class="btn btn-primary">Editar</a>
                        </td>
                    </tr>

                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <x-crud
        resource="students"
        :filas="$students"
        :campos="$campos" />
</x-layouts.layout>
